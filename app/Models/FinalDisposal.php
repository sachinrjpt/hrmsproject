<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FinalDisposal extends Model
{
    use HasFactory;
    
    protected $table = 'inventory'; // Specify the table name

    protected $fillable = [
        'disposal_date',
        'disposal_method',
        'recipient_name',
        'recipient_contact',
        'amount_received',
        'mode_of_transfer',
        'supporting_documents',
        'final_remarks',
        'status',
        'final_action',
    ];
    
}



