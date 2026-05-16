<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\AttendanceBreak;
use App\Models\StampCorrectionRequest;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AdminAttendanceController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:admin');
    }

    public function list(Request $request)
    {
        $dateStr = $request->query('date');

        try {
            $date = $dateStr
                ? Carbon::createFromFormat('Y-m-d', $dateStr)->startOfDay()
                : now()->startOfDay();
        } catch (\Exception $e) {
            $date = now()->startOfDay();
        }

        $prevDate = $date->copy()->subDay()->format('Y-m-d');
        $nextDate = $date->copy()->addDay()->format('Y-m-d');

        $attendances = Attendance::with('user')
            ->whereDate('work_date', $date->toDateString())
            ->orderBy('user_id', 'asc')
            ->get();

        $rows = $attendances->map(function ($attendance) {
            return $this->formatAttendanceRow($attendance);
        });

        return view('admin.attendance.list', compact('date', 'prevDate', 'nextDate', 'rows'));
    }

    public function detail($id)
    {
        $attendance = Attendance::with(['user', 'breaks'])->findOrFail($id);

        $hasPendingRequest = StampCorrectionRequest::where('attendance_id', $attendance->id)
            ->where('status', 'pending')
            ->exists();

        $workDate = Carbon::parse($attendance->work_date);

        $clockIn = $attendance->clock_in
            ? Carbon::createFromFormat('H:i:s', $attendance->clock_in)->format('H:i')
            : '';

        $clockOut = $attendance->clock_out
            ? Carbon::createFromFormat('H:i:s', $attendance->clock_out)->format('H:i')
            : '';

        $firstBreak = $attendance->breaks->first();

        $breakStart = $firstBreak && $firstBreak->break_start
            ? Carbon::createFromFormat('H:i:s', $firstBreak->break_start)->format('H:i')
            : '';

        $breakEnd = $firstBreak && $firstBreak->break_end
            ? Carbon::createFromFormat('H:i:s', $firstBreak->break_end)->format('H:i')
            : '';

        return view('admin.attendance.detail', [
            'attendance'        => $attendance,
            'userName'          => optional($attendance->user)->name ?? '（不明）',
            'yearText'          => $workDate->format('Y年'),
            'dateText'          => $workDate->format('n月j日'),
            'clockIn'           => $clockIn,
            'clockOut'          => $clockOut,
            'breakStart'        => $breakStart,
            'breakEnd'          => $breakEnd,
            'note'              => $attendance->note ?? '',
            'hasPendingRequest' => $hasPendingRequest,
        ]);
    }

    public function update(Request $request, $id)
    {
        $attendance = Attendance::with('breaks')->findOrFail($id);

        $hasPendingRequest = StampCorrectionRequest::where('attendance_id', $attendance->id)
            ->where('status', 'pending')
            ->exists();

        if ($hasPendingRequest) {
            return redirect()
                ->route('admin.attendance.detail', ['id' => $attendance->id])
                ->withErrors(['pending' => '承認待ちのため修正はできません。']);
        }

        $validated = $request->validate([
            'clock_in'    => ['required', 'date_format:H:i'],
            'clock_out'   => ['required', 'date_format:H:i', 'after:clock_in'],
            'break_start' => ['nullable', 'required_with:break_end', 'date_format:H:i', 'after:clock_in', 'before:clock_out'],
            'break_end'   => ['nullable', 'required_with:break_start', 'date_format:H:i', 'after:break_start', 'before:clock_out'],
            'reason'      => ['required', 'string'],
        ], [
            'clock_in.*'       => '出勤時間もしくは退勤時間が不適切な値です',
            'clock_out.*'      => '出勤時間もしくは退勤時間が不適切な値です',
            'break_start.*'    => '休憩時間が不適切な値です',
            'break_end.*'      => '休憩時間が不適切な値です',
            'reason.required'  => '備考を記入してください',
        ]);

        $attendance->clock_in = $validated['clock_in'] . ':00';
        $attendance->clock_out = $validated['clock_out'] . ':00';
        $attendance->note = $validated['reason'];

        if (!empty($validated['break_start']) && !empty($validated['break_end'])) {
            $start = Carbon::createFromFormat('H:i', $validated['break_start']);
            $end = Carbon::createFromFormat('H:i', $validated['break_end']);

            $attendance->break_minutes = $start->diffInMinutes($end);

            AttendanceBreak::where('attendance_id', $attendance->id)->delete();

            AttendanceBreak::create([
                'attendance_id' => $attendance->id,
                'break_start'   => $validated['break_start'] . ':00',
                'break_end'     => $validated['break_end'] . ':00',
            ]);
        } else {
            $attendance->break_minutes = 0;
            AttendanceBreak::where('attendance_id', $attendance->id)->delete();
        }

        $attendance->save();

        return redirect()
            ->route('admin.attendance.detail', ['id' => $attendance->id])
            ->with('success', '勤怠を修正しました。');
    }

    public function staff(Request $request, $id)
    {
        $staff = User::findOrFail($id);

        $monthStr = $request->query('month');

        try {
            $month = $monthStr
                ? Carbon::createFromFormat('Y-m', $monthStr)->startOfMonth()
                : now()->startOfMonth();
        } catch (\Exception $e) {
            $month = now()->startOfMonth();
        }

        $prevMonth = $month->copy()->subMonth()->format('Y-m');
        $nextMonth = $month->copy()->addMonth()->format('Y-m');

        $attendances = Attendance::where('user_id', $staff->id)
            ->whereBetween('work_date', [
                $month->copy()->startOfMonth()->toDateString(),
                $month->copy()->endOfMonth()->toDateString(),
            ])
            ->orderBy('work_date')
            ->get();

        $rows = $attendances->map(function ($attendance) {
            return $this->formatAttendanceRow($attendance, true);
        });

        return view('admin.attendance.staff', compact(
            'staff',
            'month',
            'prevMonth',
            'nextMonth',
            'rows'
        ));
    }

    public function exportCsv(Request $request, $id)
    {
        $staff = User::findOrFail($id);

        $monthStr = $request->query('month');

        try {
            $month = $monthStr
                ? Carbon::createFromFormat('Y-m', $monthStr)->startOfMonth()
                : now()->startOfMonth();
        } catch (\Exception $e) {
            $month = now()->startOfMonth();
        }

        $attendances = Attendance::where('user_id', $staff->id)
            ->whereBetween('work_date', [
                $month->copy()->startOfMonth()->toDateString(),
                $month->copy()->endOfMonth()->toDateString(),
            ])
            ->orderBy('work_date')
            ->get();

        $fileName = 'attendance_' . $staff->id . '_' . $month->format('Y-m') . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
        ];

        $callback = function () use ($attendances) {
            $handle = fopen('php://output', 'w');

            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, ['日付', '出勤', '退勤', '休憩', '合計']);

            foreach ($attendances as $attendance) {
                $row = $this->formatAttendanceRow($attendance, false);

                fputcsv($handle, [
                    Carbon::parse($attendance->work_date)->format('Y/m/d'),
                    $row['clock_in'],
                    $row['clock_out'],
                    $row['break'],
                    $row['total'],
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function formatAttendanceRow($attendance, $withDateText = false)
    {
        $clockIn = $attendance->clock_in
            ? Carbon::createFromFormat('H:i:s', $attendance->clock_in)->format('H:i')
            : '';

        $clockOut = $attendance->clock_out
            ? Carbon::createFromFormat('H:i:s', $attendance->clock_out)->format('H:i')
            : '';

        $breakMinutes = (int)($attendance->break_minutes ?? 0);

        $breakText = $breakMinutes > 0
            ? sprintf('%d:%02d', intdiv($breakMinutes, 60), $breakMinutes % 60)
            : '';

        $totalText = '';

        if ($attendance->clock_in && $attendance->clock_out) {
            $start = Carbon::parse($attendance->work_date . ' ' . $attendance->clock_in);
            $end = Carbon::parse($attendance->work_date . ' ' . $attendance->clock_out);

            $minutes = max($start->diffInMinutes($end) - $breakMinutes, 0);

            $totalText = sprintf('%d:%02d', intdiv($minutes, 60), $minutes % 60);
        }

        $row = [
            'id'        => $attendance->id,
            'name'      => optional($attendance->user)->name ?? '（不明）',
            'clock_in'  => $clockIn,
            'clock_out' => $clockOut,
            'break'     => $breakText,
            'total'     => $totalText,
        ];

        if ($withDateText) {
            $row['date_text'] = Carbon::parse($attendance->work_date)->format('m/d(D)');
        }

        return $row;
    }
}