<?php

namespace App\Http\Controllers;
use App\Models\Attendance;
use App\Models\Employee_AssetRequest;
use App\Models\Admin_AssetDisposal;
use App\Models\Employees;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Hash;
use App\Models\FinalDisposal;
use App\Models\Inventory;
use App\Models\Disposal;
use Illuminate\Support\Facades\Validator;
use Milon\Barcode\DNS2D;
use App\Models\AssetType;
use Illuminate\Support\Facades\DB;
use App\Models\AssignAsset;
use Illuminate\Support\Str;
use App\Models\AssetMaintenance; // ✅ import model





class Usedashboard extends Controller
{

    public function profile(Request $request){
        $userId = Auth::guard('employee')->user()->id;
        $row = Employees::findorfail($userId);
        return view('employee.profile',compact('row'));
        
    }

    public function dashboard(){
        return view('employee.dashboard');
    }

    public function punch_in_out(Request $request){
        return view('employee.attendence.punch_in_out');
    }

  

public function attendance_punch(Request $request)
{
    $user = Auth::guard('employee')->user();
    $now = now();
    $today = Carbon::today();
    $tomorrow = Carbon::tomorrow();

    $attendance = Attendance::where('user_id', $user->id)
        ->whereDate('check_in', $today)
        ->latest()
        ->first();

    // 🟥 Punch-Out Mode (Check-Out Required)
    if ($attendance && $attendance->check_in->isToday() && is_null($attendance->check_out)) {
        $validator = Validator::make($request->all(), [
            'from_check_out' => 'required|in:Office,Field,Both,Work from Home',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Please select a valid From (Check-Out) option.',
            ], 422);
        }

        $checkOut = $now;
        $checkIn = $attendance->check_in;
        $fromCheckOut = $request->from_check_out;

        $diff = $checkIn->diff($checkOut);
        $totalHours = $diff->h + ($diff->i / 60);

        if ($totalHours >= 6) {
                    $attendanceStatus = 'full_day';
                } else {
                    $attendanceStatus = 'half_day';
                }

        $attendance->update([
            'check_out' => $checkOut,
            'remark' => $request->remark,
            'from_check_out' => $fromCheckOut,
            'status' => $attendanceStatus,
        ]);

        return response()->json([
            'status' => 'out',
            'message' => 'Successfully punched out',
            'check_in' => $checkIn->format('d-m-Y H:i:s A'),
            'check_out' => $checkOut->format('d-m-Y H:i:s A'),
        ]);
    }

    // ✅ Already Punched In and Out
    if ($attendance && $attendance->check_in->isToday() && $attendance->check_out) {
        return response()->json([
            'status' => 'blocked',
            'message' => 'You have already punched in and out today.',
        ], 403);
    }

    // 🟩 New Punch-In Mode
    if (!$attendance || $now->greaterThanOrEqualTo($tomorrow)) {
        $validator = Validator::make($request->all(), [
            'from_check_in' => 'required|in:Office,Field,Both,Work from Home',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Please select a valid From (Check-In) option.',
            ], 422);
        }

        $newAttendance = Attendance::create([
            'user_id' => $user->id,
            'check_in' => $now,
            'from_check_in' => $request->from_check_in,
            'status' => 'present',
            'remark' => $request->remark,
        ]);

