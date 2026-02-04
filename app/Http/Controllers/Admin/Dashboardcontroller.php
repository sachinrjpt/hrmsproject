<?php

namespace App\Http\Controllers\Admin;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\dispossal_assets_requests;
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
use App\Models\Disposal;
use App\Models\Employee_AssetRequest;
use App\Models\Employees; 
use Yajra\DataTables\Facades\DataTables;
use Milon\Barcode\DNS2D;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Storage;
use App\Models\Employee_AssetRequestModification;
use App\Models\AssignAsset;
use App\Models\AssetMaintenance;
use Illuminate\Validation\Rule;
use App\Models\User;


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
            ->addColumn('depreciation_rate', function ($row) {
                return ($row->depreciation_rate ?? 0) . '';            })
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
                ->rawColumns(['status', 'action','depreciation_rate'])
                ->make(true);
        }
        return view('admin.assets.categories');
    }


    public function category_store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'depreciation_rate' => 'required|numeric|min:0',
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
            'depreciation_rate' => $request->depreciation_rate,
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


            if($request->depreciation_rate){
            $row->depreciation_rate = $request->depreciation_rate;
           $getassets = AssetType::where('category',$row->id)->update(['concession' => $request->depreciation_rate]);
        }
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
                'category' => 'required',
                'prefix' => 'required|unique:asset_type,prefix,' . $id,
            ]);
        $category = Asset_category::where('id',$request->category)->first();
            $row->update([
                'prefix' => $request->prefix,
                'status' => $request->status,
                'name' => $request->name,
                'category' => $request->category,
                'depreciation_rate' => $category->depreciation_rate ?? $row->depreciation_rate,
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
            'prefix' => 'required|unique:asset_type,prefix',
            'category' => 'required',
            'status' => 'required|in:Y,N',
        ]);
    
        if ($validator->fails()) {
            return response()->json([
                'errors' => $validator->errors()
            ], 422);
        }
    
        // Find Category for depreciation_rate
        $category = Asset_category::find($request->category);
    
        // Generate random barcode
        $barcode = mt_rand(1000000000, 9999999999); // 10 digit random number
    
        // Save asset type
        AssetType::create([
            'prefix' => $request->prefix,
            'name' => $request->name,
            'depreciation_rate' => $category->depreciation_rate ?? 0,
            'category' => $request->category,
            'status' => $request->status,
            'barcode' => $barcode, // Added barcode here
        ]);
    
        return response()->json([
            'status' => 'success',
            'message' => 'Asset type added successfully!'
        ]);
    }
    
 

    public function inventory(Request $request)
{
    if ($request->ajax()) {
        $statuses = ['Available', 'Assigned', 'Needs Repair', 'Missing', 'Disposed'];

        $data = Inventory::with('assetType')
                    ->whereIn('status', $statuses)
                    ->orderByRaw("FIELD(status, 'Available', 'Assigned', 'Needs Repair', 'Missing', 'Disposed')")
                    ->latest()
                    ->get();

        return DataTables::of($data)
            ->addColumn('asset_name', function ($row) {
                return $row->assetType ? $row->assetType->name : 'N/A';
            })

            ->addColumn('qr_code', function ($row) {
                $fileName = 'inventory_' . $row->id . '.svg';
                $storagePath = 'public/qrcodes/' . $fileName;
                $webPath = 'storage/qrcodes/' . $fileName;

                // Check if file already exists
                if (!Storage::exists($storagePath)) {
                    $qrSvg = QrCode::format('svg')->size(200)->generate($row->asset_id);
                    Storage::put($storagePath, $qrSvg);
                }

                $downloadUrl = route('download_qr_code', ['id' => $row->id]);

                return '
                    <div class="text-center">
                        <img src="' . asset($webPath) . '" alt="QR Code" width="100"><br><br>
                        <a href="' . $downloadUrl . '" class="btn btn-primary btn-sm mt-1">
                            <i class="fas fa-download"></i> QR Code
                        </a>
                    </div>
                ';
            })

            ->addColumn('purchase_date', function ($row) {
                return $row->purchase_date ? \Carbon\Carbon::parse($row->purchase_date)->format('d-m-Y') : '';
            })

            ->addColumn('voucher_date', function ($row) {
                return $row->voucher_date ? \Carbon\Carbon::parse($row->voucher_date)->format('d-m-Y') : '';
            })

            ->addColumn('status', function ($row) {
                $statusLabels = [
                    'Available'        => ['class' => 'badge-success', 'text' => 'Available'],
                    'Assigned'         => ['class' => 'badge-primary', 'text' => 'Assigned'],
                    'Needs Repair'     => ['class' => 'badge-warning', 'text' => 'Needs Repair'],
                    'Missing'          => ['class' => 'badge-secondary', 'text' => 'Missing'],
                    'Disposed'         => ['class' => 'badge-danger', 'text' => 'Disposed'],
                    'requested'        => ['class' => 'badge-warning', 'text' => 'Requested'],
                    'admin_confirmed'  => ['class' => 'badge-success', 'text' => 'Approved'],
                    'admin_rejected'   => ['class' => 'badge-danger', 'text' => 'Rejected'],
                ];

                $status = $row->status ?? 'Unknown';
                $class = $statusLabels[$status]['class'] ?? 'badge-dark';
                $text = $statusLabels[$status]['text'] ?? $status;

                return '<span class="badge ' . $class . ' d-inline-flex align-items-center badge-xs">
                            <i class="ti ti-point-filled me-1"></i>' . $text . '
                        </span>';
            })

            ->addColumn('action', function ($row) {
                return '
                    <div class="action-icon d-inline-flex">
                        <a href="/asset/edit-inventory/' . $row->id . '" class="me-2 edit-employee">
                            <i class="ti ti-edit"></i>
                        </a>
                        <a href="#" onclick="setDeleteId(' . $row->id . ')" class="delete-employee" 
                           data-id="' . $row->id . '" data-bs-toggle="modal" data-bs-target="#delete_modal">
                            <i class="ti ti-trash"></i>
                        </a>
                        <a href="/asset/view-inventory/' . $row->id . '" class="me-2 edit-employee">
                            <i class="ti ti-eye"></i>
                        </a>
                    </div>
                ';
            })

            ->rawColumns(['qr_code', 'status', 'action']) // Include 'qr_code' here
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
                // 'asset_id' => 'required|string|max:10', // Remove from validation
            ]);
    
            if ($validator->fails()) {
                return response()->json(['errors' => $validator->errors()], 422);
            }
    
            // Exclude 'asset_id' from the request data
            $data = $request->except('asset_id'); // Ensure asset_id is not updated
    
            $row->update($data);
    
            return response()->json(['status' => 'success', 'message' => 'Inventory updated successfully', 'asset_id' => $row->asset_id]);
        }
    
        return view('admin.assets.inventory.edit', compact('row'));
    }
    

    public function view_inventory(Request $request, $id)
    {
        $row = Inventory::with('assetType')->findOrFail($id);

        if ($request->isMethod('post')) {
            $row->update($request->all());

            return response()->json([
                'status' => 'success',
                'message' => 'Inventory updated successfully',
                'asset_id' => $row->asset_id,
            ]);
        }

        // ✅ QR Code generation logic
        $url = route('view_inventory', ['id' => $row->id]);
        $fileName = 'qrcodes/inventory_' . $row->id . '.svg'; // using SVG to avoid Imagick

        // ✅ Folder check and create
        if (!Storage::disk('public')->exists('qrcodes')) {
            Storage::disk('public')->makeDirectory('qrcodes');
        }

        // ✅ Save QR code if file doesn't exist
        if (!Storage::disk('public')->exists($fileName)) {
            $qrSvg = QrCode::size(200)->generate($url);
            Storage::disk('public')->put($fileName, $qrSvg);
        }

        // ✅ Get browser-accessible QR code URL
        $qrCodeUrl = asset('storage/' . $fileName);

        return view('admin.assets.inventory.view_inventory', compact('row', 'qrCodeUrl'));
    }

