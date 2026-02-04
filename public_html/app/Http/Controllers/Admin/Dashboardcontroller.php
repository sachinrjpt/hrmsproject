<?php

namespace App\Http\Controllers\Admin;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\AssetType; 
use App\Models\ReturnRecord; 
use App\Models\AssignModel; 
use App\Models\EmployeePermission; 
use App\Models\Asset_category; 
use App\Models\Inventory; 
use App\Models\Employee_AssetRequest;
use App\Models\Employees; 
use Yajra\DataTables\Facades\DataTables;

class Dashboardcontroller extends Controller
{
    public function deletedummyrow($table,$id){
        $delete = DB::table($table)->where('id',$id)->delete();
        return redirect()->back()->with('success','Deleted Successfully...');
    }
    public function dashboard(){
        return view('admin.dashboard');
    }


    public function asset_type(Request $request){
        if ($request->ajax()) {
            $query = AssetType::with('categories')->latest();
            $data = $query->get();
            return DataTables::of($data)
            ->addColumn('concession', function ($row) {
                return $row->concession .'%';
            })
            ->addColumn('category', function ($row) {
                return optional($row->categories)->name ?? "N/A";
            })
            ->addColumn('status', function ($row) {
                return $row->status == 'Y' 
                    ? '<span class="badge badge-success d-inline-flex align-items-center badge-xs">
                        <i class="ti ti-point-filled me-1"></i>Active
                       </span>' 
                    : '<span class="badge badge-danger d-inline-flex align-items-center badge-xs">
                        <i class="ti ti-point-filled me-1"></i>Inactive
                       </span>';
            })
                ->addColumn('action', function ($row) {
                    return '
                        <div class="action-icon d-inline-flex">
                            <a href="/asset/edit-assettype/'.$row->id.'" class="me-2 edit-employee">
                                <i class="ti ti-edit"></i>
                            </a>
                            <a href="#" onclick="setDeleteId('.$row->id.')" class="delete-employee" data-id="'.$row->id.'" data-bs-toggle="modal" data-bs-target="#delete_modal">
                                <i class="ti ti-trash"></i>
                            </a>
                        </div>
                    ';
                })
                ->rawColumns(['status', 'action'])
                ->make(true);
        }
        return view('admin.assets.asset_type');
    }

    public function categories(Request $request){
        if ($request->ajax()) {
            $query = Asset_category::latest();
            $data = $query->get();
            return DataTables::of($data)
            ->addColumn('status', function ($row) {
                return $row->status == 'Y' 
                    ? '<span class="badge badge-success d-inline-flex align-items-center badge-xs">
                        <i class="ti ti-point-filled me-1"></i>Active
                       </span>' 
                    : '<span class="badge badge-danger d-inline-flex align-items-center badge-xs">
                        <i class="ti ti-point-filled me-1"></i>Inactive
                       </span>';
            })
                ->addColumn('action', function ($row) {
                    return '
                        <div class="action-icon d-inline-flex">
                            <a href="/asset/edit-category/'.$row->id.'" class="me-2 edit-employee">
                                <i class="ti ti-edit"></i>
                            </a>
                            <a href="#" onclick="setDeleteId('.$row->id.')" class="delete-employee" data-id="'.$row->id.'" data-bs-toggle="modal" data-bs-target="#delete_modal">
                                <i class="ti ti-trash"></i>
                            </a>
                        </div>
                    ';
                })
                ->rawColumns(['status', 'action'])
                ->make(true);
        }
        return view('admin.assets.categories');
    }


