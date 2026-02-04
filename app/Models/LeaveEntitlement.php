<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeaveEntitlement extends Model
{
    protected $fillable = [
        'leave_type_id', 'employee_category', 'tenure_band', 'annual_entitlement', 'max_carry_forward_days'
    ];

    public function leaveType()
    {
        return $this->belongsTo(LeaveType::class, 'leave_type_id');
    }
    public function employee()
    {
        return $this->belongsTo(Employees::class, 'employee_category', 'employee_category');
    }
    
}