<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssetType extends Model
{
    use HasFactory;

     // Define the correct table name
     protected $table = 'asset_type';

     // Define fillable fields for mass assignment
     protected $fillable = ['name','barcode','status','prefix','category','concession','depreciation_rate'];



     public function categories()
     {
         return $this->belongsTo(Asset_category::class, 'category', 'id');
     }
     
     public function inventories()
     {
         return $this->hasMany(Inventory::class, 'asset_name', 'id');
     }
     
     
     
}