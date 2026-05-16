<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Attendance;

class StampCorrectionRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'attendance_id',
        'target_date',
        'requested_clock_in',
        'requested_clock_out',
        'requested_break_start',
        'requested_break_end',
        'reason',
        'status',
        'approver_id',
        'approved_at',
    ];

    protected $casts = [
        'target_date' => 'date',
        'approved_at' => 'datetime',
    ];

    /**
     * 申請したユーザー
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * 対象の勤怠
     */
    public function attendance()
    {
        return $this->belongsTo(Attendance::class);
    }
}