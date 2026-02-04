<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory; // Change from Model to Authenticatable
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens; // Import Sanctum API Token

class Employees extends Authenticatable // Extend Authenticatable for authentication
{
    use HasApiTokens;
    use HasFactory, Notifiable; // Required for createToken()

    protected $table = 'employees'; // Define the table name

    protected $fillable = [
        'employee_id',
        'pass_id',
        'first_name',
        'last_name',
        'profile_image',
        'phone',
        'email',
        'password',
        'emergency_contact',
        'country',
        'state',
        'district',
        'zip_code',
        'attendance_time',
        'employee_type',
        'account_number',
        'bank_name',
        'ifsc_code',
        'branch_address',
        'account_holder_name',
        'account_type',
        'salaryType',
        'probation_start_date',
        'probation_end_date',
        'start_date',
        'end_date',
        'monthly_consultancy',
        'increment',
        'staff_loan_installment',
        'tds_deduction',
        'immediate_supervisor', // fgkhfjk
        'additional_supervisor', // fgkhfjk
        'pf_account_no',
        'basic_pay',
        'special_allowance',
        'hra',
        'conveyance_allowance',
        'medical_allowance',
        'total_pay',
        'deductions',
        'employees_provident_fund',
        'professional_tax',
        'income_tax',
        'employers_contribution',
        'employers_provident_fund',
        'gratuity',
        'cost_to_organization',
        'portfolio',
        'designation',
        'project_affiliation',
        'hire_date',
        'joining_date',
        'tenure_of_work',
        'leaving_reason',
        'volunt_termination',
        'reporting_to',
        'reporting_supervisor',
        'secondary_supervisor',
        'hr',
        'branch',
        'mediclaim_policy',
        'next_of_kin',
        'no_of_adult_dependants',
        'minor_dependants',
        'qualification',
        'majorsubject',
        'dob',
        'gender',
        'marital_status',
        'uan_no',
        'social_category',
        'name_pan',
        'pan_no',
        'name_aadhar',
        'aadhar_no',
        'permanent_address',
        'present_address',
        'address_proof',
        'blood_group',
        'religion',
        'work_permit',
        'emergency_contact_person',
        'emergency_contact_relationship',
        'emergency_contact_number',
        'policy',
        'agent',
        'ipdata',
        'apdata',
        'is_team',
    ];

    // protected $hidden = [
    //     'password',
    // ];

    // protected $casts = [
    //     'status' => 'string',
    // ];

    // Relationship to EmployeePermission

    public function permissions()
    {
        return $this->hasMany(EmployeePermission::class, 'employee_id', 'id');
    }

    // Check if the employee has a specific permission
    public function hasPermission($resource, $permission)
    {
        return $this->permissions()
            ->where('resource', $resource)
            ->where('permission', $permission)
            ->exists();
    }

    public function hasPermission2($module, $action)
    {
        return isset($this->permissions[$module]) && in_array($action, $this->permissions[$module]);
    }

    public function designations()
    {
        return $this->belongsTo(EmployeeDestination::class, 'designation', 'id');
    }

    public function immed_supervisor()
    {
        return $this->belongsTo(Employees::class, 'immediate_supervisor', 'id');
    }

    public function adi_supervisor()
    {
        return $this->belongsTo(Employees::class, 'additional_supervisor', 'id');
    }

    public function rp_supervisor()
    {
        return $this->belongsTo(Employees::class, 'reporting_supervisor', 'id');
    }

    public function portfolios()
    {
        return $this->belongsTo(Portfolio::class, 'portfolio', 'id');
    }

    public function emp_type()
    {
        return $this->belongsTo(EmployeetypeModel::class, 'employee_type', 'id');
    }

    public function supervisor()
    {
        return $this->belongsTo(Employees::class, 'reporting_supervisor');
    }

    public function leaveEntitlement()
    {
        return $this->hasMany(LeaveEntitlement::class, 'employee_category', 'employee_category');
    }

    public function leaveType()
    {
        return $this->belongsTo(LeaveType::class, 'leave_type_id');
    }

    public function getExitDateAttribute($value)
    {
        if (empty($value) || $value == '0000-00-00') {
            return null;
        }

        return Carbon::parse($value);
    }
    public function primaryReportees()
{
    return $this->hasMany(Employees::class, 'reporting_supervisor', 'id');
}


public function secondaryReportees()
{
    return $this->hasMany(Employees::class, 'secondary_supervisor', 'id');
}
}