public function download_qr_code($id)
{
    $row = Inventory::with('assetType')->findOrFail($id);
    $fileName = 'qrcodes/inventory_' . $row->id . '.svg'; // Ensure the same file name

    // If the QR code doesn't exist, regenerate it
    if (!Storage::disk('public')->exists($fileName)) {
        $url = route('view_inventory', ['id' => $row->id]);
        $qrSvg = QrCode::size(200)->generate($url);
        Storage::disk('public')->put($fileName, $qrSvg);
    }

    // Return the QR code as a downloadable response
    return response()->download(storage_path('app/public/' . $fileName));
}

public function downloadQrCode($id)
{
    $filePath = storage_path('app/public/qrcodes/inventory_' . $id . '.svg');
    
    if (file_exists($filePath)) {
        return response()->download($filePath);
    }

    return redirect()->back()->with('error', 'QR Code not found.');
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

        //inventory_id

        $asset_id = $request->asset_id;

        $nnasset_id = explode('-',$asset_id)[1];

        $assets_id = AssetType::where('prefix', $nnasset_id)->increment('inv_no');
        
        // Generate random barcode
        $barcode = mt_rand(1000000000, 9999999999); // 10 digit random number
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
    $allResources = ['employees', 'attendence', 'department', 'assets','disposal','assets_budget'];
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


public function employee_requests(Request $request)
{
    $user = Auth::user() ?? Auth::guard('employee')->user();

    if ($request->ajax()) {

        $query = Employee_AssetRequest::with('employee')->latest();

        // Filters
        if ($request->designation) {
            $query->where('employee_id', $request->designation);
        }

        if ($request->status) {
            $query->where('status', $request->status);
        } else {
            if ($user && $user->role == "superadmin") {
                $query->where('status', 'hr_approved');
            } elseif ($user && $user->designation == 2) {
                $query->whereIn('status', ['hr_approved', 'Modified', 'Assigned']);
            }
        }

        return DataTables::of($query)
            ->addColumn('status', function ($row) {
                return match($row->status) {
                    'requested'        => '<span class="badge badge-primary">Employee Requested</span>',
                    'under_review'     => '<span class="badge badge-warning">Under Review</span>',
                    'hr_approved'      => '<span class="badge badge-info">HR Approved</span>',
                    'hr_rejected'      => '<span class="badge badge-danger">HR Rejected</span>',
                    'admin_confirmed'  => '<span class="badge badge-success">Approved</span>',
                    'admin_rejected'   => '<span class="badge badge-danger">Rejected</span>',
                    'Modified'         => '<span class="badge badge-success">Modified & Approved</span>',
                    'Assigned'         => '<span class="badge badge-success">Assigned</span>',  
                    'return_request'   => '<span class="badge badge-info">Return Request</span>',
                    'final_returned'   => '<span class="badge badge-danger">Final Returned</span>',
                    default            => '<span class="badge badge-secondary">Unknown</span>',
                };
            })
            ->addColumn('name', function ($row) {
                return $row->employee->first_name . ' ' .
                    ($row->employee->middle_name ? $row->employee->middle_name . ' ' : '') .
                    $row->employee->last_name;
            })
            ->addColumn('asset_types', function ($row) {
                return $row->assetTypes->pluck('name')->implode(', ');
            })
         ->addColumn('action', function ($row) use ($user) {
    // ✅ If designation == 6 → show modify, approve, decline
    if ($user && $user->designation == 6) {
        // Statuses where no action allowed
        if (in_array($row->status, ['hr_approved', 'hr_rejected', 'admin_confirmed', 'admin_rejected', 'Modified', 'Assigned', 'return_request', 'final_returned'])) {
            $noAction = '<span class="badge badge-primary">No Action</span>';

            // ✅ If status is Modified, add "View Modified" button next to "No Action"
            $viewModifiedBtn = '';
            if ($row->status == 'Modified') {
                $viewModifiedBtn = '
                    <button type="button" class="btn btn-info btn-sm text-white view-modified-btn" 
                        data-id="' . $row->id . '">
                        <i class="ti ti-eye"></i> Modified
                    </button>';
            }

            return '<div class="d-inline-flex flex-row gap-2">' . $noAction . $viewModifiedBtn . '</div>';
        }

        // Action buttons (Modify, Approve, Decline)
        $editBtn = '<a href="javascript:void(0);" class="btn btn-warning btn-sm text-white edit-btn" data-id="' . $row->id . '">
                        <i class="ti ti-edit" title="Modify"></i>
                    </a>';

        $declineBtn = '<a href="javascript:void(0);" class="btn btn-danger btn-sm text-white decline-btn" onclick="confirmAction(\'decline\', ' . $row->id . ')">
                           <i class="ti ti-x" title="Decline"></i>
                       </a>';

        $approveBtn = '<a href="javascript:void(0);" class="btn btn-success btn-sm text-white approve-btn" onclick="confirmAction(\'approved\', ' . $row->id . ')">
                           <i class="ti ti-check" title="Approve & Forward"></i>
                       </a>';

        return '<div class="d-inline-flex flex-row gap-2">'
            . $editBtn . $declineBtn . $approveBtn .
            '</div>';
    }

                // ✅ If designation == 2 → show "Assign Asset" or "Assigned"
                if ($user && $user->designation == 2) {
                    $isAssigned = \App\Models\AssignAsset::where('request_id', $row->id)
                        ->where('status', 'assigned')
                        
                        ->exists();
                
                                // ✅ Check if all assets acknowledged
                    $allReceived = \App\Models\AssignAsset::where('request_id', $row->id)
                        ->where('acknowledgement', 'received')
                        ->exists();
                
                    if ($isAssigned && $allReceived) {
                        return '
                            <button type="button" class="btn btn-info btn-sm text-white view-received-assets" 
                                data-id="' . $row->id . '">
                                <i class="ti ti-eye"></i> Received Assets
                            </button>';
                    }

                   if ($isAssigned) {
                        return '
                            <button type="button" class="btn btn-success btn-sm view-assigned-assets" 
                                data-id="' . $row->id . '">
                                <i class="ti ti-eye"></i> Assigned
                            </button>';
                    }


                    return '
                        <button type="button" class="btn btn-primary btn-sm open-designation2-modal" 
                            data-id="' . $row->id . '"
                            data-employee="' . $row->employee->id . '"
                            data-bs-toggle="modal" 
                            data-bs-target="#designation2Modal">
                            <i class="ti ti-package"></i> Assign Asset
                        </button>' .

            // Only show if status is 'Modified'
            ($row->status == 'Modified' ? '
            <button type="button" class="btn btn-info btn-sm text-white view-modified-btn" 
                data-id="' . $row->id . '">
                <i class="ti ti-eye"></i> Modified
            </button>' : '')

        . '</div>';
                }

    // ✅ RETURN EMPTY if no condition matched
    return '';
            })
            ->rawColumns(['status', 'action'])
            ->make(true);
    }
$showAction = in_array($user->designation, [2, 6]);
return view('admin.assets.employee_requests', compact('showAction'));

}

public function getAssignedAssets($request_id)
{
    $assignedAssets = \App\Models\AssignAsset::with(['assetType', 'employee'])
        ->where('request_id', $request_id)
        ->get();

    return response()->json($assignedAssets);
}


public function getReceivedAssets($id)
{
    $assets = \App\Models\AssignAsset::with('assetType')
        ->where('request_id', $id)
        ->where('acknowledgement', 'received')
        ->get()
        ->map(function ($item) {
            return [
                'id' => $item->id,
                'asset_id' => $item->asset_id,
                'asset_type_name' => $item->assetType->name ?? '', // 👈 required for frontend
                'remarks' => $item->remarks,
                'assign_date' => $item->assign_date,
            ];
        });

    return response()->json($assets);
}



public function get_modified_data($id)
{
    $modifications = Employee_AssetRequestModification::where('emp_request_id', $id)->get();

    $unique = [];

    $data = $modifications->map(function ($item) use (&$unique) {
        $assetTypeIds = is_array($item->asset_type_ids)
                        ? $item->asset_type_ids
                        : json_decode($item->asset_type_ids, true);

        $assetNames = AssetType::whereIn('id', $assetTypeIds)->pluck('name', 'id');

        // Create a unique key for deduplication
        $key = md5(json_encode([
            'types'   => $assetTypeIds,
            'qty'     => $item->quantity,
            'remark'  => $item->remark,
        ]));

        if (isset($unique[$key])) {
            return null; // skip duplicates
        }

        $unique[$key] = true;

        return [
            'id'             => $item->id,
            'emp_request_id' => $item->emp_request_id,
            'employee_id'    => $item->employee_id,
            'asset_types'    => collect($assetTypeIds)->map(function ($id) use ($assetNames) {
                                    return $assetNames[$id] ?? 'Unknown';
                                }),
            'quantity'       => $item->quantity,
            'remark'         => $item->remark,
        ];
    })->filter(); // remove nulls

    return response()->json($data->values());
}



public function getAssetIdsByType($id)
{
    $assets = \App\Models\Inventory::where('asset_name', $id)
                ->get(['asset_id', 'status']);
    return response()->json($assets);
}



public function assign_asset(Request $request, $id)
{
    if ($request->isMethod('post')) {
        $user = Auth::guard('employee')->user();

        $request->validate([
            'request_id'             => 'required|exists:employee_asset_requests,id',
            'employee_id'            => 'required|exists:employees,id',
            'remarks'                => 'nullable|string',
            'assets'                 => 'required|array|min:1',
            'assets.*.asset_type_id' => 'required|integer|exists:asset_type,id',
            'assets.*.asset_id'      => 'required|string|exists:inventory,asset_id',
        ]);

        foreach ($request->assets as $asset) {
            $inventory = \App\Models\Inventory::where('asset_id', $asset['asset_id'])->first();

            if (!$inventory) {
                return redirect()->back()->with('error', 'Asset with ID ' . $asset['asset_id'] . ' not found in inventory.');
            }

          

            \App\Models\AssignAsset::create([
                'employee_id'   => $request->employee_id,
                'request_id'    => $request->request_id,
                'asset_type_id' => $asset['asset_type_id'],
                'asset_id'      => $asset['asset_id'],
                'remarks'       => $request->remarks,
                'status'        => 'Assigned',
                'assign_date'   => now(),
                'assigned_by'   => $user->id, // ✅ Now this will NOT be null
            ]);


            // ✅ Update inventory status and is_assigned
            $inventory->update([
                'is_assigned' => 1,
                'status' => 'Assigned'
            ]);
        }

        // ✅ Update all assign_asset rows with same request_id
        \App\Models\AssignAsset::where('request_id', $request->request_id)->update([
            'status' => 'Assigned'
            
        ]);

        // ✅ Update employee_asset_requests status
        \App\Models\Employee_AssetRequest::where('id', $request->request_id)->update([
            'status' => 'Assigned',
            'remark' => $request->remarks,
        ]);

        return redirect()->back()->with('success', 'Asset(s) assigned successfully.');
    }

    abort(404); // or return redirect()->route('employee-requests');
}





public function edit_employee_asset_request(Request $request, $id)
{
    $user = Auth::guard('employee')->user();

    $data = Employee_AssetRequest::with('employee')->findOrFail($id);

    if ($request->isMethod('post')) {
        $request->validate([
            'assets' => 'required|array|min:1',
            'assets.*.asset_type_ids' => 'required|exists:asset_type,id',
            'assets.*.quantity' => 'required|integer|min:1',
            'remark' => 'nullable|string|max:1000',
        ]);

        // ✅ Delete previous modifications
        Employee_AssetRequestModification::where('emp_request_id', $data->id)->delete();

        // ✅ Insert new modifications
        foreach ($request->assets as $asset) {
            Employee_AssetRequestModification::create([
                'emp_request_id'  => $data->id,
                'employee_id'     => $data->employee_id,
                'asset_type_ids'  => [$asset['asset_type_ids']],
                'quantity'        => $asset['quantity'],
                'remark'          => $request->remark,
                'status'          => 'Modified',
                'modified_by'     => $user->id,
            ]);
        }

        // ✅ Update main request status and modified_by
        $data->status = 'Modified';
        $data->modified_by = $user->id;
        $data->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Asset modification saved successfully.'
        ]);
    }

    // ✅ GET Request handling
    $selectedIds = is_array($data->asset_type_ids) ? $data->asset_type_ids : json_decode($data->asset_type_ids, true) ?? [];
    $selectedType = $selectedIds[0] ?? null;

    $requestedAssets = [];
    foreach ($selectedIds as $id) {
        $requestedAssets[] = [
            'asset_type_ids' => $id,
            'quantity'       => $data->quantity,
        ];
    }

    $allTypes = \App\Models\AssetType::all();

    return view('admin.assets.edit_request_modal', compact('data', 'allTypes', 'selectedType', 'requestedAssets'));
}


