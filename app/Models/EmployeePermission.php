<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeePermission extends Model
{
    use HasFactory;

    protected $table = 'employee_permissions';

    protected $fillable = [
        'employee_id',
        'resource',
        'permission',
    ];

    // Relationship to Employee model
    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }


    
}