<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeaveBalance extends Model
{
    use HasFactory;

    // Optional: define fillable or guarded if you plan to use mass-assignment
    protected $fillable = [
        'employee_id',
        'leave_type_id',
        'entitlement',
        'used',
        'carried_forward',
        'balance',
    ];

    // Relationships
    public function employee()
    {
        return $this->belongsTo(Employees::class, 'employee_id');
    }

    public function leaveType()
    {
        return $this->belongsTo(LeaveType::class, 'leave_type_id');
    }
}