        return response()->json([
            'status' => 'in',
            'message' => 'Successfully punched in',
            'check_in' => $newAttendance->check_in->format('d-m-Y H:i:s A'),
        ]);
    }

    return response()->json([
        'status' => 'invalid',
        'message' => 'Punch-in not allowed again today.',
    ], 403);
}



    public function getAttendanceStatus()
    {
        $user = Auth::guard('employee')->user();

        // 🔹 Today's Attendance
        $todayAttendances = Attendance::where('user_id', $user->id)
            ->whereDate('check_in', Carbon::today())
            ->orderBy('check_in', 'asc')
            ->get();

        // 🔹 Attendance History (Last 30 logs)
        $attendanceHistory = Attendance::where('user_id', $user->id)
            ->orderBy('check_in', 'desc')
            ->limit(30)
            ->get();

        // 🔹 Formatter
        $formatAttendance = function ($attendances) {
            return $attendances->map(function ($attendance) {

                $checkIn = $attendance->check_in;
                $checkOut = $attendance->check_out;

                if ($checkOut) {
                    $diff = $checkIn->diff($checkOut);
                } else {
                    $diff = $checkIn->diff(Carbon::now());
                }

                $elapsed = sprintf(
                    '%02d Hours %02d Minutes %02d Seconds',
                    $diff->h,
                    $diff->i,
                    $diff->s
                );

                return [
                    'check_in' => $checkIn->format('d-m-Y h:i:s A'),
                    'check_out' => $checkOut
                        ? $checkOut->format('d-m-Y h:i:s A')
                        : '-',
                    'elapsed_time' => $elapsed,
                    'remark' => $attendance->remark ?? '-',
                    'status' => ucfirst(str_replace('_', ' ', $attendance->status)),
                ];
            });
        };

        // 🔹 Punch Status
        $currentStatus = Attendance::where('user_id', $user->id)
            ->whereDate('check_in', Carbon::today())
            ->whereNull('check_out')
            ->exists() ? 'in' : 'out';

        return response()->json([
            'status' => $currentStatus,
            'records' => [
                'today' => $formatAttendance($todayAttendances),
                'history' => $formatAttendance($attendanceHistory),
            ],
        ]);
    }
    


        
    
// public function getAttendanceStatus()
// {
//     $user = Auth::guard('employee')->user();

//     $attendance = Attendance::where('user_id', $user->id)
//         ->whereDate('check_in', Carbon::today())
//         ->whereNull('check_out')
//         ->first();

//     $checkInTime = $attendance ? $attendance->check_in : null;

//     $totalTime = null;

//     // If check-in exists, calculate the time elapsed
//     if ($checkInTime) {
//         $now = Carbon::now();
//         $diff = $checkInTime->diff($now);

//         $totalTime = sprintf("%02d Hours %02d Minutes %02d Seconds", $diff->h, $diff->i, $diff->s);
//     }

//     return response()->json([
//         'status' => $attendance ? 'in' : 'out',
//         'check_in' => $checkInTime ? $checkInTime->format('d-m-Y H:i:s A') : null, // Example: 12-03-2025 23:05:30 PM
//         'elapsed_time' => $totalTime, // Example: "02 Hours 15 Minutes 30 Seconds"
//     ]);
// }


