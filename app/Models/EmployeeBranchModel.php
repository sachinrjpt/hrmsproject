<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeBranchModel extends Model
{
    use HasFactory;

        // Define the correct table name
        protected $table = 'employee_branch';

        // Define fillable fields for mass assignment
        protected $fillable = ['branch'];
        
}