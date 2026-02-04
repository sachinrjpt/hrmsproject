<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeaveApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'leave_type_id',
        'start_date',
        'end_date',
        'day_type',          // ✅ ADD
        'half_day_type',
        'days_requested',
        'reason',
        'status',
        'approval_details',
    ];

    public function employee()
    {
        return $this->belongsTo(Employees::class);
    }

    public function leaveType()
    {
        return $this->belongsTo(LeaveType::class);
    }
}