public function return_assets_request(Request $request)
{
    $user = Auth::guard('employee')->user();

    if ($request->ajax()) {
      $data = AssignAsset::with('asset_type', 'employee')
    ->whereIn('status', ['return_request', 'final_returned'])
    ->latest();

        // ✅ If not designation 2, show only that user's records
        if ($user->designation != 2) {
            $data->where('employee_id', $user->id);
        }

        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('employee_name', function ($row) {
                return trim(
                    optional($row->employee)->first_name . ' ' .
                    optional($row->employee)->middle_name . ' ' .
                    optional($row->employee)->last_name
                );
            })
            ->addColumn('asset_type', function ($row) {
                return $row->asset_type->name ?? '-';
            })
            ->addColumn('asset_id', function ($row) {
                return $row->asset_id ?? '-';
            })
         ->addColumn('status', function ($row) {
    $displayStatus = match ($row->status) {
        'return_request' => '<span class="badge bg-warning text-light">Return Requested</span>',
        'assigned'       => '<span class="badge bg-primary">Assigned</span>',
        'returned'       => '<span class="badge bg-danger text-light">Returned</span>',
        'final_returned' => '<span class="badge bg-success">Final Returned</span>',
        default          => '<span class="badge bg-secondary">' . ucfirst($row->status ?? '-') . '</span>',
    };

    return $displayStatus;
})

            ->addColumn('return_reason', function ($row) {
                return '<span class="reason-cell">' . e($row->return_reason ?? '-') . '</span>';
            })
            ->addColumn('returned_at', function ($row) {
                return '<span class="returned-cell">' . e($row->returned_at ?? '-') . '</span>';
            })
            ->addColumn('action', function ($row) {
            if (in_array($row->status, ['returned', 'final_returned'])) {
                return '<span class="action-cell"><span class="badge bg-secondary">No Action</span></span>';
            }
                return '<span class="action-cell">
                    <button class="btn btn-sm btn-danger return-asset"
                        data-id="' . $row->id . '"
                        data-asset-type="' . ($row->asset_type->name ?? '') . '"
                        data-asset-id="' . $row->asset_id . '">
                        Final Return Request
                    </button>
                </span>';
            })
            ->rawColumns(['status', 'return_reason', 'returned_at', 'action'])
            ->make(true);
    }

    return view('admin.assets.return.return_assets_request', compact('user'));
}



