<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssignAsset extends Model
{
    
    protected $table = 'assign_asset';

    protected $fillable = [
        'employee_id',
        'request_id',
        'asset_type_id',
        'asset_id',
        'remarks',
        'status',
        'assign_date',
         'assigned_by', 
         'return_reason',
         'returned_at',
    ];

    public $timestamps = true;

    // Relationships (optional)
    public function employee()
    {
        return $this->belongsTo(Employees::class, 'employee_id');
    }

    public function assetType()
    {
        return $this->belongsTo(AssetType::class, 'asset_type_id');
    }

    public function asset()
    {
        return $this->belongsTo(Inventory::class, 'asset_id');
    }
    
    // In AssignAsset.php
public function asset_type()
{
    return $this->belongsTo(\App\Models\AssetType::class, 'asset_type_id');
}

public function maintenance()
{
    return $this->hasOne(AssetMaintenance::class, 'asset_id', 'asset_id')
                ->latest(); // Get the latest maintenance record
}


    
}