    public function category_store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'status' => 'required|in:Y,N',
        ]);
    
        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }
        Asset_category::create([
            'name' => $request->name,
            'status' => $request->status,
        ]);
    
        return response()->json([
            'status' => 'success',
            'message' => 'Category added successfully!'
        ]);
    }
  
    public function edit_category(Request $request,$id)
    {
        $row = Asset_category::findorfail($id);
     
        if($request->method() == "POST"){
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'status' => 'required|in:Y,N',
        ]);
    
        // if ($validator->fails()) {
        //     return response()->json([
        //         'errors' => $validator->errors()
        //     ], 422);
        // }

            $row->name = $request->name;
            $row->status = $request->status;
        $row->save();
        return redirect('/asset/categories')->with('success','Updated Successfully..');

    }else{
        return view('admin.assets.edit_categories',compact('row'));
    }

    

    }
    
    
    public function editassettype(Request $request, $id)
    {
        $row = AssetType::findOrFail($id);
    
        if ($request->isMethod('post')) {
            // Validate form inputs
            $request->validate([
                'name' => 'required|string|max:255',
                'status' => 'required|in:Y,N',
                'concession' => 'required',
                'category' => 'required',
            ]);
    

              // // Generate asset_id in the format UT-LP-001
        $lpCode = strtoupper($request->prefix); // Ensure LP code is uppercase

        $lastInventory = AssetType::where('prefix', 'LIKE', "UT-$lpCode-%")
                                ->latest('id')
                                ->first();
        $newNumber = $lastInventory ? intval(substr($lastInventory->prefix, -3)) + 1 : 1;
        $prefix_r = sprintf("UT-%s-%03d", $lpCode, $newNumber);
            // Update the asset type
            $row->update([
                'prefix' => $prefix_r,
                // 'name' => $request->name,
                'status' => $request->status,
                'name' => $request->name,
                'concession' => $request->concession,
                'category' => $request->category,
            ]);
    
            // Redirect back with success message
            return redirect()->route('asset_type')->with('success', 'Asset Type updated successfully!');
        }
    
        return view('admin.assets.editasset_type', compact('row'));
    }
    

    public function asset_store(Request $request)
{
    $validator = Validator::make($request->all(), [
        'name' => 'required|string|max:255',
        'prefix' => 'required',
        'concession' => 'required',
        'category' => 'required',
        'status' => 'required|in:Y,N',
    ],[
        'concession' => 'The depreciation rate field is required',
        ]);

    if ($validator->fails()) {
        return response()->json([
            'errors' => $validator->errors()
        ], 422);
    }
    
        // // Generate asset_id in the format UT-LP-001
        $lpCode = strtoupper($request->prefix); // Ensure LP code is uppercase

        $lastInventory = AssetType::where('prefix', 'LIKE', "UT-$lpCode-%")
                                ->latest('id')
                                ->first();
        $newNumber = $lastInventory ? intval(substr($lastInventory->prefix, -3)) + 1 : 1;
        $prefix_r = sprintf("UT-%s-%03d", $lpCode, $newNumber);
    // Save employee (Replace this with your actual model logic)
    
    AssetType::create([
        'prefix' => $prefix_r,
        'name' => $request->name,
        'concession' => $request->concession,
        'category' => $request->category,
        'status' => $request->status,
    ]);

    return response()->json([
        'status' => 'success',
        'message' => 'Asset type added successfully!'
    ]);
}

public function inventory(Request $request){
    if ($request->ajax()) {
        $query = Inventory::with('assetType')->latest();
        $data = $query->get();
        return DataTables::of($data)
        ->addColumn('asset_name', function ($row) {
            return $row->assetType ? $row->assetType->name : 'N/A';
        })
        ->addColumn('purchase_date', function ($row) {
            return \Carbon\Carbon::parse($row->purchase_date)->format('d-m-Y');
        })
        ->addColumn('voucher_date', function ($row) {
            return \Carbon\Carbon::parse($row->voucher_date)->format('d-m-Y');
        })
        ->addColumn('status', function ($row) {
            $statusLabels = [
                'Available'    => ['class' => 'badge-success', 'text' => 'Available'],
                'Assigned'     => ['class' => 'badge-primary', 'text' => 'Assigned'],
                'Needs Repair' => ['class' => 'badge-warning', 'text' => 'Needs Repair'],
                'Missing'      => ['class' => 'badge-secondary', 'text' => 'Missing'],
                'Disposed'     => ['class' => 'badge-danger', 'text' => 'Disposed'],
            ];
        
            $status = $row->status ?? 'Unknown';
            $class  = $statusLabels[$status]['class'] ?? 'badge-dark';
            $text   = $statusLabels[$status]['text'] ?? 'No Status Found';
        
            return '<span class="badge ' . $class . ' d-inline-flex align-items-center badge-xs">
                        <i class="ti ti-point-filled me-1"></i>' . $text . '
                    </span>';
        })
        
            ->addColumn('action', function ($row) {
                return '
                    <div class="action-icon d-inline-flex">
                        <a href="/asset/edit-inventory/'.$row->id.'" class="me-2 edit-employee">
                            <i class="ti ti-edit"></i>
                        </a>
                        <a href="#" onclick="setDeleteId('.$row->id.')" class="delete-employee" data-id="'.$row->id.'" data-bs-toggle="modal" data-bs-target="#delete_modal">
                            <i class="ti ti-trash"></i>
                        </a>
                    </div>
                ';
            })
            ->rawColumns(['status', 'action'])
            ->make(true);
    }
    return view('admin.assets.inventory.index');
}