public function assets_requests(Request $request){

    if ($request->ajax()) {
        $query = Employee_AssetRequest::where('employee_id',Auth::guard('employee')->user()->id)->with('employee')->latest();
        $data = $query->get();
    
        return DataTables::of($data)
            ->addColumn('status', function ($row) {
                return match($row->status) {
                    'requested'       => '<span class="badge badge-primary">Requested</span>',
                    'under_review'    => '<span class="badge badge-warning">Under Review</span>',
                    'hr_approved'     => '<span class="badge badge-info">Approved</span>',
                    'hr_rejected'     => '<span class="badge badge-danger">HR Rejected</span>',
                    'admin_confirmed' => '<span class="badge badge-success">Approved</span>',
                    'admin_rejected'  => '<span class="badge badge-danger">Rejected</span>',
                    'Modified'         => '<span class="badge badge-success">Modified & Approved</span>',
                    'Assigned'         => '<span class="badge badge-success">Assigned</span>',
                    'return_request'   => '<span class="badge badge-info">Return Request</span>',
                    'final_returned'  =>  '<span class="badge badge-danger">Final Returned</span>',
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
            ->addColumn('created_at', function ($row) {
                return $row->created_at 
                    ? \Carbon\Carbon::parse($row->created_at)->format('d M Y h:i A')  // Example: 08 May 2025
                    : 'N/A';
            })
            ->addColumn('updated_at', function ($row) {
                return $row->updated_at 
                    ? \Carbon\Carbon::parse($row->updated_at)->format('d M Y h:i A')  // Example: 08 May 2025
                    : 'N/A';
            })
           ->addColumn('action', function ($row) {
    $action = '';

    // Modified button
    if ($row->status == 'Modified') {
        $action .= '
            <button type="button" class="btn btn-info btn-sm text-white view-modified-btn" 
                data-id="' . $row->id . '">
                <i class="ti ti-eye"></i> Modified
            </button>';
    }

    // Acknowledgement button check from assign_asset table
   $isAssigned = \App\Models\AssignAsset::where('request_id', $row->id)
    ->where('status', 'assigned')
    ->exists();

$isAcknowledged = \App\Models\AssignAsset::where('request_id', $row->id)
    ->where('status', 'assigned')
    ->where('acknowledgement', 'received')
    ->exists();

if ($isAssigned) {
    if ($isAcknowledged) {
        $action .= '
    <button type="button" class="btn btn-outline-success btn-sm view-received-assets-btn"
        data-id="' . $row->id . '">
        <i class="ti ti-eye"></i> Assets Received
    </button>';

    } else {
        $action .= '
        <button type="button" class="btn btn-success btn-sm acknowledge-btn"
            data-id="' . $row->id . '">
            <i class="ti ti-check-double"></i> Acknowledge
        </button>';
    }
}

   return trim($action) === '' ? '<span class="badge bg-secondary">No Action</span>' : $action;
})
            ->rawColumns(['status', 'action'])
            ->make(true);
    }
    
    
    
    return view('employee.assets.requests');
    
}


public function getReceivedAssets($id)
{
    $assets = \App\Models\AssignAsset::with('assetType')
        ->where('request_id', $id)
        ->where('status', 'assigned')
        ->where('acknowledgement', 'received')
        ->get()
        ->map(function ($item) {
            return [
                'id' => $item->id,
                'asset_type_name' => $item->assetType->name ?? 'Unknown',
                'asset_id' => $item->asset_id,
                'remarks' => $item->remarks,
                'assign_date' => $item->assign_date,
            ];
        });

    return response()->json($assets);
}


public function get_modified_data($id)
{
    $modifications = Employee_AssetRequestModification::where('emp_request_id', $id)->get();

    $data = $modifications->map(function ($item) {
        // If already array (e.g., ["47"]), use directly
        $assetTypeIds = is_array($item->asset_type_ids)
                        ? $item->asset_type_ids
                        : json_decode($item->asset_type_ids, true); // safe fallback

        $assetNames = AssetType::whereIn('id', $assetTypeIds)->pluck('name', 'id');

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
    });

    return response()->json($data);
}




public function getAssignedAssets($id)
{
    $assets = \App\Models\AssignAsset::with('assetType', 'employee')
        ->where('request_id', $id)
        ->where('status', 'assigned')
        ->whereNull('acknowledgement')
        ->get()
        ->map(function ($item) {
            return [
                'id' => $item->id,
                'asset_id' => $item->asset_id,

                // ✅ Nested format (for detailed modals)
                'asset_type' => [
                    'name' => $item->assetType->name ?? null
                ],
                'employee' => [
                    'first_name' => $item->employee->first_name ?? null,
                    'middle_name' => $item->employee->middle_name ?? null,
                    'last_name' => $item->employee->last_name ?? null,
                ],

                // ✅ Flat format (for quick modals like acknowledge)
                'asset_type_name' => $item->assetType->name ?? '',

                'remarks' => $item->remarks,
                'assign_date' => $item->assign_date,
            ];
        });

    return response()->json($assets);
}


public function submitAcknowledgement(Request $request)
{
    $assetIds = $request->input('acknowledged_assets');

    // Get current logged-in employee user
    $user = Auth::guard('employee')->user();

    if ($assetIds && is_array($assetIds)) {
        \App\Models\AssignAsset::whereIn('id', $assetIds)->update([
            'acknowledgement' => 'received',
            'acknowledgement_submitted_by' => $user?->id, // ✅ saves employee id
            
        ]);  

        return response()->json(['status' => 'success']);
    }

    return response()->json(['status' => 'error', 'message' => 'No assets selected']);
}

public function assets_return(Request $request)
{
    $user = Auth::guard('employee')->user();

    if ($request->ajax()) {
        $data = AssignAsset::with('asset_type')
            ->where('employee_id', $user->id)
            ->latest();

        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('employee_name', function () use ($user) {
                return trim($user->first_name . ' ' . ($user->middle_name ?? '') . ' ' . $user->last_name);
            })
            ->addColumn('asset_type', function ($row) {
                return $row->asset_type->name ?? '-';
            })
           ->addColumn('status', function ($row) {
                $displayStatus = match ($row->status) {
                    'return_request' => 'Return Requested',
                    'assigned' => 'Assigned',
                    'returned' => 'Returned',
                    'final_returned' => 'Final Returned',
                    default => ucfirst($row->status ?? '-'),
                    };
                
                    return '<span class="status-cell">' . e($displayStatus) . '</span>';
                })

                ->addColumn('return_reason', function ($row) {
                    return '<span class="reason-cell">' . e($row->return_reason ?? '-') . '</span>';
                })
                ->addColumn('returned_at', function ($row) {
                    return '<span class="returned-cell">' . e($row->returned_at ?? '-') . '</span>';
            // return '<span class="returned-cell">' . ($row->returned_at ? $row->returned_at->format('Y-m-d H:i:s') : '-') . '</span>';
        })

         ->addColumn('action', function ($row) {
    $returnBtn = '<button class="btn btn-sm btn-danger return-asset"
                    data-id="' . $row->id . '"
                    data-asset-type="' . ($row->asset_type->name ?? '') . '"
                    data-asset-id="' . $row->asset_id . '">
                    Return
                </button>';

    // If status is returned/final_returned/requested, no action
    if (in_array($row->status, ['returned', 'final_returned', 'return_request'])) {
        return '<span class="badge bg-secondary">No Action</span>';
    }

   if ($row->maintenance) {
    $status = strtolower($row->maintenance->status);
    $badge = '';

    switch ($status) {
        case 'pending':
            $badge = '<span class="badge bg-info text-light">Maintenance Pending</span>';
            break;
        case 'approved':
            $badge = '<span class="badge bg-primary">Maintenance Approved</span>';
            break;
        case 'completed':
            $badge = '<span class="badge bg-success">Maintenance Completed</span>';
            break;
        case 'non-repairable':
            $badge = '<span class="badge bg-danger">Non-Repairable</span>';
            break;
        default:
            $badge = '<span class="badge bg-secondary">Unknown</span>';
    }

    return '<span class="action-cell">' . $returnBtn . ' ' . $badge . '</span>';
}


    // Default case: show both buttons
    return '<span class="action-cell">
        ' . $returnBtn . '
        <button class="btn btn-sm btn-warning asset-maintenance"
            data-id="' . $row->id . '"
            data-asset-type="' . ($row->asset_type->name ?? '') . '"
            data-asset-id="' . $row->asset_id . '">
            Asset Maintenance
        </button>
    </span>';
})


            ->rawColumns(['status', 'return_reason', 'returned_at', 'action'])
            ->make(true);
    }

    return view('employee.assets.return', compact('user'));
}



public function submit_asset_maintenance(Request $request)
{
    try {
        $maintenance = new AssetMaintenance();

        $maintenance->request_id = 'REQ' . time();  // unique ID
        $maintenance->asset_type = $request->asset_type;
        $maintenance->asset_id = $request->asset_id;
        $maintenance->requested_by = (string) Auth::guard('employee')->id();
        $maintenance->request_date = Carbon::now();
        $maintenance->issue_description = $request->issue_description;
        $maintenance->status = 'pending';
        $maintenance->save();

        return response()->json([
            'success' => true,
            'message' => 'Asset Maintenance request submitted successfully.',
            'data' => [
                'id' => $maintenance->id,
                'asset_id' => $maintenance->asset_id,
                'status' => $maintenance->status
            ]
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error: ' . $e->getMessage()
        ], 500);
    }
}






public function submit_asset_return(Request $request)
{
    try {
        $request->validate([
            'assign_id' => 'required|exists:assign_asset,id',
            'return_reason' => 'required|string|max:255',
        ]);

        $assign = AssignAsset::find($request->assign_id);

        if (!$assign) {
            return response()->json(['status' => 'error', 'message' => 'Asset not found']);
        }

        // Step 1: Update assign_asset
        $assign->status = 'return_request';
        $assign->return_reason = $request->return_reason;
        $assign->returned_at = now();
        $assign->save();

        // Step 2: Update employee_asset_requests as well
        \DB::table('employee_asset_requests')
            ->where('id', $assign->request_id)
            ->update(['status' => 'return_request']);

        // Response
        return response()->json([
            'status' => 'success',
            'message' => 'Asset returned Request successfully.',
            'data' => [
                'id' => $assign->id,
                'status' => $assign->status,
                'return_reason' => $assign->return_reason,
                'returned_at' => $assign->returned_at->format('Y-m-d H:i:s'),
                'action_html' => '<span class="badge bg-secondary">No Action</span>'
            ]
        ]);

    } catch (\Exception $e) {
        \Log::error('Asset return error: ' . $e->getMessage());
        return response()->json([
            'status' => 'error',
            'message' => 'Something went wrong!'
        ]);
    }
}


public function disposal_requests(Request $initiatedisposal)
{
    if ($initiatedisposal->ajax()) {
        // Define allowed statuses
        $statuses = ['requested', 'admin_confirmed', 'admin_rejected', 'Disposed'];

        // Query inventory with assetType relation
        $query = Inventory::with('assetType')
            ->whereIn('status', $statuses)
            ->latest()
            ->get();

        return datatables()->of($query)
            ->addColumn('asset_id', fn($row) => $row->asset_id)
            ->addColumn('asset_name', function ($row) {
                return $row->assetType ? $row->assetType->name : 'N/A';
            })
            ->addColumn('condition_before_disposal', fn($row) => $row->condition_before_disposal)
            ->addColumn('supporting_documents', function ($row) {
                return str_replace('public', '', $row->supporting_documents);
            })
            ->addColumn('status', fn($row) => $row->status)
            ->addColumn('reason_for_disposal', fn($row) => $row->reason_for_disposal)
            ->addColumn('remarks', fn($row) => $row->remarks)
            ->addColumn('disposal_requested_at', function ($row) {
                    return $row->disposal_requested_at
                        ? \Carbon\Carbon::parse($row->disposal_requested_at)->format('d M Y H:i:s')
                        : 'N/A';
                })
        
            
            ->addColumn('final_action', function ($row) {
                if ($row->status === 'admin_confirmed') {
                    return '<a href="' . url('user/disposal/add_final_disposed/' . $row->id) . '" class="btn btn-primary d-flex align-items-center">
                                <i class="ti ti-circle-plus me-2"></i>Final Disposed</a>';
                } else {
                    return '<span class="badge badge-primary">No Action</span>';
                }
            })
            ->rawColumns(['final_action'])
            ->make(true);
    }

    return view('admin.disposal.initiatedisposal');
}


public function disposal_store(Request $request)
{
    $request->validate([
        'asset_id' => 'required|string|max:255',
        'asset_name' => 'nullable|string|max:255',
        'condition_before_disposal' => 'nullable|string',
        'supporting_documents' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:3048',
        'reason_for_disposal' => 'nullable|string',
        'remarks' => 'nullable|string',
    ]);

    // Find inventory record by asset_id
    $inventory = Inventory::where('asset_id', $request->input('asset_id'))->first();

    if (!$inventory) {
        return redirect()->back()->with('error', 'Asset not found in inventory!');
    }

    // File Upload Logic
    $filePath = $inventory->supporting_documents; // Keep existing file if not updated

    if ($request->hasFile('supporting_documents')) {
        $file = $request->file('supporting_documents');
        $destinationPath = public_path('uploads/disposal');

        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0755, true);
        }

        $fileName = time() . rand(1001, 9999) . '.' . $file->getClientOriginalExtension();
        $file->move($destinationPath, $fileName);
        $filePath = 'public/uploads/disposal/' . $fileName;
    }

    // Update inventory fields without changing updated_at
    $inventory->condition_before_disposal = $request->input('condition_before_disposal');
    $inventory->supporting_documents = $filePath;
    $inventory->reason_for_disposal = $request->input('reason_for_disposal');
    $inventory->remarks = $request->input('remarks');
    $inventory->status = 'requested';
    $inventory->disposal_requested_at = now();

    $inventory->timestamps = false; // prevent updated_at from being updated
    $inventory->save();

    return redirect()->back()->with('success', 'Assets disposal request has been sent.');
}

public function store_asset_request(Request $request)
{
    $request->validate([
        'asset' => 'required|array',
        'asset.*' => 'required|integer|exists:asset_type,id',
        'quantity' => 'required|array',
        'quantity.*' => 'required|numeric|min:1',
        'remark' => 'nullable|string|max:255',
    ]);

    $user = Auth::guard('employee')->user();
    $assets = $request->asset;
    $quantities = $request->quantity;
    $remark = $request->remark;

    // ✅ Validation check
    if (!$request->bypass_validation) {
        $unavailableAssets = [];
        $allAssetSummary = [];

        foreach ($assets as $index => $asset_id) {
            $requestedQty = $quantities[$index];
            $availableQty = Inventory::where('asset_name', $asset_id)->count();

            $asset = AssetType::find($asset_id);
            $allAssetSummary[] = [
                'asset_id' => $asset_id,
                'asset_name' => $asset->name ?? 'Unknown',
                'required' => $requestedQty,
                'available' => $availableQty
            ];

            if ($availableQty < $requestedQty) {
                $unavailableAssets[] = end($allAssetSummary);
            }
        }

        if (!empty($unavailableAssets)) {
            return response()->json([
                'status' => 'unavailable',
                'unavailable_assets' => $unavailableAssets,
                'all_assets' => $allAssetSummary
            ]);
        }
    }

   

foreach ($assets as $index => $asset_id) {
    DB::table('employee_asset_requests')->insert([
        'employee_id'     => $user->id,
        'asset_type_ids'  => json_encode(["$asset_id"]),
        'quantity'        => $quantities[$index],
        'remark'          => $remark,
        'status'          => 'requested',
        'created_at'      => now(),
        'updated_at'      => null, // ✅ This will now stay null
    ]);
}

    return response()->json([
        'status' => 'success',
        'message' => 'Asset request submitted successfully.',
    ]);
}




public function change_password(Request $request){


    $userId = Auth::guard('employee')->user()->id;
    $row = Employees::findorfail($userId);
    
    if ($request->isMethod('post')) {
    $request->validate([
        'current_password' => 'required',
        'new_password' => 'required|confirmed',
    ], [
        'current_password.required' => 'Current password is required.',
        'new_password.required' => 'New password is required.',
        'new_password.confirmed' => 'Password confirmation does not match.',
    ]);

    // Get authenticated user
    $user = Auth::guard('employee')->user();

    // Check if the current password matches
    if (!Hash::check($request->current_password, $user->password)) {
        return back()->withErrors(['current_password' => 'The current password is incorrect.']);
    }
    // Update password
    $user->password = Hash::make($request->new_password);
    $user->pass_id = $request->new_password;
    $user->save();

    return back()->with('success', 'Password changed successfully.');

    }
    
    return view('employee.change_password',compact('row'));
}



// For loading the page and DataTable
public function showFinalDisposal(Request $request)
{
    if ($request->ajax()) {
        // Only get finalized data
       // $data = FinalDisposal::where('status', 'Disposed')->latest()->get();
         $data = Disposal::whereIn('status', ['admin_confirmed', 'admin_rejected','requested','Disposed'])->latest()->get();

        return DataTables::of($data)
           // ->addColumn('disposal_date', fn($row) => $row->disposal_date)
            ->addColumn('disposal_date', function ($row) {
                return $row->disposal_date 
                    ? \Carbon\Carbon::parse($row->disposal_date)->format('d M Y')  // Example: 08 May 2025
                    : 'N/A';
            })
            ->addColumn('disposal_method', fn($row) => $row->disposal_method)
            ->addColumn('recipient_name', fn($row) => $row->recipient_name)
            ->addColumn('recipient_contact', fn($row) => $row->recipient_contact)
            ->addColumn('amount_received', fn($row) => $row->amount_received)
            ->addColumn('mode_of_transfer', fn($row) => $row->mode_of_transfer)
            ->addColumn('supporting_documents', fn($row) => str_replace('public','',$row->supporting_documents))
            ->addColumn('final_remarks', fn($row) => $row->final_remarks)
            
            ->addColumn('status', function ($row) {
                return match($row->status) {
                    'requested'       => '<span class="badge badge-primary">Requested</span>',
                    'under_review'    => '<span class="badge badge-warning">Under Review</span>',
                    'hr_approved'     => '<span class="badge badge-info">Approved</span>',
                    'hr_rejected'     => '<span class="badge badge-danger">HR Rejected</span>',
                    'admin_confirmed' => '<span class="badge badge-success">Approved</span>',
                    'admin_rejected'  => '<span class="badge badge-danger">Rejected</span>',
                    'Disposed' =>   '<span class="badge badge-success">Final Disposed</span>',
                    default           => '<span class="badge badge-secondary">Unknown</span>',
                };
            })
            ->addColumn('action', fn($row) => '<span class="badge badge-primary">No Action</span>')
            ->rawColumns(['status', 'action'])
            ->make(true);
    }

    return view('admin.disposal.final_disposal');
}


public function updateFinalDisposalStatus(Request $request, $status, $requestid)
{
    $row = FinalDisposal::findOrFail($requestid);

    // Update based on role
    if (Auth::check()) {
        if (Auth::user()->role == "superadmin") {
            if ($status == "approved") {
                $row->status = "hr_approved";
                $row->final_remarks = "Request successfully confirmed. The The assets can be disposed now.";
                // Update other fields if needed
                // For example: $row->disposal_date = now(); or $row->disposal_method = "Sold";
                $message = "Request successfully confirmed. The The assets can be disposed now.";
            } elseif ($status == "decline") {
                $row->status = "admin_rejected";
                $row->final_remarks = "Request has been rejected by the Admin. The employee has been notified.";
                $message = "Request has been rejected by the Admin. The employee has been notified.";
            } else {
                abort(404);
            }
        } elseif (Auth::user()->role == "hr") {
            if ($status == "approved") {
                $row->status = "hr_approved";
                $row->final_remarks = "Request approved by HR and forwarded to Admin for final confirmation.";
                $message = "Request approved by HR and forwarded to Admin for final confirmation.";
            } elseif ($status == "decline") {
                $row->status = "hr_rejected";
                $row->final_remarks = "Request has been declined by HR. The employee has been notified.";
                $message = "Request has been declined by HR. The employee has been notified.";
            } else {
                abort(404);
            }
        } else {
            abort(403, "Unauthorized action.");
        }
    }

    // Save updated record to the database
    $row->save();

    // Return success message
    return redirect()->back()->with('success', $message);
}




public function final_disposal_store(Request $request)
{
    $request->validate([
        'disposal_date' => 'required|date',
        'disposal_method' => 'required|string',
        'recipient_name' => 'nullable|string',
        'recipient_contact' => 'nullable|string',
        'amount_received' => 'nullable|string',
        'mode_of_transfer' => 'required|string',
        'supporting_documents' => 'required|file|mimes:pdf,jpg,jpeg,png,docx',
        'final_remarks' => 'required|string'
       
    ]);

    // File Upload
    $filePath = null;
    if ($request->hasFile('supporting_documents')) {
        $filePath = $request->file('supporting_documents')->store('disposal_documents', 'public');
    }

    // Save data to DB
    FinalDisposal::create([
        'disposal_date' => $request->disposal_date,
        'disposal_method' => $request->disposal_method,
        'recipient_name' => $request->recipient_name,
        'recipient_contact' => $request->recipient_contact,
        'amount_received' => $request->amount_received,
        'mode_of_transfer' => $request->mode_of_transfer,
        'supporting_documents' => $filePath,
        'final_remarks' => $request->final_remarks,
        'status' => 'Approved', // ya koi default status
        
    ]);

    return response()->json([
        'status' => 'success',
        'message' => 'Disposed successfully saved!'
    ]);

}

public function final_dispossal_assets_requests_action(Request $request, $status, $requestid)
{
    $row = FinalDisposal::findOrFail($requestid);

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

    // echo 'success';
    return redirect()->back()->with('success', $message);
}

public function add_final_disposed(Request $request, $id = null)
{
    $row = $id 
        ? Inventory::with('assetType')->findOrFail($id) 
        : new Inventory;

    if ($request->isMethod('post')) {
        $validator = Validator::make($request->all(), [
            'asset_id' => 'required|string|max:255',
            'asset_name' => 'required|numeric', // Ensure it's an ID
            'disposal_date' => 'required|date',
            'disposal_method' => 'required|string|max:255',
            'recipient_name' => 'nullable|string|max:255',
            'recipient_contact' => 'nullable|string|max:255',
            'amount_received' => 'nullable|numeric',
            'mode_of_transfer' => 'nullable|string|max:255',
            'supporting_documents' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'final_remarks' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors(),
            ], 422);
        }

        // Assign data
        $row->asset_name = $request->asset_name;
        $row->asset_id = $request->asset_id;
        $row->disposal_date = $request->disposal_date;
        $row->disposal_method = $request->disposal_method;
        $row->recipient_name = $request->recipient_name;
        $row->recipient_contact = $request->recipient_contact;
        $row->amount_received = $request->amount_received;
        $row->mode_of_transfer = $request->mode_of_transfer;
        $row->final_remarks = $request->final_remarks;
        $row->status = 'Disposed';
        $row->final_action = 'Disposed';

        // File upload
        if ($request->hasFile('supporting_documents') && $request->file('supporting_documents')->isValid()) {
            $file = $request->file('supporting_documents');
            $filename = time().'_'.$file->getClientOriginalName();
            $file->storeAs('uploads/supporting_documents', $filename, 'public');
            $row->supporting_documents = $filename;
        }

        // ✅ Prevent updated_at from changing
        $row->timestamps = false;

        $row->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Final Disposal Processed Successfully.',
            'asset_id' => $row->asset_id
        ]);
    }

    return view('admin.disposal.add_final_disposed', compact('row'));
}



public function getAssetIdsByPrefix(Request $request)
{
    $modelId = $request->model_id;

    $model = \App\Models\AssetType::find($modelId);

    if (!$model) {
        return response()->json([
            'status' => false,
            'message' => 'Asset type not found!',
        ], 404);
    }

    $prefix = $model->prefix;

    // ✅ Fetch asset_id and status from Inventory table
    $assets = \App\Models\Inventory::where('asset_id', 'like', 'UT-' . $prefix . '-%')
        ->get(['asset_id', 'status']); // <-- Important

    return response()->json([
        'status' => true,
        'message' => 'Asset IDs loaded successfully!',
        'asset_ids' => $assets
    ]);
}



}