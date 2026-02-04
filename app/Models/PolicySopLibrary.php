<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PolicySopLibrary extends Model
{
    use HasFactory;

    protected $fillable = [
        'document_title',
        'description',
        'file_path',
        'document_language',
        'category_id',
        'version',
        'upload_date',
        'status',
        'uploaded_by',
    ];

    protected $casts = [
        'upload_date' => 'datetime', // Add this line
    ];

    public function uploader()
    {
        return $this->belongsTo(Employees::class, 'uploaded_by'); // Assuming Employee model
    }
    
      public function category()
    {
        return $this->belongsTo(PoliciesCategory::class, 'category_id');
    }

}