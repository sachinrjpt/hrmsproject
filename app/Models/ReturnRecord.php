<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReturnRecord extends Model
{
    use HasFactory;
    protected $table = 'return_record'; 
    protected $fillable = [
        'employee_id',
        'asset_name',
        'department',
        'assign_id',
        'name',
        'date',
        'quantity',
    ];
}