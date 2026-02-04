<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Disposal extends Model
{
    use HasFactory;
    protected $table = 'inventory'; // Specify the table name

    protected $fillable = [
        'asset_name',
        'asset_id',
        'condition_before_disposal',
        'supporting_documents',
        'reason_for_disposal',
        'remarks',
        'status'
    ];

}
