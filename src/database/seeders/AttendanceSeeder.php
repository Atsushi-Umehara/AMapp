<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Attendance;
use App\Models\User;

class AttendanceSeeder extends Seeder
{
    public function run()
    {
        $user = User::first();

        if (!$user) {
            return;
        }

        Attendance::updateOrCreate(
            [
                'user_id' => $user->id,
                'work_date' => now()->toDateString(),
            ],
            [
                'clock_in' => '09:00:00',
                'clock_out' => '18:00:00',
                'break_minutes' => 60,
                'status' => 'finished',
            ]
        );
    }
}