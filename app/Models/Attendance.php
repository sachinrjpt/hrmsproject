<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;
    
    protected $table = 'attendances'; 

    
    protected $fillable = ['user_id','status','check_in', 'check_out', 'from_check_in', 'from_check_out','remark'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    protected $casts = [
        'check_in' => 'datetime',
        'check_out' => 'datetime',
    ];



  public function employee()
{
    return $this->belongsTo(Employees::class, 'user_id', 'id');
}
    
}