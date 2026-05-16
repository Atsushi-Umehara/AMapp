<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\AttendanceBreak;
use App\Models\StampCorrectionRequest;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StampCorrectionRequestController extends Controller
{
    public function list(Request $request)
    {
        if (!Auth::check() && !Auth::guard('admin')->check()) {
            return redirect('/login');
        }

        $tab = $request->query('tab', 'pending');
        $tab = in_array($tab, ['pending', 'approved'], true) ? $tab : 'pending';
        $status = $tab === 'approved' ? 'approved' : 'pending';

        if (Auth::guard('admin')->check()) {
            $requests = StampCorrectionRequest::with(['user', 'attendance'])
                ->where('status', $status)
                ->orderByDesc('created_at')
                ->get();

            return view('admin.stamp_correction_request.list', compact('tab', 'requests'));
        }

        $requests = StampCorrectionRequest::with(['attendance'])
            ->where('user_id', Auth::id())
            ->where('status', $status)
            ->orderByDesc('created_at')
            ->get();

        return view('stamp_correction_request.list', compact('tab', 'requests'));
    }

    public function store(Request $request, $id)
    {
        $validated = $request->validate([
            'clock_in'    => ['required', 'date_format:H:i'],
            'clock_out'   => ['required', 'date_format:H:i', 'after:clock_in'],
            'break_start' => ['nullable', 'date_format:H:i'],
            'break_end'   => ['nullable', 'date_format:H:i'],
            'reason'      => ['required', 'string'],
        ], [
            'clock_in.required'  => '出勤時間を入力してください',
            'clock_out.required' => '退勤時間を入力してください',
            'clock_out.after'    => '出勤時間が不適切な値です',
            'reason.required'    => '備考を記入してください',
        ]);

        $clockIn = $validated['clock_in'];
        $clockOut = $validated['clock_out'];
        $breakStart = $validated['break_start'] ?? null;
        $breakEnd = $validated['break_end'] ?? null;

        if ($breakStart && !$breakEnd) {
            return back()
                ->withErrors([
                    'break_end' => '休憩時間が不適切な値です',
                ])
                ->withInput();
        }

        if (!$breakStart && $breakEnd) {
            return back()
                ->withErrors([
                    'break_start' => '休憩時間が不適切な値です',
                ])
                ->withInput();
        }

        if ($breakStart && $breakEnd) {
            if ($breakEnd <= $breakStart) {
                return back()
                    ->withErrors([
                        'break_end' => '休憩時間が不適切な値です',
                    ])
                    ->withInput();
            }

            if ($breakStart >= $clockOut) {
                return back()
                    ->withErrors([
                        'break_start' => '休憩時間が不適切な値です',
                    ])
                    ->withInput();
            }

            if ($breakEnd > $clockOut) {
                return back()
                    ->withErrors([
                        'break_end' => '休憩時間もしくは退勤時間が不適切な値です',
                    ])
                    ->withInput();
            }

            if ($breakStart <= $clockIn) {
                return back()
                    ->withErrors([
                        'break_start' => '休憩時間が不適切な値です',
                    ])
                    ->withInput();
            }
        }

        $attendance = Attendance::where('user_id', Auth::id())
            ->findOrFail($id);

        $exists = StampCorrectionRequest::where('user_id', Auth::id())
            ->where('attendance_id', $attendance->id)
            ->where('status', 'pending')
            ->exists();

        if ($exists) {
            return redirect()
                ->route('attendance.detail', ['id' => $attendance->id])
                ->withErrors([
                    'already' => '承認待ちのため修正はできません。',
                ]);
        }

        StampCorrectionRequest::create([
            'user_id'               => Auth::id(),
            'attendance_id'         => $attendance->id,
            'target_date'           => $attendance->work_date,
            'requested_clock_in'    => $clockIn,
            'requested_clock_out'   => $clockOut,
            'requested_break_start' => $breakStart,
            'requested_break_end'   => $breakEnd,
            'reason'                => $validated['reason'],
            'status'                => 'pending',
        ]);

        return redirect()
            ->route('stamp_correction_request.list', ['tab' => 'pending'])
            ->with('message', '修正申請を送信しました。');
    }

    public function show($id)
    {
        $requestData = StampCorrectionRequest::with(['attendance', 'user'])
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        $targetDate = Carbon::parse($requestData->target_date);

        return view('stamp_correction_request.show', [
            'requestData' => $requestData,
            'userName' => optional($requestData->user)->name ?? Auth::user()->name,
            'yearText' => $targetDate->format('Y年'),
            'dateText' => $targetDate->format('n月j日'),
            'clockIn' => $requestData->requested_clock_in
                ? Carbon::createFromFormat('H:i:s', $requestData->requested_clock_in)->format('H:i')
                : '',
            'clockOut' => $requestData->requested_clock_out
                ? Carbon::createFromFormat('H:i:s', $requestData->requested_clock_out)->format('H:i')
                : '',
            'breakStart' => $requestData->requested_break_start
                ? Carbon::createFromFormat('H:i:s', $requestData->requested_break_start)->format('H:i')
                : '',
            'breakEnd' => $requestData->requested_break_end
                ? Carbon::createFromFormat('H:i:s', $requestData->requested_break_end)->format('H:i')
                : '',
        ]);
    }

    public function approve($id)
    {
        $requestData = StampCorrectionRequest::with(['user', 'attendance'])
            ->findOrFail($id);

        $targetDate = $requestData->target_date
            ? Carbon::parse($requestData->target_date)
            : null;

        return view('admin.stamp_correction_request.approve', [
            'requestData' => $requestData,
            'userName' => optional($requestData->user)->name ?? '（不明）',
            'yearText' => $targetDate ? $targetDate->format('Y年') : '',
            'dateText' => $targetDate ? $targetDate->format('n月j日') : '',
            'clockIn' => $requestData->requested_clock_in
                ? Carbon::createFromFormat('H:i:s', $requestData->requested_clock_in)->format('H:i')
                : '',
            'clockOut' => $requestData->requested_clock_out
                ? Carbon::createFromFormat('H:i:s', $requestData->requested_clock_out)->format('H:i')
                : '',
            'breakStart' => $requestData->requested_break_start
                ? Carbon::createFromFormat('H:i:s', $requestData->requested_break_start)->format('H:i')
                : '',
            'breakEnd' => $requestData->requested_break_end
                ? Carbon::createFromFormat('H:i:s', $requestData->requested_break_end)->format('H:i')
                : '',
        ]);
    }

    public function approveUpdate($id)
    {
        return DB::transaction(function () use ($id) {
            $requestData = StampCorrectionRequest::with('attendance')
                ->lockForUpdate()
                ->findOrFail($id);

            if ($requestData->status === 'approved') {
                return redirect()
                    ->route('stamp_correction_request.list', ['tab' => 'approved'])
                    ->with('message', 'すでに承認済みです。');
            }

            $attendance = $requestData->attendance;

            if ($attendance) {
                $attendance->clock_in = $requestData->requested_clock_in;
                $attendance->clock_out = $requestData->requested_clock_out;

                $attendance->break_minutes = 0;
                $attendance->save();

                AttendanceBreak::where('attendance_id', $attendance->id)->delete();

                if ($requestData->requested_break_start && $requestData->requested_break_end) {
                    AttendanceBreak::create([
                        'attendance_id' => $attendance->id,
                        'break_start'   => $requestData->requested_break_start,
                        'break_end'     => $requestData->requested_break_end,
                    ]);

                    $breakStart = Carbon::createFromFormat('H:i:s', $requestData->requested_break_start);
                    $breakEnd = Carbon::createFromFormat('H:i:s', $requestData->requested_break_end);

                    $attendance->break_minutes = $breakStart->diffInMinutes($breakEnd);
                    $attendance->save();
                }
            }

            $requestData->status = 'approved';
            $requestData->approved_at = now();
            $requestData->approver_id = Auth::guard('admin')->id();
            $requestData->save();

            return redirect()
                ->route('stamp_correction_request.list', ['tab' => 'approved'])
                ->with('message', '申請を承認しました。');
        });
    }
}