public function submit_return_request(Request $request)
{
    try {
        $user = Auth::guard('employee')->user();

        $request->validate([
            'assign_id'   => 'required|exists:assign_asset,id',
            'condition'   => 'required|string',
            'comments'    => 'nullable|string',
        ]);

        $assign = AssignAsset::findOrFail($request->assign_id);

        // Step 1: Update assign_asset table
        $assign->status             = 'final_returned';
        $assign->condition          = $request->condition;
        $assign->comments           = $request->comments;
        $assign->final_returned_by  = $user->id;
        $assign->final_returned_at  = now();
        $assign->save();

        // Step 2: Update employee_asset_requests table
        \DB::table('employee_asset_requests')
            ->where('id', $assign->request_id)
            ->update(['status' => 'final_returned']);

        // Step 3: Update inventory table
        \DB::table('inventory')
            ->where('asset_id', $assign->asset_id)
            ->update(['status' => 'Available']);

        return response()->json([
            'status'  => 'success',
            'message' => 'Asset returned successfully!',
            'data'    => [
                'id'              => $assign->id,
                'status'          => $assign->status,
                'return_reason'   => $assign->return_reason,
                'returned_at'     => $assign->returned_at,
                'action_html'     => '<span class="badge bg-secondary">No Action</span>',
            ]
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'Server error: ' . $e->getMessage(),
        ], 500);
    }
}



