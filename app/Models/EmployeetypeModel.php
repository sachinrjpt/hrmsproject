<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeetypeModel extends Model
{
    use HasFactory;

        // Define the correct table name
        protected $table = 'employee_type';

        // Define fillable fields for mass assignment
        protected $fillable = ['details','name','status'];
        
}