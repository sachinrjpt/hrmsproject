<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Holiday extends Model
{
    use HasFactory;

    // Define which fields can be mass assigned
    protected $fillable = [
        'name', 'date', 'type', 'description', 'year'
    ];

    // Cast the 'date' field to a Carbon instance
    protected $dates = ['date'];
}
