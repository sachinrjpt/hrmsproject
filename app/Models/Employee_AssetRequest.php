<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;


class Employee_AssetRequest extends Model
{
    use HasFactory;


 // Table name (if it does not follow the default naming convention)
    protected $table = 'employee_asset_requests';

    // Mass assignable attributes
    protected $fillable = [
        'employee_id',
        'quantity',
        'asset_type_ids',
        'remark',
        'status',
       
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

}