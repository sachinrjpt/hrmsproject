<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Asset_category extends Model
{
    use HasFactory;

    
    protected $table = 'asset_category'; // Specify the table name

    protected $fillable = [
        'name',
        'depreciation_rate',
        'status',
    ];


}