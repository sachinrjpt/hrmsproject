<?php

namespace App\Models;



use Illuminate\Database\Eloquent\Model;
use App\Models\Employees;

class CompensatoryLeaveRequest extends Model
{
    protected $table = 'compensatory_leave_requests';
    protected $primaryKey = 'id';

    protected $fillable = [
        'employee_id',
        'date',
        'check_in',
        'check_out',
        'duration',
        'status',
        'reporting_supervisor',
         'approved_at', 
        'rejected_at', 
        'reason', 
    ];

  public function employee()
{
    return $this->belongsTo(Employees::class, 'employee_id');
}
public function reportingSupervisor()
{
    return $this->belongsTo(Employees::class, 'reporting_supervisor');
}


}
