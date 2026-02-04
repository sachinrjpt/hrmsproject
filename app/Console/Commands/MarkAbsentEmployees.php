<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Attendance;
use App\Models\Employees;
use Carbon\Carbon;

class MarkAbsentEmployees extends Command
{
    protected $signature = 'attendance:mark-absent';
    protected $description = 'Mark employees absent if they did not punch in.';

    public function handle()
    {
        $yesterday = Carbon::yesterday();

        // ✅ Skip on Sundays
        if ($yesterday->isSunday()) {
            $this->info("Skipping absence check on Sunday.");
            return;
        }

        // ✅ Get Employees who already have attendance (Punch In or Out)
        $userIdsWithAttendance = Attendance::whereDate('check_in', $yesterday)
            ->where(function ($query) {
                $query->where('status', 'present')
                      ->orWhereNotNull('check_out'); // Completed attendance or present
            })
            ->pluck('user_id')
            ->toArray();

        // ✅ Find Employees who do not have completed attendance
        $absentUsers = Employees::whereNotIn('id', $userIdsWithAttendance)->get();

        // ✅ Mark Absent for Missing Users
        foreach ($absentUsers as $user) {
            Attendance::firstOrCreate(
                [
                    'user_id' => $user->id,
                    'check_in' => $yesterday->startOfDay(),
                ],
                [
                    'check_out' => $yesterday->endOfDay(),
                    'status' => 'absent',
                    'remark' => 'Auto-marked absence',
                ]
            );
            $this->info("Marked user ID {$user->id} as absent.");
        }

        $this->info("Absence marking completed.");
    }
}