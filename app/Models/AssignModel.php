<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssignModel extends Model
{
    use HasFactory;


    protected $table = 'assignment'; // Specify the table name

    protected $fillable = [
        'asset_name',
        'employee_name',
        'location',
        'department',
        'all_return',
        'inventory', // This will store JSON data
        'status',
    ];


    
    public function assetType()
{
    return $this->belongsTo(AssetType::class, 'asset_name', 'id');
}

public function employee()
{
    return $this->belongsTo(Employees::class, 'employee_name', 'id');
}

public function depart_ment()
{
    return $this->belongsTo(Department::class, 'department', 'id');
}


    
}