public function employee_requests_accept_decline(Request $request, $status, $requestid)
{
    // Current logged-in user (either admin or employee)
    $user = Auth::user() ?? Auth::guard('employee')->user();

    // Fetch the request row
    $row = Employee_AssetRequest::findOrFail($requestid);

    if (!$user) {
        abort(403, "Unauthorized action.");
    }

    // Superadmin Approval/Decline
    if ($user->role == "superadmin") {
        if ($status == "approved") {
            $row->status = "admin_confirmed";
            $message = "Request successfully confirmed. The assets can be disposed now.";
        } elseif ($status == "decline") {
            $row->status = "admin_rejected";
            $message = "Request has been rejected by the Admin. The employee has been notified.";
        } else {
            abort(404, "Invalid action.");
        }
    }

    // HR Approval/Decline
    elseif ($user->role == "hr" || $user->designation == 6) {
        if ($status == "approved") {
            $row->status = "hr_approved";
            $message = "Request approved by HR and forwarded to Admin for final confirmation.";
        } elseif ($status == "decline") {
            $row->status = "hr_rejected";
            $message = "Request has been declined by HR. The employee has been notified.";
        } else {
            abort(404, "Invalid action.");
        }
    }

    // Unauthorized Role
    else {
        abort(403, "Unauthorized action.");
    }

    // ✅ Save modified_by in employee_asset_requests
    $row->modified_by = $user->id;
    $row->save();

    // ✅ Insert log in employee_asset_request_modifications
    // \DB::table('employee_asset_request_modifications')->insert([
       
    //     'status' => $row->status,
    //     'modified_by' => $user->id,
       
    //     'updated_at' => now(),
    // ]);

    return redirect()->back()->with('success', $message);
}




