<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\AttendanceBreak;
use App\Models\StampCorrectionRequest;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AttendanceController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    private function todayAttendanceQuery(): Builder
    {
        return Attendance::query()
            ->where('user_id', Auth::id())
            ->where('work_date', now()->toDateString());
    }

    private function hasOpenBreak(?Attendance $attendance): bool
    {
        if (!$attendance) {
            return false;
        }

        return $attendance->breaks()
            ->whereNull('break_end')
            ->exists();
    }

    private function calcBreakMinutes(Attendance $attendance): int
    {
        $breaks = $attendance->relationLoaded('breaks')
            ? $attendance->breaks
            : $attendance->breaks()->get();

        $total = 0;

        foreach ($breaks as $break) {
            if (!$break->break_start) {
                continue;
            }

            $start = Carbon::parse($attendance->work_date . ' ' . $break->break_start);
            $end = $break->break_end
                ? Carbon::parse($attendance->work_date . ' ' . $break->break_end)
                : now();

            $minutes = $start->diffInMinutes($end, false);

            if ($minutes > 0) {
                $total += $minutes;
            }
        }

        return $total;
    }

    private function stateOf(?Attendance $attendance): string
    {
        if (!$attendance || !$attendance->clock_in) {
            return 'before';
        }

        if ($attendance->clock_out) {
            return 'after';
        }

        if ($this->hasOpenBreak($attendance)) {
            return 'break';
        }

        return 'working';
    }

    private function statusLabel(string $state): string
    {
        return match ($state) {
            'before'  => '勤務外',
            'working' => '出勤中',
            'break'   => '休憩中',
            'after'   => '退勤済',
            default   => '勤務外',
        };
    }

    public function create()
    {
        $attendance = $this->todayAttendanceQuery()
            ->with('breaks')
            ->first();

        $state = $this->stateOf($attendance);

        return view('attendance.create', [
            'attendance'  => $attendance,
            'state'       => $state,
            'statusLabel' => $this->statusLabel($state),
        ]);
    }

    public function clockIn()
    {
        return DB::transaction(function () {
            $today = now()->toDateString();

            $attendance = Attendance::where('user_id', Auth::id())
                ->where('work_date', $today)
                ->lockForUpdate()
                ->first();

            if (!$attendance) {
                $attendance = Attendance::create([
                    'user_id'       => Auth::id(),
                    'work_date'     => $today,
                    'break_minutes' => 0,
                ]);
            }

            if ($attendance->clock_in) {
                return redirect()->route('attendance.create')
                    ->with('info', 'すでに出勤済みです。');
            }

            $attendance->clock_in = now()->format('H:i:s');
            $attendance->clock_out = null;
            $attendance->save();

            return redirect()->route('attendance.create')
                ->with('success', '出勤しました。');
        });
    }

    public function breakStart()
    {
        return DB::transaction(function () {
            $attendance = $this->todayAttendanceQuery()
                ->with('breaks')
                ->lockForUpdate()
                ->first();

            if (!$attendance || !$attendance->clock_in) {
                return redirect()->route('attendance.create')
                    ->withErrors(['出勤していないため休憩に入れません。']);
            }

            if ($attendance->clock_out) {
                return redirect()->route('attendance.create')
                    ->withErrors(['退勤済みのため休憩に入れません。']);
            }

            if ($this->hasOpenBreak($attendance)) {
                return redirect()->route('attendance.create')
                    ->with('info', 'すでに休憩中です。');
            }

            AttendanceBreak::create([
                'attendance_id' => $attendance->id,
                'break_start'   => now()->format('H:i:s'),
                'break_end'     => null,
            ]);

            return redirect()->route('attendance.create')
                ->with('success', '休憩に入りました。');
        });
    }

    public function breakEnd()
    {
        return DB::transaction(function () {
            $attendance = $this->todayAttendanceQuery()
                ->lockForUpdate()
                ->first();

            if (!$attendance || !$attendance->clock_in) {
                return redirect()->route('attendance.create')
                    ->withErrors(['出勤していないため戻れません。']);
            }

            if ($attendance->clock_out) {
                return redirect()->route('attendance.create')
                    ->withErrors(['退勤済みのため休憩を終了できません。']);
            }

            $openBreak = AttendanceBreak::where('attendance_id', $attendance->id)
                ->whereNull('break_end')
                ->lockForUpdate()
                ->latest('id')
                ->first();

            if (!$openBreak) {
                return redirect()->route('attendance.create')
                    ->withErrors(['休憩中ではないため戻れません。']);
            }

            $openBreak->break_end = now()->format('H:i:s');
            $openBreak->save();

            $attendance->load('breaks');
            $attendance->break_minutes = $this->calcBreakMinutes($attendance);
            $attendance->save();

            return redirect()->route('attendance.create')
                ->with('success', '休憩から戻りました。');
        });
    }

    public function clockOut()
    {
        return DB::transaction(function () {
            $attendance = $this->todayAttendanceQuery()
                ->with('breaks')
                ->lockForUpdate()
                ->first();

            if (!$attendance || !$attendance->clock_in) {
                return redirect()->route('attendance.create')
                    ->withErrors(['出勤していないため退勤できません。']);
            }

            if ($attendance->clock_out) {
                return redirect()->route('attendance.create')
                    ->with('info', 'すでに退勤済みです。');
            }

            if ($this->hasOpenBreak($attendance)) {
                return redirect()->route('attendance.create')
                    ->withErrors(['休憩中は退勤できません。']);
            }

            $attendance->clock_out = now()->format('H:i:s');
            $attendance->break_minutes = $this->calcBreakMinutes($attendance);
            $attendance->save();

            return redirect()->route('attendance.create')
                ->with('success', '退勤しました。');
        });
    }

    public function list(Request $request)
    {
        $monthStr = $request->query('month');

        try {
            $month = $monthStr
                ? Carbon::createFromFormat('Y-m', $monthStr)->startOfMonth()
                : now()->startOfMonth();
        } catch (\Exception $e) {
            $month = now()->startOfMonth();
        }

        $start = $month->copy()->startOfMonth();
        $end   = $month->copy()->endOfMonth();

        $attendances = Attendance::with('breaks')
            ->where('user_id', Auth::id())
            ->whereBetween('work_date', [$start->toDateString(), $end->toDateString()])
            ->orderBy('work_date', 'asc')
            ->get();

        foreach ($attendances as $attendance) {
            $attendance->break_minutes = $this->calcBreakMinutes($attendance);
        }

        $map = $attendances->keyBy(fn ($a) => Carbon::parse($a->work_date)->toDateString());

        $days = [];
        for ($d = $start->copy(); $d->lte($end); $d->addDay()) {
            $key = $d->toDateString();

            $days[] = [
                'date'       => $d->copy(),
                'attendance' => $map->get($key),
            ];
        }

        return view('attendance.list', [
            'month'     => $month,
            'prevMonth' => $month->copy()->subMonth()->format('Y-m'),
            'nextMonth' => $month->copy()->addMonth()->format('Y-m'),
            'days'      => $days,
        ]);
    }

    public function detail($id)
    {
        $attendance = Attendance::with('breaks')
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        $workDate = Carbon::parse($attendance->work_date);
        $dateText = $workDate->format('Y/m/d') . '(' . ['日', '月', '火', '水', '木', '金', '土'][$workDate->dayOfWeek] . ')';

        $in = $attendance->clock_in
            ? Carbon::createFromFormat('H:i:s', $attendance->clock_in)->format('H:i')
            : '';

        $out = $attendance->clock_out
            ? Carbon::createFromFormat('H:i:s', $attendance->clock_out)->format('H:i')
            : '';

        $breakM = $this->calcBreakMinutes($attendance);
        $breakText = sprintf('%d:%02d', intdiv($breakM, 60), $breakM % 60);

        $breaks = $attendance->breaks->map(function ($break) {
            return [
                'start' => $break->break_start
                    ? Carbon::createFromFormat('H:i:s', $break->break_start)->format('H:i')
                    : '',
                'end' => $break->break_end
                    ? Carbon::createFromFormat('H:i:s', $break->break_end)->format('H:i')
                    : '',
            ];
        })->values();

        $pendingRequest = StampCorrectionRequest::where('user_id', Auth::id())
            ->where('attendance_id', $attendance->id)
            ->where('status', 'pending')
            ->exists();

        $totalText = '';
        if ($attendance->clock_in && $attendance->clock_out) {
            $startText = Carbon::createFromFormat('H:i:s', $attendance->clock_in)->format('H:i');
            $endText   = Carbon::createFromFormat('H:i:s', $attendance->clock_out)->format('H:i');

            $start = Carbon::createFromFormat('Y-m-d H:i', $attendance->work_date . ' ' . $startText);
            $end   = Carbon::createFromFormat('Y-m-d H:i', $attendance->work_date . ' ' . $endText);

            $mins = $start->diffInMinutes($end) - $breakM;
            if ($mins < 0) {
                $mins = 0;
            }

            $totalText = sprintf('%d:%02d', intdiv($mins, 60), $mins % 60);
        }

        return view('attendance.detail', [
            'attendance'     => $attendance,
            'dateText'       => $dateText,
            'in'             => $in,
            'out'            => $out,
            'breakText'      => $breakText,
            'breaks'         => $breaks,
            'totalText'      => $totalText,
            'pendingRequest' => $pendingRequest,
        ]);
    }

    public function index()
    {
        return redirect()->route('attendance.list');
    }

    public function show($id)
    {
        return redirect()->route('attendance.detail', ['id' => $id]);
    }
}