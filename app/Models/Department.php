<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    use HasFactory;


      // Define the correct table name
      protected $table = 'department';

      // Define fillable fields for mass assignment
      protected $fillable = ['name','status'];
      
}