public function model_type_depreciation(Request $request)
{
    $model = AssetType::find($request->model_id);

    if ($model) {
        return response()->json([
            'status' => true,
            'message' => 'Model data retrieved successfully!',
            'concession' => $model->depreciation_rate
        ]);
    } else {
        return response()->json([
            'status' => false,
            'message' => 'Model not found!',
            'concession' => null
        ], 404);
    }
}


public function model_type_prefix(Request $request)
{
    // Get model ID from request
    $modelId = $request->model_id;

    // Find the AssetType record
    $model = AssetType::find($modelId);

    if ($model) {
        return response()->json([
            'status' => true,
            'message' => 'Model data retrieved successfully!',
            'prefix' => $model->prefix,
            'inv_no' => $model->inv_no,
            
        ]);
    } else {
        return response()->json([
            'status' => false,
            'message' => 'Model not found!',
            'prefix' => null
        ], 404);
    }
}


public function dispossal_assets_requests(Request $request)
{
    if ($request->ajax()) {
        // Define the statuses
        $statuses = ['admin_confirmed', 'admin_rejected', 'requested', 'Disposed'];

        // Get the data with the related assetType
        $data = Inventory::with('assetType')
            ->whereIn('status', $statuses)
            ->latest()
            ->get();

        return DataTables::of($data)
            ->addColumn('asset_name', function ($row) {
                return $row->assetType ? $row->assetType->name : 'N/A';
            })
            ->addColumn('asset_id', fn($row) => $row->asset_id)
           ->addColumn('updated_at', function ($row) {
                    return $row->updated_at 
                        ? \Carbon\Carbon::parse($row->updated_at)->format('d M Y H:i:s') 
                        : 'N/A';
                })
            ->addColumn('condition_before_disposal', fn($row) => $row->condition_before_disposal)
            // Supporting Documents column (this is ready for future use)
            ->addColumn('supporting_documents', fn($row) => str_replace('public', '', $row->supporting_documents))
            ->addColumn('status', function ($row) {
                return match ($row->status) {
                    'requested'       => '<span class="badge badge-primary">Admin Requested</span>',
                    'under_review'    => '<span class="badge badge-warning">Under Review</span>',
                    'hr_approved'     => '<span class="badge badge-info">FN Approved</span>',
                    'hr_rejected'     => '<span class="badge badge-danger">FN Rejected</span>',
                    'admin_confirmed' => '<span class="badge badge-success">Approved</span>',
                    'admin_rejected'  => '<span class="badge badge-danger">Rejected</span>',
                    'Disposed'        => '<span class="badge badge-success">Final Disposed</span>',
                    default           => '<span class="badge badge-secondary">Unknown</span>',
                };
            })
            ->addColumn('reason_for_disposal', fn($row) => $row->reason_for_disposal)
            ->addColumn('remarks', fn($row) => $row->remarks)
            ->addColumn('action', function ($row) {
                $user = Auth::user();
                // If already disposed, no action
                if ($row->status === 'Disposed') {
                    return '<span class="badge badge-primary">No Action</span>';
                }

                // Default buttons if no action yet
                $buttons = '<span class="badge badge-primary">No Action</span>';

                if ($user) {
                    // Superadmin role has specific action buttons
                    if ($user->role === 'superadmin') {
                        if (!in_array($row->status, ['admin_confirmed', 'admin_rejected', 'pending', 'hr_rejected'])) {
                            $buttons = '
                                <div class="action-buttons d-inline-flex gap-2">
                                    <a href="javascript:void(0);" class="btn btn-danger btn-sm text-white decline-btn" onclick="confirmAction(\'decline\', ' . $row->id . ')">
                                        <i class="ti ti-x"></i> Decline Request
                                    </a><br>
                                    <a href="javascript:void(0);" class="btn btn-success btn-sm text-white approve-btn" onclick="confirmAction(\'approved\', ' . $row->id . ')">
                                        <i class="ti ti-check"></i> Approve & Forward
                                    </a>
                                </div>';
                        }
                    }
                    // For non-superadmin users, only allow actions for "requested" status
                    elseif ($user->role !== 'superadmin' && $row->status === 'requested') {
                        $buttons = '
                            <div class="action-buttons d-inline-flex gap-2">
                                <a href="javascript:void(0);" class="btn btn-danger btn-sm text-white decline-btn" onclick="confirmAction(\'decline\', ' . $row->id . ')">
                                    <i class="ti ti-x"></i> Decline Request
                                </a><br>
                                <a href="javascript:void(0);" class="btn btn-success btn-sm text-white approve-btn" onclick="confirmAction(\'approved\', ' . $row->id . ')">
                                    <i class="ti ti-check"></i> Approve & Forward
                                </a>
                            </div>';
                    }
                }

                return $buttons;
            })
            ->rawColumns(['status', 'action', 'supporting_documents'])
            ->make(true);
    }

    return view('admin.disposal.dispossal_assets_requests');
}



