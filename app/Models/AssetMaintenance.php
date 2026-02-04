<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssetMaintenance extends Model
{
    use HasFactory;

    protected $fillable = [
        'request_id',
        'asset_type',
        'asset_id',
        'requested_by',
        'request_date',
        'issue_description',
        'status',
        'project_names',
        'budget_items',
        'assigned_technician',
        'repair_cost',
        'repair_description',
        'budget_requested_by',

    ];

    public function employee()
    {
        return $this->belongsTo(Employees::class, 'requested_by','employee_id');
    }
    
    public function requester()
    {
        return $this->belongsTo(Employees::class, 'requested_by', 'id');
    }
    

public function assetType() {
    return $this->belongsTo(AssetTypes::class, 'asset_type_id');
}


public function budgetRequester()
{
    return $this->belongsTo(Employees::class, 'budget_requested_by'); // ya EmployeeUser::class if using that
}



}
