<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LeaveType extends Model
{
    use HasFactory;

    protected $table = 'leave_types';

    protected $fillable = [
        'leave_name',
        'short_code',
        'expires_annually',
        'carry_forward_allowed',
        'applicable_categories',
        'gender_applicability',
        'sandwich_rule_applicable',
        'usable_during_notice_period',
    ];

    protected $casts = [
        'expires_annually' => 'boolean',
        'carry_forward_allowed' => 'boolean',
        'sandwich_rule_applicable' => 'boolean',
        'usable_during_notice_period' => 'boolean',
    ];
    
    
    
    public function leaveType()
    {
        return $this->belongsTo(LeaveType::class, 'leave_type_id');
    }
}