public function dispossal_assets_requests_action(Request $request, $status, $requestid)
{
    $row = Disposal::findOrFail($requestid);

    if (Auth::check()) {
        if (Auth::user()->role == "superadmin") {
            if ($status == "approved") {
                $row->status = "admin_confirmed";
                $message = "Request successfully confirmed. The assets can be disposed now.";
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


public function getRequestSummary($id)
{
    // Fetch original request
    $originalRequest = Employee_AssetRequest::find($id);
    if (!$originalRequest) {
        return response()->json(['error' => 'Request not found'], 404);
    }

    // Original asset types
    $original = [];
    if (is_array($originalRequest->asset_type_ids)) {
        $assetTypeIds = $originalRequest->asset_type_ids;
    } else {
        $assetTypeIds = json_decode($originalRequest->asset_type_ids, true);
    }

    foreach ($assetTypeIds as $index => $typeId) {
        $name = AssetType::find($typeId)?->name ?? 'Unknown';
        $quantity = $originalRequest->quantity ?? 1;
        $original[] = ['name' => $name, 'quantity' => $quantity];
    }

    // Modified asset types
    $modifications = Employee_AssetRequestModification::where('emp_request_id', $id)->get();

    $modified = [];
    foreach ($modifications as $mod) {
        $modTypeIds = is_array($mod->asset_type_ids) ? $mod->asset_type_ids : json_decode($mod->asset_type_ids, true);
        foreach ($modTypeIds as $index => $typeId) {
            $name = AssetType::find($typeId)?->name ?? 'Unknown';
            $quantity = $mod->quantity[$index] ?? 1;
            $modified[] = ['name' => $name, 'quantity' => $quantity];
        }
    }

    return response()->json([
        'original' => $original,
        'modified' => $modified
    ]);
}


public function getEmployeeName($id)
{
    $employee = \App\Models\Employees::find($id);

    if ($employee) {
        $fullName = $employee->first_name . ' ' .
                    ($employee->middle_name ? $employee->middle_name . ' ' : '') .
                    $employee->last_name;

        return response()->json(['name' => $fullName]);
    }

    return response()->json(['name' => 'Not Found'], 404);
}



public function maintenance_assets_request(Request $request)
{
    if ($request->ajax()) {
        $data = AssetMaintenance::with('requester');

       return DataTables::of($data)
    ->addIndexColumn()
    ->addColumn('requested_by', function ($row) {
        if ($row->requester) {
            $emp = $row->requester;
            return trim(($emp->first_name ?? '') . ' ' . ($emp->middle_name ?? '') . ' ' . ($emp->last_name ?? ''));
        } else {
            return 'Unknown';
        }
    })
    ->addColumn('DT_RowId', function ($row) {
    return 'row-maintenance-' . $row->id;
})
    ->setRowId(function ($row) {
        return 'row-maintenance-' . $row->id;
    }) // ✅ Important
    ->addColumn('action', function ($row) {
    if ($row->status === 'Non-Repairable') {
        return 'no action';
    }

    return '
        <div class="d-flex gap-1">
            <button class="btn btn-primary btn-sm approve-btn" data-id="' . $row->id . '">View Request</button>
            <button class="btn btn-danger btn-sm nonrepairable-btn" data-id="' . $row->id . '">Non-Repairable</button>
        </div>
    ';
})

    ->make(true);
    }

    abort(404);
}



public function show($id)
{
    $request = AssetMaintenance::with('requester')->findOrFail($id);

    $employee = $request->requester;

    $fullName = trim(
        ($employee->first_name ?? '') . ' ' .
        ($employee->middle_name ?? '') . ' ' .
        ($employee->last_name ?? '')
    );

    return response()->json([
        'request_id' => $request->request_id,
        'asset_type' => $request->asset_type,
        'asset_id' => $request->asset_id,
        'requested_by' => $fullName ?: 'Unknown',
        'request_date' => $request->request_date,
        'issue_description' => $request->issue_description,
        'status' => $request->status,
        'project_names' => $request->project_names,
        'budget_items' => $request->budget_items,
        'assigned_technician' => $request->assigned_technician,
        'repair_cost' => $request->repair_cost,
        'repair_description' => $request->repair_description,
    ]);
}






public function markNonRepairable($id) 
{
    $asset = AssetMaintenance::find($id);
    if (!$asset) {
        return response()->json(['success' => false, 'message' => 'Asset not found.']);
    }

    $asset->status = 'Non-Repairable';
    $asset->save();

    return response()->json(['success' => true, 'message' => 'Status updated.']);
}



public function assetsrepairemaintenancedetails(Request $request, $id)
{
    $status = $request->input('status', 'Requested');

    $request->validate([
        'status' => ['nullable', Rule::in(['Requested','Pending', 'Approved', 'Completed', 'Non-Repairable'])],
        'project_names' => 'nullable|string',
        'budget_items' => 'nullable|string',
        'assigned_technician' => 'nullable|string',
        'repair_cost' => 'nullable|numeric',
        'repair_description' => 'nullable|string',
    ]);

    $maintenance = \App\Models\AssetMaintenance::where('request_id', $id)->first();

    if (!$maintenance) {
        return response()->json(['message' => 'Request not found.'], 404);
    }

    // ✅ Get logged-in user ID
    $user = Auth::user() ?? Auth::guard('employee')->user();

    // ✅ Base update data
    $updateData = [
        'status' => $status,
        'project_names' => $request->project_names,
        'budget_items' => $request->budget_items,
        'assigned_technician' => $request->assigned_technician,
        'repair_cost' => $request->repair_cost,
        'repair_description' => $request->repair_description,
    ];

    // ✅ If status is "Requested", add budget_requested_by
    if ($status === 'Requested' && $user) {
        $updateData['budget_requested_by'] = $user->id;
    }

    $maintenance->update($updateData);

    $actionText = ($status === 'Requested') ? 'No Action' : null;

    return response()->json([
        'message' => 'Maintenance Request Forwarded successfully.',
        'status' => $status,
        'action' => $actionText,
        'id' => $maintenance->id
    ]);
}


public function assetsBudgetRequest()
    {
     return view('admin.assets_budget.assets_budget_request');
    }



public function getAssetsBudgetRequestData(Request $request)
{
    if ($request->ajax()) {
        $data = AssetMaintenance::with('budgetRequester') // ✅ Eager load relation
            ->select(
                'id',
                'request_id',
                'asset_type',
                'asset_id',
                'budget_requested_by',
                'status',
                'project_names',
                'budget_items',
                'assigned_technician',
                'repair_cost',
                'repair_description',
                'created_at',
                'updated_at'
            )
             ->whereIn('status', ['Requested', 'Approved','Rejected','Completed'])  // ✅ Filter
            ->get();

        return DataTables::of($data)
            ->addIndexColumn()

            // ✅ Show requester name instead of ID
            ->addColumn('budget_requested_by', function ($row) {
                if ($row->budgetRequester) {
                    return $row->budgetRequester->first_name . ' ' . 
                           ($row->budgetRequester->middle_name ?? '') . ' ' . 
                           $row->budgetRequester->last_name;
                }
                return 'N/A';
            })

            ->rawColumns(['budget_requested_by']) // If needed
            ->make(true);
    }
}

public function updateBudgetRequestStatus(Request $request, $id)
    {
        $request->validate([
            'status' => ['required', Rule::in(['Approved', 'Rejected'])], // 'Rejected' को जोड़ा
        ]);
  $maintenance = AssetMaintenance::find($id);

        if (!$maintenance) {
            return response()->json(['message' => 'Request not found.'], 404);
        }

        $maintenance->status = $request->status;
        $maintenance->save();

        return response()->json([
            'success' => true,
            'message' => 'Request status updated successfully.',
            'id' => $maintenance->id, 
            'new_status' => $maintenance->status, 
            // 'action_html' => '<span class="badge bg-secondary">No Action</span>' // अब फ्रंटएंड से हैंडल किया जाएगा
        ]);
    }
   
public function markAsCompleted($id)
{
    $maintenance = \App\Models\AssetMaintenance::find($id);

    if (!$maintenance) {
        return response()->json(['success' => false, 'message' => 'Maintenance request not found.'], 404);
    }

    $maintenance->update(['status' => 'Completed']);

    return response()->json(['success' => true, 'message' => 'Maintenance request marked as completed.']);
}
}
