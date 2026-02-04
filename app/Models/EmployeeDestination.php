<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeDestination extends Model
{
    use HasFactory;

      // Define the correct table name
      protected $table = 'employee_designation';

      // Define fillable fields for mass assignment
      protected $fillable = ['designation', 'band','status'];
      
}