<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Portfolio extends Model
{
    use HasFactory;

      // Define the correct table name
      protected $table = 'portfolio';

      // Define fillable fields for mass assignment
      protected $fillable = ['name','status','department'];


      
public function department_r()
{
    return $this->belongsTo(Department::class, 'department', 'id');
}
      
}