<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;


class Employee_AssetRequestModification extends Model
{
    use HasFactory;


 // Table name (if it does not follow the default naming convention)
    protected $table = 'employee_asset_request_modifications';

    // Mass assignable attributes
    protected $fillable = [
        'emp_request_id',
        'employee_id',
        'asset_type_ids',
        'quantity',
        'remark',
        'status',
        'modified_by',
    ];
    
    // Automatically cast JSON fields to array
    protected $casts = [
        'asset_type_ids' => 'array',
    ];

    /**
     * Relationship: Employee who made the request.
     */
    public function employee()
    {
        return $this->belongsTo(Employees::class, 'employee_id', 'id');
    }
  
    public function getAssetTypesAttribute()
    {
        return AssetType::whereIn('id', $this->asset_type_ids ?? [])->get();
    }


 public function employeeAssetRequest()
    {
        return $this->belongsTo(Employee_AssetRequest::class, 'emp_request_id');
    }


}