public function editinventory(Request $request, $id) {
    $row = Inventory::findOrFail($id);

    if ($request->isMethod('post')) {
        $validator = Validator::make($request->all(), [
            'asset_name' => 'required|exists:asset_type,id',
            'asset_details' => 'required|string',
            'purchase_date' => 'required|date',
            'puchase_cost' => 'required|numeric|min:0',
            'vendor' => 'required|string|max:255',
            'project_name' => 'required|string|max:255',
            'project_code' => 'required|string|max:255',
            'project_activity' => 'required|string|max:255',
            'voucher_number' => 'required|string|max:255',
            'voucher_date' => 'required|date',
            // 'status' => 'required|in:Y,N',
            'asset_id' => 'required|string|max:10',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $row->update($request->all());

        return response()->json(['status' => 'success', 'message' => 'Inventory updated successfully', 'asset_id' => $row->asset_id]);
    }

    return view('admin.assets.inventory.edit', compact('row'));
}


public function addinventory(Request $request) {
    if ($request->method() == "POST") {
        $validator = Validator::make($request->all(), [
            'asset_name' => 'required|exists:asset_type,id',
            'asset_details' => 'required|string',
            'purchase_date' => 'required|date',
            'puchase_cost' => 'required|numeric|min:0',
            'vendor' => 'required|string|max:255',
            'project_name' => 'required|string|max:255',
            'project_code' => 'required|string|max:255',
            'project_activity' => 'required|string|max:255',
            'voucher_number' => 'required|string|max:255',
            'voucher_date' => 'required|date',
            'asset_id' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }


        // dd($request->all());

        // Save asset inventory
        Inventory::create(array_merge($request->all()));

        return response()->json(['status' => 'success', 'message' => 'Inventory saved successfully']);
    }

    return view('admin.assets.inventory.add');
}

public function assetassignment(Request $request){
    if ($request->ajax()) {
        $query = AssignModel::with('assetType')->with('employee')->latest();
        $data = $query->get();
        return DataTables::of($data)
        ->addColumn('asset_name', function ($row) {
            return $row->assetType ? $row->assetType->name : 'N/A';
        })
        ->addColumn('employee_name', function ($row) {
            return $row->employee ? $row->employee->first_name.' '.$row->employee->middle_name.' '.$row->employee->last_name : 'N/A';
        })
        ->addColumn('department', function ($row) {
            return $row->depart_ment ? $row->depart_ment->name : 'N/A';
        })
        ->addColumn('status', function ($row) {
            return $row->status == 'Y' 
                ? '<span class="badge badge-success d-inline-flex align-items-center badge-xs">
                    <i class="ti ti-point-filled me-1"></i>Active
                   </span>' 
                : '<span class="badge badge-danger d-inline-flex align-items-center badge-xs">
                    <i class="ti ti-point-filled me-1"></i>Inactive
                   </span>';
        })
            ->addColumn('action', function ($row) {
                return '
                    <div class="action-icon d-inline-flex">
                        <a href="/asset/edit-assignment/'.$row->id.'" class="me-2 edit-employee">
                            <i class="ti ti-edit"></i>
                        </a>
                        <a href="#" onclick="setDeleteId('.$row->id.')" class="delete-employee" data-id="'.$row->id.'" data-bs-toggle="modal" data-bs-target="#delete_modal">
                            <i class="ti ti-trash"></i>
                        </a>
                    </div>
                ';
            })
            ->rawColumns(['status', 'action'])
            ->make(true);
    }
    return view('admin.assets.assignment.index');
}

public function assetassignment_create(Request $request){
    if($request->method() == "POST"){
        $request->validate([
            'asset_name' => 'required',
            'employee_name' => 'required',
            'location' => 'required',
            'department' => 'required',
            'status' => 'required|in:Y,N',
        ]);


        $last_id = AssignModel::latest('id')->value('id');


        $currunt_id =  $last_id+1;
        

        $inventory = [];

        $i = 0;

        foreach($request->inventory as $key => $value){
            $inventory[$i]['name'] = $value['name'];
            $inventory[$i]['date'] = $value['date'];
            $inventory[$i]['quantity'] = $value['quantity'];
            $inventory[$i]['status'] = 'N';
            
            $n = new ReturnRecord;
            $n->employee_id = $request->employee_name;
            $n->asset_name = $request->asset_name;
            $n->department = $request->department;
            $n->assign_id = $currunt_id;
            $n->assign_id = $currunt_id;
            $n->name = $value['name'];
            $n->date = $value['date'];
            $n->quantity = $value['quantity'];
            $n->save();
            $i++;   
        }

        $new = new AssignModel;
        $new->asset_name = $request->asset_name;
        $new->employee_name = $request->employee_name;
        $new->location = $request->location;
        $new->department = $request->department;
        $new->all_return = "N";
        $new->status = $request->status;
        $new->inventory = json_encode($inventory);
        $new->save();
        return response()->json(['status' => 'success', 'message' => 'Assigned successfully']);
    }else{
        return view('admin.assets.assignment.add');
    }
}


public function edit_assignment(Request $request,$id){
    $row = AssignModel::findorfail($id);

    // echo "<pre>";

    $inventory_count = json_decode($row->inventory, true);
   $total_invenotry = count($inventory_count);

    if ($request->method() == "POST") {
        $request->validate([
            'asset_name' => 'required',
            'employee_name' => 'required',
            'location' => 'required',
            'department' => 'required',
            'status' => 'required|in:Y,N',
        ]);

        $inventory = [];

        $i = 0;

        $last_id = AssignModel::latest('id')->value('id');


        $currunt_id =  $last_id+1;

        ReturnRecord::where('assign_id',$row->id)->delete();
        foreach($request->inventory as $key => $value){
            $inventory[$i]['name'] = $value['name'];
            $inventory[$i]['date'] = $value['date'];
            $inventory[$i]['quantity'] = $value['quantity'];
            $inventory[$i]['status'] = $value['status'] ?? 'N';
            $n = new ReturnRecord;
            $n->employee_id = $request->employee_name;
            $n->asset_name = $request->asset_name;
            $n->department = $request->department;
            $n->assign_id = $row->id;
            $n->name = $value['name'];
            $n->date = $value['date'];
            $n->quantity = $value['quantity'];
            $n->save();
            $i++;   
        }

        $new_in_count = count($inventory);
        

        $row->asset_name = $request->asset_name;
        $row->employee_name = $request->employee_name;
        $row->location = $request->location;
        if($new_in_count > $total_invenotry){
            $row->all_return = "N";
        }

        

        $row->department = $request->department;
        $row->status = $request->status;
        $row->inventory = json_encode($inventory);
        $row->save();
        return response()->json(['status' => 'success', 'message' => 'Assigned Updated Successfully']);
    }
    return view('admin.assets.assignment.edit',compact('row')); 
}  


public function returnmanage(Request $request){
    if ($request->ajax()) {
        $query = AssignModel::with('assetType')->with('employee')->latest();
        $data = $query->get();
        return DataTables::of($data)
        ->addColumn('asset_name', function ($row) {
            return $row->assetType ? $row->assetType->name : 'N/A';
        })
        ->addColumn('created_at', function ($row) {
            return $row->created_at ? $row->created_at->format('d-m-Y') : 'N/A';
        })

        ->addColumn('updated_at', function ($row) {
            return $row->updated_at ? $row->updated_at->format('d-m-Y') : 'N/A';
        })
        
        ->addColumn('employee_name', function ($row) {
            return $row->employee ? $row->employee->first_name.' '.$row->employee->middle_name.' '.$row->employee->last_name : 'N/A';
        })
        ->addColumn('department', function ($row) {
            return $row->depart_ment ? $row->depart_ment->name : 'N/A';
        })
        ->addColumn('status', function ($row) {
            return $row->status == 'Y' 
                ? '<span class="badge badge-success d-inline-flex align-items-center badge-xs">
                    <i class="ti ti-point-filled me-1"></i>Active
                   </span>' 
                : '<span class="badge badge-danger d-inline-flex align-items-center badge-xs">
                    <i class="ti ti-point-filled me-1"></i>Inactive
                   </span>';
        })
            ->addColumn('action', function ($row) {
                if($row->all_return == "Y"){
                return '
                    <div class="">
                        <a href="/asset/return-asset/'.$row->id.'" class="me-2 btn btn-sm text-white btn-success">
                          All Returned
                        </a>
                       
                    </div>
                ';
            }else{
                return '
                    <div class="">
                        <a href="/asset/return-asset/'.$row->id.'" class="me-2 btn btn-sm text-white btn-info">
                           Return Now
                        </a>
                       
                    </div>
                ';
            }
            })
            ->rawColumns(['status', 'action'])
            ->make(true);
    }
    return view('admin.assets.return.index');   
}

public function returnasset(Request $request,$id){
    $row  = AssignModel::findorfail($id);
    if($request->method() == "POST"){

        $inventory_count = json_decode($row->inventory, true);
        $total_invenotry = count($inventory_count);
        $inventory = [];
        $i = 0;
        foreach($request->inventory as $key => $value){
            $inventory[$i]['name'] = $value['name'];
            $inventory[$i]['date'] = $value['date'];
            $inventory[$i]['quantity'] = $value['quantity'];
            $inventory[$i]['status'] = $value['status'] ?? "N";
            $i++;
        }
        
        $totalY = count(array_filter($inventory, function ($item) {
            return $item['status'] === 'Y';
        }));


        if($totalY == $total_invenotry){
            $row->all_return = "Y";
        }else{
            $row->all_return = "N";
        }
        
        $row->inventory = json_encode($inventory);
        $row->save();
        return response()->json(['status' => 'success', 'message' => 'Assigned Updated Successfully']);
        
    }else{
        return view('admin.assets.return.return_asset',compact('row'));    
    }
}


public function usersmanagement(Request $request)
{
    $employees = Employees::with('permissions') // Eager load the 'permissions' relationship
        ->whereHas('permissions') // Only include employees who have permissions
        ->get(); // Paginate the results

    return view('admin.roles.teams', compact('employees'));
}

public function editusersmanagement(Request $request, $employeeid){
    $employee = Employees::find($employeeid);
    
    if ($employee) {
        $permissions = EmployeePermission::where('employee_id', $employee->id)
            ->get()
            ->keyBy(function ($item) {
                return "{$item->resource}_{$item->permission}";
            });

        return view('admin.roles.edit', compact('employee', 'permissions')); // Pass permissions to the view
    }

    return response()->json(['error' => 'Employee not found'], 404);
}



public function assignPermissions(Request $request)
{
    $employee = Employees::find($request->employee_name);
    if (!$employee) {
        return redirect()->back()->with('error', 'Employee not found.');
    }

    // Retrieve the permissions data from the request
    $permissions = $request->input('permissions', []);

    // Get existing permissions for the employee
    $existingPermissions = EmployeePermission::where('employee_id', $employee->id)
        ->get()
        ->keyBy(function ($item) {
            return "{$item->resource}_{$item->permission}";
        });

    // Loop through all possible permissions (even unchecked ones)
    $allResources = ['employees', 'attendence', 'department', 'assets'];
    $allActions = ['read', 'write', 'update', 'delete'];

    foreach ($allResources as $resource) {
        foreach ($allActions as $action) {
            $permissionKey = "{$resource}_{$action}";

            // If the permission is checked in the request
            if (isset($permissions[$resource][$action]) && $permissions[$resource][$action] == 1) {
                // If permission doesn't already exist, create it
                if (!$existingPermissions->has($permissionKey)) {
                    EmployeePermission::create([
                        'employee_id' => $employee->id,
                        'resource'    => $resource,
                        'permission'  => $action,
                    ]);
                }
            } else {
                // If permission is unchecked and exists in the database, delete it
                if ($existingPermissions->has($permissionKey)) {
                    $existingPermissions->get($permissionKey)->delete();
                }
            }
        }
    }

    // Update additional fields
    $employee->is_team = $request->is_team == "Y" ? "Y" : "N";
    $employee->save();

    return redirect()->back()->with('success', 'Permissions updated successfully!');
}


public function employee_requests(Request $request){
    if ($request->ajax()) {

        if(Auth::check()){
            $user = Auth::user();
            $role = $user->role;
            if($role == "superadmin"){

                
                $query = Employee_AssetRequest::with('employee')->latest();
            }else{
                $query = Employee_AssetRequest::with('employee')->where('employee_id',$user->id)->latest();
            }
        }
        else{
            $query = Employee_AssetRequest::with('employee')->latest();
       
        }

      


         // Apply Filters
         if ($request->designation) {
            $query->where('employee_id', $request->designation);
        }
        if ($request->status) {
            $query->where('status', $request->status);
        }else{
            if(Auth::check()){
                $user = Auth::user();
                $role = $user->role;
                if($role == "superadmin"){
                    $query->where('status','hr_approved');
                }
            }
           
        }

        


         

        $data = $query->get();
        
        
        // $query = Employee_AssetRequest::with('employee')->latest();
        // $data = $query->get();
    
        return DataTables::of($data)
            ->addColumn('status', function ($row) {
                return match($row->status) {
                    'requested'       => '<span class="badge badge-primary">Employee Requested</span>',
                    'under_review'    => '<span class="badge badge-warning">Under Review</span>',
                    'hr_approved'     => '<span class="badge badge-info">HR Approved</span>',
                    'hr_rejected'     => '<span class="badge badge-danger">HR Rejected</span>',
                    'admin_confirmed' => '<span class="badge badge-success">Confirmed</span>',
                    'admin_rejected'  => '<span class="badge badge-danger">Rejected</span>',
                    default           => '<span class="badge badge-secondary">Unknown</span>',
                };
            })
            ->addColumn('name', function ($row) {
                return $row->employee->first_name . ' ' .
                       ($row->employee->middle_name ? $row->employee->middle_name . ' ' : '') .
                       $row->employee->last_name;
            })
            ->addColumn('asset_types', function ($row) {
                // Return asset type names joined by comma
                return $row->assetTypes->pluck('name')->implode(', ');
            })
            ->addColumn('action', function ($row) {
                if( Auth::check() && Auth::user()->role == "superadmin"){
                if ($row->status == "admin_confirmed" || $row->status == "admin_rejected" || $row->status == "pending" || $row->status == "hr_rejected") {
                    return '<span class="badge badge-primary">No Action</span>';
                }else{
                    return '
                    <div class="action-buttons d-inline-flex gap-2">
        <a href="javascript:void(0);" class="btn btn-danger btn-sm text-white decline-btn" onclick="confirmAction(\'decline\', ' . $row->id . ')">
            <i class="ti ti-x"></i> Decline Request
        </a>
        <a href="javascript:void(0);" class="btn btn-success btn-sm text-white approve-btn" onclick="confirmAction(\'approved\', ' . $row->id . ')">
            <i class="ti ti-check"></i> Approve & Forward
        </a>
    </div>';
  }
}else{
    if ($row->status == "requested") {
                    return '
                    <div class="action-buttons d-inline-flex gap-2">
        <a href="javascript:void(0);" class="btn btn-danger btn-sm text-white decline-btn" onclick="confirmAction(\'decline\', ' . $row->id . ')">
            <i class="ti ti-x"></i> Decline Request
        </a>
        <a href="javascript:void(0);" class="btn btn-success btn-sm text-white approve-btn" onclick="confirmAction(\'approved\', ' . $row->id . ')">
            <i class="ti ti-check"></i> Approve & Forward
        </a>
    </div>';    
                }else{
                    return '<span class="badge badge-primary">No Action</span>';
                }
            }   
            })
            ->rawColumns(['status', 'action'])
            ->make(true);
    }
    
  return view('admin.assets.employee_requests');
}

public function employee_requests_accept_decline(Request $request, $status, $requestid)
{
    $row = Employee_AssetRequest::findOrFail($requestid);

    if (Auth::check()) {
        if (Auth::user()->role == "superadmin") {
            if ($status == "approved") {
                $row->status = "admin_confirmed";
                $message = "Request successfully confirmed. The employee will receive the asset shortly.";
            } elseif ($status == "decline") {
                $row->status = "admin_rejected";
                $message = "Request has been rejected by the Admin. The employee has been notified.";
            } else {
                abort(404);
            }
        } elseif (Auth::user()->role == "hr") {
            if ($status == "approved") {
                $row->status = "hr_approved";
                $message = "Request approved by HR and forwarded to Admin for final confirmation.";
            } elseif ($status == "decline") {
                $row->status = "hr_rejected";
                $message = "Request has been declined by HR. The employee has been notified.";
            } else {
                abort(404);
            }
        } else {
            abort(403, "Unauthorized action.");
        }
    }
    
    $row->save();
    return redirect()->back()->with('success', $message);
}

public function model_type_depreciation(Request $request)
{
    $model = AssetType::find($request->model_id);

    if ($model) {
        return response()->json([
            'status' => true,
            'message' => 'Model data retrieved successfully!',
            'concession' => $model->concession
        ]);
    } else {
        return response()->json([
            'status' => false,
            'message' => 'Model not found!',
            'concession' => null
        ], 404);
    }
}
}