<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    use HasFactory;


    protected $table = 'inventory'; // Define the table name explicitly (optional)

    protected $fillable = [
        'asset_id',
        'asset_name',
       
        'condition_before_disposal',
        'supporting_documents',
        'reason_for_disposal',
       

        'asset_details',
        'purchase_date',
        'puchase_cost',
        'vendor',
        'project_name',
        'project_code',
        'project_activity',
        'voucher_number',
        'voucher_date',
        'status',
        
        'assigned_user',
        'assigned_date',
        'depreciation_rate',
        'current_value',
        'office_location',
        'remarks',

        'barcode',
    ];

    // public function assetType()
    // {
    //     return $this->belongsTo(AssetType::class, 'asset_name', 'id');
    // }

// app/Models/Inventory.php


public function assetType()
{
    return $this->belongsTo(AssetType::class, 'asset_name'); // 'asset_name' is foreign key
}

    
}