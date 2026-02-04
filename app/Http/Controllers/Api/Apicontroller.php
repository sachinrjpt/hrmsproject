<?php

namespace App\Http\Controllers\Api;

use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Attendance;
use App\Models\Employees;
use App\Models\Employee_AssetRequest;
use App\Models\AssetType;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;
use App\Models\AssignAsset;
use App\Models\CompensatoryLeaveRequest;
use App\Models\Employee_AssetRequestModification;
use App\Models\Inventory;
use Illuminate\Support\Facades\Validator;
use App\Models\Asset_category;
use App\Models\AssetMaintenance;






class Apicontroller extends Controller
{
    public function loginEmployee(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required'],
            'password' => ['required'],
        ]);

        $loginField = filter_var($credentials['email'], FILTER_VALIDATE_EMAIL) ? 'email' : 'employee_id';

        if (Auth::guard('employee')->attempt([$loginField => $credentials['email'], 'password' => $credentials['password']])) {
            $employee = Auth::guard('employee')->user();
            $token = $employee->createToken('EmployeeAuthToken')->plainTextToken;

            return response()->json([
                'message' => 'Login successful',
                'token' => $token,
                'user' => $employee
            ], 200);
        }

        return response()->json([
            'status' => 'error',
            'message' => 'Invalid credentials'
        ], 401);
    }

    public function attendence_in_and_out(Request $request)
    {
        try {
            $request->validate([
                'remark' => 'required|string|max:255',
                'user_id' => 'required|exists:employees,id',
                'from_check_in' => 'nullable|in:Office,Field,Work from Home',
                'from_check_out' => 'nullable|in:Office,Field,Work from Home',
            ]);
        } catch (ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        }

        $userId = $request->user_id;
        $remark = $request->remark;
        $isPunchIn = $request->filled('from_check_in');
        $isPunchOut = $request->filled('from_check_out');

        $todayAttendance = Attendance::where('user_id', $userId)
            ->whereDate('check_in', Carbon::today())
            ->latest('check_in')
            ->first();

        if ($isPunchOut) {
            if (!$todayAttendance || !$todayAttendance->check_in) {
                return response()->json(['error' => 'Cannot punch out — no active punch-in found.'], 422);
            }
            if ($todayAttendance->check_out) {
                return response()->json(['error' => 'Already punched out for today. Only one punch out allowed per day.'], 422);
            }

            $checkOut = now();
            $checkIn = $todayAttendance->check_in;
            $diff = $checkIn->diff($checkOut);
            $totalHours = $diff->h + ($diff->i / 60);
            $attendanceStatus = ($totalHours >= 4) ? 'present' : 'half-day';

            $todayAttendance->update([
                'check_out' => $checkOut,
                'from_check_out' => $request->from_check_out,
                'remark' => $remark,
                'status' => $attendanceStatus,
            ]);

            return response()->json([
                'status' => 'out',
                'message' => 'Successfully punched out',
                'attendance_type' => $attendanceStatus,
                'check_in' => $checkIn->format('d-m-Y H:i:s A'),
                'check_out' => $checkOut->format('d-m-Y H:i:s A'),
                'from_check_out' => $request->from_check_out,
                'total_time' => sprintf("%02d Hours %02d Minutes %02d Seconds", $diff->h, $diff->i, $diff->s),
            ], 200);
        }

        if ($isPunchIn) {
            if ($todayAttendance && !$todayAttendance->check_out) {
                return response()->json(['error' => 'Already punched in and not yet punched out.'], 422);
            }
            if ($todayAttendance && $todayAttendance->check_out) {
                return response()->json(['error' => 'Already punched in and out for today. Only one punch in/out allowed per day.'], 422);
            }

            $checkIn = now();
            $attendance = Attendance::create([
                'user_id' => $userId,
                'check_in' => $checkIn,
                'from_check_in' => $request->from_check_in,
                'status' => 'present',
                'remark' => $remark,
            ]);

            return response()->json([
                'status' => 'in',
                'message' => 'Successfully punched in',
                'check_in' => $attendance->check_in->format('d-m-Y H:i:s A'),
                'from_check_in' => $attendance->from_check_in,
            ], 201);
        }

        return response()->json([
            'error' => 'Please provide either from_check_in or from_check_out to record attendance.'
        ], 422);
    }

    public function attendence_today(Request $request)
    {
        try {
            $user = $request->user();

            if (!$user) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Unauthenticated user.'
                ], 401);
            }

            $todayAttendances = Attendance::where('user_id', $user->id)
                ->whereDate('check_in', Carbon::today())
                ->orderBy('check_in', 'desc')
                ->get();

            $attendancesWithElapsed = $todayAttendances->map(function ($attendance) {
                $checkIn = $attendance->check_in ? Carbon::parse($attendance->check_in) : null;
                $checkOut = $attendance->check_out ? Carbon::parse($attendance->check_out) : null;
                if ($checkIn) {
                    if ($checkOut) {
                        $diff = $checkIn->diff($checkOut);
                    } else {
                        $diff = $checkIn->diff(now());
                    }
                    $attendance->elapsed_time = sprintf("%02d Hours %02d Minutes %02d Seconds", $diff->h, $diff->i, $diff->s);
                } else {
                    $attendance->elapsed_time = null;
                }
                return $attendance;
            });

            return response()->json([
                'status' => 'success',
                'message' => 'Today Records Fetched Successfully',
                'data'  => $attendancesWithElapsed
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function holidaysList(Request $request)
    {
        $employeeType = $request->user()->employee_type;
        $events = [];

        $holidays = \App\Models\Holiday::query()->orderBy('date', 'desc')->get();

        foreach ($holidays as $holiday) {
            $date = Carbon::parse($holiday->date)->toDateString();
            $type = strtolower($holiday->type);

            if ($employeeType && !in_array($employeeType, ['4', '5'])) {
                if (!in_array($type, ['public', 'optional'])) continue;
            }

            $events[] = [
                'title'       => $holiday->name,
                'date'        => $date,
                'type'        => $type,
                'description' => $holiday->description ?: '',
            ];
        }

        $showWeeklyOffs = !$employeeType || in_array($employeeType, ['4', 5]);
        if ($showWeeklyOffs) {
            $start = Carbon::create(2023, 1, 1);
            $end = Carbon::create(2025, 12, 31);
            while ($start->lte($end)) {
                $isSunday = $start->isSunday();
                $isSaturday = $start->isSaturday();
                $weekOfMonth = $start->copy()->weekOfMonth;
                $isSecondSaturday = $isSaturday && $weekOfMonth === 2;
                $isFourthSaturday = $isSaturday && $weekOfMonth === 4;
                if ($isSunday || $isSecondSaturday || $isFourthSaturday) {
                    $title = $isSunday ? 'Sunday' : ($isSecondSaturday ? '2nd Saturday' : '4th Saturday');
                    $events[] = [
                        'title'       => $title,
                        'date'        => $start->toDateString(),
                        'type'        => 'off',
                        'description' => $title,
                    ];
                }
                $start->addDay();
            }
        }

        usort($events, function ($a, $b) {
            return strtotime($b['date']) - strtotime($a['date']);
        });

        return response()->json([
            'status' => 'success',
            'holidays' => $events
        ], 200);
    }

    public function storeAssetRequests(Request $request)
    {
        \Log::info('Incoming Asset Request', $request->all());

        $validated = $request->validate([
            'assets' => 'required|array|min:1',
            'assets.*' => [
                'required',
                'integer',
                'exists:asset_type,id'
            ],
            'quantities' => 'required|array|min:1',
            'quantities.*' => 'required|integer|min:0',  //edit 
            'remark' => 'nullable|string|max:255',
        ], [
            'assets.*.exists' => 'The selected asset ID :input is invalid.',
            'assets.*.required' => 'Each asset is required.',
            'quantities.*.required' => 'Each quantity is required.',
            'quantities.*.integer' => 'Quantity must be an integer.',
        ]);

        $user = $request->user();

        if (count($validated['assets']) !== count($validated['quantities'])) {
            return response()->json([
                'status' => 'error',
                'message' => 'Assets and quantities count do not match.'
            ], 422);
        }

        foreach ($validated['assets'] as $index => $assetId) {
            DB::table('employee_asset_requests')->insert([
                'employee_id' => $user->id,
                'asset_type_ids' => json_encode([$assetId]),
                'quantity' => $validated['quantities'][$index],
                'remark' => $validated['remark'],
                'status' => 'requested',
                'created_at' => now(),
                'updated_at' => null,
            ]);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Asset requests submitted successfully.'
        ], 201);
    }

    // ✅ New Method: getAssetRequests
    public function getAssetRequests(Request $request)
{
    $user = $request->user();

    $requests = DB::table('employee_asset_requests')
        ->where('employee_id', $user->id)
        ->orderBy('created_at', 'desc')
        ->get()
        ->map(function ($request) {
            $assetTypeIds = json_decode($request->asset_type_ids, true);
            $assetNames = AssetType::whereIn('id', $assetTypeIds)->pluck('name')->toArray();

            return [
                'id' => $request->id,
                'employee_id' => $request->employee_id,
                'asset_type_ids' => $assetTypeIds,
                'asset_type_names' => $assetNames, // ✅ This enables Flutter to map names
                'quantity' => $request->quantity,
                'status' => $request->status,
                'remark' => $request->remark,
                'modified_by' => $request->modified_by,
                'created_at' => $request->created_at,
                'updated_at' => $request->updated_at,
            ];
        });

    return response()->json([
        'status' => 'success',
        'data' => $requests
    ], 200);
}
//edit 
public function attendanceVerifyApi(Request $request)
{
    $loggedInUserId = Auth::guard('employee-api')->id();

    // Get employee IDs supervised by current user
    $employeeIds = Employees::where('secondary_supervisor', $loggedInUserId)
        ->pluck('id')
        ->toArray();

    // 🔴 If no subordinate employees found
    if (empty($employeeIds)) {
        return response()->json([
            'status' => 'success',
            'message' => 'No supervised employee attendance found.',
            'data' => []
        ]);
    }

    // 🔎 Fetch attendance for subordinates only
    $query = Attendance::with('employee')
        ->whereIn('user_id', $employeeIds); // ✅ This filters only subordinates

    $records = $query->orderByDesc('check_in')->get();

    $data = [];

    foreach ($records as $row) {
        $checkIn = $row->check_in ? Carbon::parse($row->check_in) : null;
        $checkOut = $row->check_out ? Carbon::parse($row->check_out) : null;

        $seconds = $checkIn ? $checkIn->diffInSeconds($checkOut ?? now()) : 0;
        $hours = floor($seconds / 3600);
        $minutes = floor(($seconds % 3600) / 60);
        $remainSec = $seconds % 60;

        $data[] = [
            'id' => $row->id,
            'employee_id' => $row->employee->employee_id ?? '',
            'employee_name' => trim($row->employee->first_name . ' ' . $row->employee->middle_name . ' ' . $row->employee->last_name),
            'check_in' => $checkIn ? $checkIn->format('d-m-Y H:i:s A') : 'N/A',
            'check_out' => $checkOut ? $checkOut->format('d-m-Y H:i:s A') : 'Pending',
            'remark' => $row->remark ?? 'N/A',
            'status' => $row->status ?? 'pending',
            'from_check_in' => $row->from_check_in ?? 'N/A',
            'from_check_out' => $row->from_check_out ?? 'N/A',
            'duration' => sprintf('%02d Hours %02d Minutes %02d Seconds', $hours, $minutes, $remainSec)
        ];
    }

    return response()->json([
        'status' => 'success',
        'message' => 'Attendance fetched successfully',
        'data' => $data
    ]);
}


//edit2
public function getEmployeeDetails($id)
{
    $employee = Employees::find($id); // ✅ Correct model

    if (!$employee) {
        return response()->json([
            'status' => 'error',
            'message' => 'Employee not found',
        ], 404);
    }

    return response()->json([
        'status' => 'success',
        'data' => $employee,
    ]);
}
//history
public function attendanceHistory(Request $request)
{
    $user = $request->user();

    $history = Attendance::with('employee')
        ->where('user_id', $user->id)
        ->orderBy('check_in', 'desc')
        ->take(30)
        ->get();

    return response()->json([
        'status' => 'success',
        'data' => $history->map(function ($item) {
            return [
                'id' => $item->id,
                'user_id' => $item->user_id,
                'check_in' => optional($item->check_in)->format('Y-m-d H:i:s'),
                'check_out' => optional($item->check_out)->format('Y-m-d H:i:s'),
                'from_check_in' => $item->from_check_in,
                'from_check_out' => $item->from_check_out,
                'elapsed_time' => $item->check_in && $item->check_out
                    ? $item->check_in->diff($item->check_out)->format('%H:%I:%S')
                    : null,
                'remark' => $item->remark,
                'status' => $item->status,
                'employee' => $item->employee
                    ? trim(
                        $item->employee->first_name . ' ' .
                        $item->employee->middle_name . ' ' .
                        $item->employee->last_name
                    )
                    : 'N/A',
            ];
        }),
    ]);
}
//edit
public function checkAssetStock($id)
    {
        $available = \App\Models\Inventory::where('asset_name', $id)->count();
        return response()->json(['available' => $available]);
    }
    
    //edit 2
    public function checkAssetAvailability(Request $request)
{
    // If request has 'assets' array, process as batch
    if ($request->has('assets')) {
        $request->validate([
            'assets' => 'required|array',
            'assets.*.asset_id' => 'required|integer|exists:asset_type,id',
            'assets.*.quantity' => 'required|numeric|min:1',
        ]);

        $all_assets = [];
        foreach ($request->assets as $item) {
            $asset_id = $item['asset_id'];
            $required = $item['quantity'];
            $available =  \App\Models\Inventory::where('asset_name', $asset_id)->count();
            $asset = AssetType::find($asset_id);
$asset_name = $asset ? $asset->name : 'Unknown';


            $all_assets[] = [
                'asset_id' => $asset_id,
                'asset_name' => $asset_name,
                'required' => $required,
                'available' => $available,
                'status' => $available >= $required ? 'available' : ($available > 0 ? 'partial' : 'unavailable')
            ];
        }
        return response()->json([
            'status' => 'success',
            'assets' => $all_assets,
        ]);
    }
    // If 'id' is provided as query param, act like checkAssetStock
    if ($request->has('id')) {
        $id = $request->query('id');
        $available = \App\Models\Inventory::where('asset_name', $id)->count();
        return response()->json(['available' => $available]);
    }
    // If neither, return error
    return response()->json([
        'status' => 'error',
        'message' => 'Please provide either assets array in body or id as query parameter.'
    ], 400);
}

//edit
public function getEmployeeAssignedAssets(Request $request)
{
    $user = Auth::guard('sanctum')->user();

    if (!$user) {
        return response()->json(['message' => 'Unauthorized'], 401);
    }

    $assets = AssignAsset::with('asset_type', 'employee')
        ->where('employee_id', $user->id)
        ->latest()
        ->get();

    $data = $assets->map(function ($asset) use ($user) {
        switch ($asset->status) {
            case 'return_request':
                $displayStatus = 'Return Requested';
                break;
            case 'assigned':
                $displayStatus = 'Assigned';
                break;
            case 'returned':
                $displayStatus = 'Returned';
                break;
            case 'final_returned':
                $displayStatus = 'Final Returned';
                break;
            default:
                $displayStatus = ucfirst($asset->status ?? '-');
        }

        return [
            'id' => $asset->id,
            'asset_id' => $asset->asset_id,
            'employee_name' => trim($user->first_name . ' ' . ($user->middle_name ?? '') . ' ' . $user->last_name),
            'asset_type' => $asset->asset_type->name ?? '-',
            'status' => $displayStatus,
            'assigned_date' => $asset->created_at ? Carbon::parse($asset->created_at)->format('Y-m-d H:i:s') : '-',
            'return_reason' => $asset->return_reason ?? '-',
            'returned_request_date' => $asset->returned_at ? Carbon::parse($asset->returned_at)->format('Y-m-d H:i:s') : '-',
            'condition' => $asset->condition ?? '-',
            'final_returned_date' => $asset->final_returned_at ? Carbon::parse($asset->final_returned_at)->format('Y-m-d H:i:s') : '-',
            
            // ✅ ADD THIS:
            'requested_by' => $asset->employee ? trim(
                $asset->employee->first_name . ' ' .
                ($asset->employee->middle_name ?? '') . ' ' .
                $asset->employee->last_name
            ) : '-',
        ];
    });

    return response()->json(['assets' => $data]);
}

//edit 
public function apiSubmitAssetReturn(Request $request)
{
    try {
        $request->validate([
            'assign_id' => 'required|exists:assign_asset,id',
            'return_reason' => 'required|string|max:255',
        ]);

        $assign = AssignAsset::find($request->assign_id);

        if (!$assign) {
            return response()->json([
                'status' => false,
                'message' => 'Asset not found'
            ]);
        }

        // Update asset record
        $assign->status = 'return_request';
        $assign->return_reason = $request->return_reason;
        $assign->returned_at = now();
        $assign->save();

        // Update related request table
        \DB::table('employee_asset_requests')
            ->where('id', $assign->request_id)
            ->update(['status' => 'return_request']);

        return response()->json([
            'status' => true,
            'message' => 'Return request submitted successfully.',
            'data' => [
                'id' => $assign->id,
                'status' => $assign->status,
                'return_reason' => $assign->return_reason,
                'returned_at' => $assign->returned_at->format('Y-m-d H:i:s'),
            ]
        ]);
    } catch (\Exception $e) {
        \Log::error('Asset return error: ' . $e->getMessage());

        return response()->json([
            'status' => false,
            'message' => 'Something went wrong!'
        ]);
    }
}

//ediut
public function applyCompensatoryLeave(Request $request)
{
    $user = $request->user();

    $request->validate([
        'date' => 'required|date',
        'reason' => 'nullable|string|max:255',
    ]);

    // Check if already applied
    $existing = CompensatoryLeaveRequest::where('employee_id', $user->id)
        ->where('date', $request->date)
        ->first();

    if ($existing) {
        return response()->json([
            'status' => 'error',
            'message' => 'Leave request for this date already exists.',
        ], 409);
    }

    // Fetch attendance for the date
    $attendances = Attendance::where('user_id', $user->id)
        ->whereDate('check_in', $request->date)
        ->whereNotNull('check_out')
        ->get();

    if ($attendances->isEmpty()) {
        return response()->json([
            'status' => 'error',
            'message' => 'No attendance data found for this date.',
        ], 404);
    }

    $checkIn = $attendances->min('check_in');
    $checkOut = $attendances->max('check_out');

    $checkInTime = Carbon::parse($checkIn);
    $checkOutTime = Carbon::parse($checkOut);

    $workedMinutes = $checkOutTime->diffInMinutes($checkInTime);
    $workedHours = round($workedMinutes / 60, 2);

    $duration = $workedHours >= 5 ? '1.0' : '0.5';

    // Get supervisor name (optional)
    $supervisorName = null;
    if ($user->reporting_supervisor) {
        $supervisor = Employees::where('id', $user->reporting_supervisor)->first();
        if ($supervisor) {
            $supervisorName = $supervisor->first_name;
        }
    }

    // Create leave request
    $leave = CompensatoryLeaveRequest::create([
        'employee_id' => $user->id,
        'date' => $request->date,
        'check_in' => $checkInTime->format('H:i:s'),
        'check_out' => $checkOutTime->format('H:i:s'),
        'duration' => $duration,
        'reporting_supervisor' => $supervisorName,
        'reason' => $request->reason,
        'status' => 'Pending',
    ]);

    return response()->json([
    'status' => 'success',
    'message' => 'Compensatory leave applied successfully.',
    'data' => $leave
]);


}


//edit
public function compensatoryLeaveList(Request $request)
{
    $user = $request->user();

    $leaves = CompensatoryLeaveRequest::where('employee_id', $user->id)
        ->orderBy('created_at', 'desc')
        ->get()
        ->map(function ($leave) use ($user) {
            $statusDate = null;
            if ($leave->status === 'Approved' && $leave->approved_at) {
                $statusDate = Carbon::parse($leave->approved_at)->format('Y-m-d H:i:s');
            } elseif ($leave->status === 'Rejected' && $leave->rejected_at) {
                $statusDate = Carbon::parse($leave->rejected_at)->format('Y-m-d H:i:s');
            } else {
                $statusDate = 'N/A';
            }
            return [
                'id' => $leave->id,
                'employee_name' => trim($user->first_name . ' ' . ($user->middle_name ?? '') . ' ' . $user->last_name),
                'date' => $leave->date,
                'check_in' => $leave->check_in,
                'check_out' => $leave->check_out,
                'duration' => $leave->duration,
                'reporting_supervisor' => $leave->reporting_supervisor,
                'reason' => $leave->reason,
                'status' => $leave->status,
                'status_date' => $statusDate,
                'created_at' => $leave->created_at->format('Y-m-d H:i:s'),
            ];
        });

    return response()->json([
        'status' => 'success',
        'data' => $leaves
    ]);
}

//edit4
public function fetchCompensatoryLeaveData(Request $request)
{
    $user = $request->user();

    $request->validate([
        'date' => 'required|date',
    ]);

    $existing = CompensatoryLeaveRequest::where('employee_id', $user->id)
        ->where('date', $request->date)
        ->first();

    if ($existing) {
        return response()->json([
            'status' => 'error',
            'message' => 'Leave already applied for this date',
        ], 409);
    }

    $attendances = Attendance::where('user_id', $user->id)
        ->whereDate('check_in', $request->date)
        ->whereNotNull('check_out')
        ->get();

    if ($attendances->isEmpty()) {
        return response()->json([
            'status' => 'error',
            'message' => 'No attendance found',
        ], 404);
    }

    $checkIn = $attendances->min('check_in');
    $checkOut = $attendances->max('check_out');

    $workedMinutes = Carbon::parse($checkOut)->diffInMinutes(Carbon::parse($checkIn));
    $workedHours = round($workedMinutes / 60, 2);
    $duration = $workedHours >= 5 ? '1.0' : '0.5';

    $supervisor = Employees::find($user->reporting_supervisor);
$supervisorName = $supervisor ? $supervisor->first_name : 'N/A';

    return response()->json([
        'status' => 'success',
        'data' => [
            'check_in' => Carbon::parse($checkIn)->format('H:i:s'),
            'check_out' => Carbon::parse($checkOut)->format('H:i:s'),
            'duration' => $duration,
            'reporting_supervisor' => $supervisorName,
        ]
    ]);
}

//edit  23
public function getCompensatoryLeaveRequests()
{
    $user = Auth::guard('employee-api')->user();


    if (!$user) {
        return response()->json(['error' => 'Unauthorized'], 401);
    }

    try {
        $requests = CompensatoryLeaveRequest::with('employee')
            ->where(function ($query) use ($user) {
                $query->where('employee_id', $user->id)
                      ->orWhereHas('employee', function ($q) use ($user) {
                          $q->where('reporting_supervisor', $user->id)
                            ->where('id', '!=', $user->id);
                      });
            })
            ->orderBy('date', 'desc')
            ->get();

        $data = $requests->map(function ($row) use ($user) {
            return [
                'id' => $row->id,
                'employee_name' => optional($row->employee)->first_name ?? 'N/A',
                'date' => $row->date,
                'check_in' => $row->check_in,
                'check_out' => $row->check_out,
                'duration' => $row->duration,
                'reporting_supervisor' => optional($row->employee)->reporting_supervisor,
                'reporting_supervisor_name' => optional($row->employee->supervisor)->first_name 
    . ' ' . optional($row->employee->supervisor)->last_name ?? null,

'status_date' => $row->status === 'Approved' && $row->approved_at 
    ? Carbon::parse($row->approved_at)->format('Y-m-d H:i:s')
    : ($row->status === 'Rejected' && $row->rejected_at 
        ? Carbon::parse($row->rejected_at)->format('Y-m-d H:i:s')
        : null),

                'status' => $row->status,
                'action_available' => optional($row->employee)->reporting_supervisor == $user->id
            ];
        });

        return response()->json(['data' => $data]);
    } catch (\Exception $e) {
        \Log::error('Leave fetch error: ' . $e->getMessage());
        return response()->json(['error' => 'Internal Server Error'], 500);
    }
}

//edit 24
public function updateCompensatoryLeaveStatus(Request $request)
{
    $request->validate([
        'id' => 'required|integer|exists:compensatory_leave_requests,id',
        'status' => 'required|in:Approved,Rejected'
    ]);

    $user = Auth::guard('employee-api')->user();


    if (!$user) {
        return response()->json(['error' => 'Unauthorized'], 401);
    }

    $leave = CompensatoryLeaveRequest::find($request->id);

    if (!$leave || optional($leave->employee)->reporting_supervisor != $user->id) {
        return response()->json(['error' => 'Unauthorized to update this request'], 403);
    }

    $leave->status = $request->status;
    
    if ($request->status == 'Approved') {
    $leave->approved_at = now();
    $leave->rejected_at = null;
} elseif ($request->status == 'Rejected') {
    $leave->rejected_at = now();
    $leave->approved_at = null;
}

    
    // $leave->status_date = now();
    $leave->save();

    return response()->json(['message' => 'Status updated successfully']);
}

//edit employeerequest
public function apiEmployeeRequests(Request $request)
{
    $user = Auth::guard('sanctum')->user(); // Adjust guard if needed

    $query = Employee_AssetRequest::with(['employee'])->latest();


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

    $requests = $query->get();

    $data = $requests->map(function ($req) use ($user) {
        $actions = [];

        // 👤 Designation 6 (HR)
        if ($user->designation == 6) {
            if (!in_array($req->status, ['hr_approved', 'hr_rejected', 'admin_confirmed', 'admin_rejected', 'Assigned', 'return_request', 'final_returned'])) {
                $actions = ['edit', 'approve', 'reject'];
            } elseif ($req->status == 'Modified') {
                $actions = ['view_modified'];
            }
        }

        // 👤 Designation 2 (Admin)
        elseif ($user->designation == 2) {
            $isAssigned = \App\Models\AssignAsset::where('request_id', $req->id)
                ->where('status', 'assigned')->exists();

            $allReceived = \App\Models\AssignAsset::where('request_id', $req->id)
                ->where('acknowledgement', 'received')->exists();

            if ($isAssigned && $allReceived) {
                $actions = ['view_received_assets'];
            } elseif ($isAssigned) {
                $actions = ['view_assigned_assets'];
            } else {
                $actions[] = 'assign';
            }

            if ($req->status == 'Modified') {
                $actions[] = 'view_modified';
            }
        }

        return [
            'id' => $req->id,
            'employee_name' => $req->employee->first_name . ' ' . 
                ($req->employee->middle_name ? $req->employee->middle_name . ' ' : '') . 
                $req->employee->last_name,
            'status' => $req->status,
            'status_label' => $this->mapStatus($req->status),
            'assets' => $req->assetTypes->pluck('name'),
            'quantity' => $req->quantity,      // ✅ Added
            'remark' => $req->remark,          // ✅ Added
            'allowed_actions' => $actions,
        ];
    });

    return response()->json([
        'success' => true,
        'data' => $data
    ]);
}

private function mapStatus($status)
{
    return match ($status) {
        'requested'        => 'Employee Requested',
        'under_review'     => 'Under Review',
        'hr_approved'      => 'HR Approved',
        'hr_rejected'      => 'HR Rejected',
        'admin_confirmed'  => 'Approved',
        'admin_rejected'   => 'Rejected',
        'Modified'         => 'Modified & Approved',
        'Assigned'         => 'Assigned',
        'return_request'   => 'Return Request',
        'final_returned'   => 'Final Returned',
        default            => 'Unknown',
    };
}

//edit yt
public function apiEditEmployeeAssetRequest(Request $request, $id)
{
    
    $user = Auth::guard('employee-api')->user();

    $data = Employee_AssetRequest::findOrFail($id);
    $request->validate([
        'assets' => 'required|array|min:1',
        'assets.*.asset_type_ids' => 'required|exists:asset_type,id',
        'assets.*.quantity' => 'required|integer|min:1',
        'remark' => 'nullable|string|max:1000',
    ]);

    Employee_AssetRequestModification::where('emp_request_id', $data->id)->delete();

    foreach ($request->assets as $asset) {
        Employee_AssetRequestModification::create([
            'emp_request_id'  => $data->id,
            'employee_id'     => $data->employee_id,
            'asset_type_ids'  => $asset['asset_type_ids'],
            'quantity' => json_encode($asset['quantity']),
            'remark'          => $request->remark,
            'status'          => 'Modified',
            'modified_by'     => $user->id,
        ]);
    }

    $data->status = 'Modified';
    $data->modified_by = $user->id;
    $data->save();

    return response()->json([
        'status' => 'success',
        'message' => 'Asset modification saved successfully.'
    ]);
}

//edit we
public function apiAcceptDeclineRequest(Request $request, $id)
{
    $user = Auth::guard('employee-api')->user();

    $request->validate(['status' => 'required|in:approved,decline']);

    $row = Employee_AssetRequest::findOrFail($id);
    $desired = $request->status;

    if (strtolower($user->role) === 'superadmin') {
        if ($desired === 'approved') {
            $row->status = 'admin_confirmed';
            $message = 'Request confirmed by Admin.';
        } else {
            $row->status = 'admin_rejected';
            $message = 'Request rejected by Admin.';
        }
    } elseif (strtolower($user->role) === 'hr' || $user->designation == 6) {
        if ($desired === 'approved') {
            $row->status = 'hr_approved';
            $message = 'Request approved by HR.';
        } else {
            $row->status = 'hr_rejected';
            $message = 'Request rejected by HR.';
        }
    } else {
        return response()->json(['status' => 'error', 'message' => 'Unauthorized.'], 403);
    }

    $row->modified_by = $user->id;
    $row->save();

    return response()->json(['status' => 'success', 'message' => $message]);
}

//sidebar
public function sidebar(Request $request)
{
    $user = Auth::guard('employee-api')->user();

    // Helper to quickly create sidebar items
    $item = function ($title, $route = null, $icon = null, $children = []) {
        return [
            'title'     => $title,
            'route'     => $route,
            'icon'      => $icon,
            'children'  => $children,
        ];
    };

    // Sidebar menu build
    $menu = [];

    $menu[] = $item('Dashboard', '/user/dashboard', 'home');

    $menu[] = $item('Attendence', null, 'clock', [
        $item('Punch (In , Out)', 'attendence/punch-in-out'),
        $item('Attendance Varify', 'attendence/attendance_varify'),
    ]);

    $menu[] = $item('Assets', null, 'box', [
        $item('Assets Request', 'assets/requests'),
        $item('Assets Return', 'assets/return'),
    ]);

    $menu[] = $item('Holidays', null, 'calendar', [
        $item('Holiday Calendar', '/user/holidays/calendar'),
    ]);

    $menu[] = $item('Leaves', null, 'leaf', [
        $item('Compensatory Leave', '/leaves/compensatory_leave'),
        $item('Pending Leaves Request', '/leaves/pending_request'),
    ]);




    // Permission-based extra modules
    if ($user->hasPermission('employees', 'read')) {
        $menu[] = $item('Employees', null, 'users', [
            $item('Designation', 'employees/designation'),
            $item('Employee Type', 'employees/types'),
            $item('Employee Lists', 'employees/list'),
        ]);
    }

    if ($user->hasPermission('attendence', 'read')) {
        $menu[] = $item('Attendence', null, 'clock-manage', [
            $item('Today Attendence', '/attendence/today-records'),
            $item('All Attendence', '/attendence/attendence-list'),
        ]);
    }

    if ($user->hasPermission('department', 'read')) {
        $menu[] = $item('Department', null, 'building', [
            $item('Department', 'department'),
            $item('Portfolio', 'portfolio'),
        ]);
    }

    if ($user->hasPermission('assets', 'read')) {
        $menu[] = $item('Assets', null, 'boxes', [
            $item('Employee Requests', 'asset/employee-requests'),
            $item('Asset Type', 'asset/type'),
            $item('Inventory', 'asset/inventory'),
            $item('Assets Return/Maintenance', 'asset/return_assets_request'),
        ]);
    }

    if ($user->hasPermission('disposal', 'read'))
 {
        $menu[] = $item('Assets Disposed', null, 'trash', [
            $item('Initiate Disposal', '/user/disposal/initiateddisposal'),
            $item('Final Disposed', '/user/disposal/final_disposal'),
        ]);
    }

    if ($user->hasPermission('assets_budget', 'read')) {
        $menu[] = $item('Assets Budget', null, 'wallet', [
            $item('Assets Budget Request', '/assets_budget/budget-request'),
        ]);
     
    }

    // Permissions grouped by resource
    $permissions = $user->permissions()
        ->get()
        ->groupBy('resource')
        ->map(function ($group) {
            return $group->pluck('permission')->unique()->values();
        });

    // Final JSON response
    return response()->json([
        'status' => 'success',
        'employee' => [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'is_team' => $user->is_team,
        ],
        'permissions' => $permissions,
        'menu' => $menu,
    ]);
}
//getmodified
public function getModifiedAssetRequestData($id)
{
    $modifications = Employee_AssetRequestModification::where('emp_request_id', $id)->get();

    $unique = [];

    $data = $modifications->map(function ($item) use (&$unique) {
        // Decode asset_type_ids
        $assetTypeIds = is_array($item->asset_type_ids)
            ? $item->asset_type_ids
            : json_decode($item->asset_type_ids, true);

        // Get asset names by ID
        $assetNames = AssetType::whereIn('id', $assetTypeIds)->pluck('name', 'id');

        // Create a unique key to filter duplicates
        $key = md5(json_encode([
            'types'  => $assetTypeIds,
            'qty'    => $item->quantity,
            'remark' => $item->remark,
        ]));

        if (isset($unique[$key])) {
            return null; // Skip duplicate
        }

        $unique[$key] = true;

        return [
            'id'             => $item->id,
            'emp_request_id' => $item->emp_request_id,
            'employee_id'    => $item->employee_id,
            'asset_types'    => collect($assetTypeIds)->map(function ($id) use ($assetNames) {
                                    return $assetNames[$id] ?? 'Unknown';
                                }),
            'quantity'       => is_array($item->quantity) ? $item->quantity : json_decode($item->quantity, true),
            'remark'         => $item->remark,
        ];
    })->filter()->values();

    return response()->json([
        'status' => 'success',
        'data' => $data
    ]);
}

 // ✅ Added method
    public function getAssignedAssets(Request $request, $id)
    {
        $assets = AssignAsset::with('assetType', 'employee')
            ->where('request_id', $id)
            ->where('status','assigned')
            ->whereNull('acknowledgement')
            ->get()
            ->map(fn($item) => [
                'id' => $item->id,
                'asset_id' => $item->asset_id,
                'asset_type' => ['name'=> optional($item->assetType)->name],
                'employee' => [
                    'first_name' => optional($item->employee)->first_name,
                    'middle_name' => optional($item->employee)->middle_name,
                    'last_name' => optional($item->employee)->last_name,
                ],
                'asset_type_name' => optional($item->assetType)->name ?? '',
                'remarks' => $item->remarks,
                'assign_date' => $item->assign_date,
            ]);

        return response()->json(['success'=>true,'data'=>$assets],200);
    }

//edit
public function getRequestSummary($id)
{
    try {
        $originalRequest = Employee_AssetRequest::find($id);
        if (!$originalRequest) {
            return response()->json(['error' => 'Request not found'], 404);
        }

        $original = [];
        $originalMap = [];

        // Parse asset type IDs and quantity (may be string or array)
        $assetTypeIds = is_array($originalRequest->asset_type_ids)
            ? $originalRequest->asset_type_ids
            : json_decode($originalRequest->asset_type_ids, true);

        $quantities = is_array($originalRequest->quantity)
            ? $originalRequest->quantity
            : json_decode($originalRequest->quantity, true);

        foreach ($assetTypeIds as $index => $typeId) {
            $name = AssetType::find($typeId)?->name ?? 'Unknown';

            $quantity = is_array($quantities)
                ? ($quantities[$index] ?? 1)
                : $originalRequest->quantity;

            $original[] = [
                'asset_type_id' => $typeId,
                'type' => $name,
                'quantity' => $quantity,
            ];
            $originalMap[$name] = $quantity;
        }

        // Modified entries
        $modifications = Employee_AssetRequestModification::where('emp_request_id', $id)->get();
        $modified = [];

        foreach ($modifications as $mod) {
            $modTypeIds = is_array($mod->asset_type_ids)
                ? $mod->asset_type_ids
                : json_decode($mod->asset_type_ids, true);

            // Handle quantity (may be scalar or JSON array)
            $modQuantities = is_array($mod->quantity)
                ? $mod->quantity
                : json_decode($mod->quantity, true);

            foreach ($modTypeIds as $index => $typeId) {
                $name = AssetType::find($typeId)?->name ?? 'Unknown';

                $quantity = is_array($modQuantities)
                    ? ($modQuantities[$index] ?? 1)
                    : $mod->quantity;

                if (!isset($originalMap[$name]) || $originalMap[$name] != $quantity) {
                    $modified[] = [
                        'asset_type_id' => $typeId,
                        'type' => $name,
                        'quantity' => $quantity,
                    ];
                }
            }
        }

        return response()->json([
            'original' => $original,
            'modified' => $modified,
        ]);
    } catch (\Exception $e) {
        \Log::error('Error in getRequestSummary: ' . $e->getMessage());
        return response()->json(['error' => 'Internal server error'], 500);
    }
}


//
    public function getAssetIdsByType($typeId)
{
    // Ensure the asset type exists
    $assetType = \App\Models\AssetType::find($typeId);
    if (!$assetType) {
        return response()->json(['error' => 'Asset type not found.'], 404);
    }

    // Fetch inventories where asset_name (foreign key) == $typeId
    $assets = \App\Models\Inventory::where('asset_name', $typeId)
                ->get(['id', 'asset_id', 'status']);

    // Optional: format status label like "Assigned", "Available"
    $formattedAssets = $assets->map(function ($asset) {
        return [
            'id' => $asset->id,
            'asset_id' => $asset->asset_id,
            'status' => ucfirst($asset->status), // Capitalize for display
            'label' => $asset->asset_id . ' (' . ucfirst($asset->status) . ')'
        ];
    });

    return response()->json($formattedAssets);
}

//edit444
public function assign_asset(Request $request, $id)
{
    // Check request method must be POST
    if (!$request->isMethod('post')) {
        return response()->json(['error' => 'Invalid request method.'], 405);
    }

    // Get logged-in user from 'employee' guard (adjust guard if needed)
    $user = Auth::guard('employee-api')->user();

    // Validate input with custom validator for better JSON response
    $validator = Validator::make($request->all(), [
        'request_id'             => 'required|exists:employee_asset_requests,id',
        'employee_id'            => 'required|exists:employees,id',
        'remarks'                => 'nullable|string',
        'assets'                 => 'required|array|min:1',
        'assets.*.asset_type_id' => 'required|integer|exists:asset_type,id',
        'assets.*.asset_id'      => 'required|string|exists:inventory,asset_id',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'error' => 'Validation error',
            'messages' => $validator->errors()
        ], 422);
    }

    try {
        foreach ($request->input('assets') as $asset) {
            // Find inventory record for the asset_id
            $inventory = Inventory::where('asset_id', $asset['asset_id'])->first();
            if (!$inventory) {
                return response()->json([
                    'error' => 'Asset with ID ' . $asset['asset_id'] . ' not found in inventory.'
                ], 404);
            }

            // Create assigned asset record
            AssignAsset::create([
                'employee_id'   => $request->employee_id,
                'request_id'    => $request->request_id,
                'asset_type_id' => $asset['asset_type_id'],
                'asset_id'      => $asset['asset_id'],
                'remarks'       => $request->remarks,
                'status'        => 'Assigned',
                'assign_date'   => now(),
                'assigned_by'   => $user->id ?? null,
            ]);

            // Update inventory status
            $inventory->update([
                'is_assigned' => 1,
                'status' => 'Assigned',
            ]);
        }

        // Update related assign_asset records status
        AssignAsset::where('request_id', $request->request_id)->update(['status' => 'Assigned']);

        // Update employee asset request status and remark
        Employee_AssetRequest::where('id', $request->request_id)->update([
            'status' => 'Assigned',
            'remark' => $request->remarks,
        ]);

        return response()->json([
            'message' => 'Asset(s) assigned successfully.'
        ], 200);

    } catch (\Exception $e) {
        // Log the error, don't expose sensitive info
        \Log::error('Assign asset error: ' . $e->getMessage());
        return response()->json([
            'error' => 'Failed to assign asset(s). Please try again later.'
        ], 500);
    }
}

//fetchasset_type
public function getAssetTypes(Request $request)
{
    try {
        $assetTypes = AssetType::with('categories')->latest()->get();

        $formatted = $assetTypes->map(function ($item) {
            return [
                'id' => $item->id,
                'name' => $item->name,
                'category' => optional($item->categories)->name ?? 'N/A',
                'depreciation_rate' => $item->depreciation_rate,
                'prefix' => $item->prefix,
                'status' => $item->status === 'Y' ? 'Active' : 'Inactive',
            ];
        });

        return response()->json([
            'status' => 'success',
            'message' => 'Asset types fetched successfully',
            'data' => $formatted
        ], 200);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => $e->getMessage()
        ], 500);
    }
}
//editasset_type
public function apiEditAssetType(Request $request, $id)
{
    try {
        \Log::info('Editing asset type ID: ' . $id);
        \Log::info('Request: ', $request->all());
        \Log::info('Asset Type Edit API Called. ID = ' . $id);

        // Find the asset type
        $assetType = AssetType::findOrFail($id);

        // Validate input
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'status' => 'required|in:Y,N',
            'category' => 'required|exists:asset_category,id',
            'prefix' => 'required|string|max:255|unique:asset_type,prefix,' . $id,
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        // Fetch category to get depreciation rate
        $category = Asset_category::find($request->category);



        // Update the asset type
        $assetType->update([
            'name' => $request->name,
            'status' => $request->status,
            'prefix' => $request->prefix,
            'category' => $request->category,
            'depreciation_rate' => $category?->depreciation_rate ?? $assetType->depreciation_rate,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Asset Type updated successfully.'
        ], 200);

    } catch (\Exception $e) {
        \Log::error('Error in apiEditAssetType: ' . $e->getMessage());
        return response()->json([
            'status' => 'error',
            'message' => 'Something went wrong.',
        ], 500);
    }
}
// delete asset_type
public function deleteAssetType($id)
{
    try {
        \Log::info('Attempting to delete asset type ID: ' . $id);

        // Find the asset type
        $assetType = AssetType::findOrFail($id);

        // Delete it
        $assetType->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Asset type deleted successfully.'
        ], 200);
    } catch (\Exception $e) {
        \Log::error('Error deleting asset type: ' . $e->getMessage());

        return response()->json([
            'status' => 'error',
            'message' => 'Failed to delete asset type.'
        ], 500);
    }
}
//asetstore
public function apiStoreAssetType(Request $request)
{
    try {
        \Log::info('Asset Type Store API Called.');
        \Log::info('Request Data:', $request->all());

        // Validate request
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'prefix' => 'required|unique:asset_type,prefix',
            'category' => 'required|exists:asset_category,id',
            'status' => 'required|in:Y,N',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        // Get depreciation rate from category
        $category = \App\Models\Asset_category::find($request->category);

        // Generate random 10-digit barcode
        $barcode = mt_rand(1000000000, 9999999999);

        // Create asset type
        \App\Models\AssetType::create([
            'name' => $request->name,
            'prefix' => $request->prefix,
            'category' => $request->category,
            'status' => $request->status,
            'depreciation_rate' => $category?->depreciation_rate ?? 0,
            'barcode' => $barcode,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Asset type added successfully!'
        ], 200);

    } catch (\Exception $e) {
        \Log::error('Error in apiStoreAssetType: ' . $e->getMessage());

        return response()->json([
            'status' => 'error',
            'message' => 'Something went wrong. Please try again later.'
        ], 500);
    }
}
//getcategory
public function apiGetAssetCategories(Request $request)
{
    try {
        // Fetch latest asset categories
        $categories = \App\Models\Asset_category::latest()->get();

        // Format response
        $formatted = $categories->map(function ($category) {
            return [
                'id' => $category->id,
                'name' => $category->name,
                'depreciation_rate' => $category->depreciation_rate ?? 0,
                'status' => $category->status === 'Y' ? 'Active' : 'Inactive',
            ];
        });

        return response()->json([
            'status' => 'success',
            'message' => 'Asset categories fetched successfully.',
            'data' => $formatted
        ], 200);
    } catch (\Exception $e) {
        \Log::error('Error fetching asset categories: ' . $e->getMessage());
        return response()->json([
            'status' => 'error',
            'message' => 'Failed to fetch asset categories.',
        ], 500);
    }
}
//editassetcategory
public function apiEditAssetCategory(Request $request, $id)
{
    try {
        \Log::info('Asset Category Edit API Called. ID = ' . $id);
        \Log::info('Request: ', $request->all());

        // Fetch the asset category
        $category = \App\Models\Asset_category::findOrFail($id);

        // Validate request
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'status' => 'required|in:Y,N',
            'depreciation_rate' => 'nullable|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        // Update fields
        $category->name = $request->name;
        $category->status = $request->status;

        if ($request->filled('depreciation_rate')) {
            $category->depreciation_rate = $request->depreciation_rate;

            // Update depreciation rate in related asset types
            \App\Models\AssetType::where('category', $category->id)
                ->update(['concession' => $request->depreciation_rate]);
        }

        $category->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Asset category updated successfully.',
        ], 200);

    } catch (\Exception $e) {
        \Log::error('Error in apiEditAssetCategory: ' . $e->getMessage());

        return response()->json([
            'status' => 'error',
            'message' => 'Something went wrong.',
        ], 500);
    }
}
//assetcategorystore
public function apiStoreAssetCategory(Request $request)
{
    try {
        \Log::info('Asset Category Store API Called.');
        \Log::info('Request Data:', $request->all());

        // Validate the request
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'depreciation_rate' => 'required|numeric|min:0',
            'status' => 'required|in:Y,N',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        // Create the asset category
        \App\Models\Asset_category::create([
            'name' => $request->name,
            'status' => $request->status,
            'depreciation_rate' => $request->depreciation_rate,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Asset category added successfully!'
        ], 200);

    } catch (\Exception $e) {
        \Log::error('Error in apiStoreAssetCategory: ' . $e->getMessage());

        return response()->json([
            'status' => 'error',
            'message' => 'Something went wrong. Please try again later.'
        ], 500);
    }
}
//delete
public function apiDeleteAssetCategory($id)
{
    try {
        \Log::info('Asset Category Delete API Called. ID = ' . $id);

        $category = \App\Models\Asset_category::findOrFail($id);

        // Optionally: You can add checks here to prevent deletion if used elsewhere

        $category->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Asset category deleted successfully.',
        ], 200);

    } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'Asset category not found.',
        ], 404);
    } catch (\Exception $e) {
        \Log::error('Error in apiDeleteAssetCategory: ' . $e->getMessage());

        return response()->json([
            'status' => 'error',
            'message' => 'Failed to delete asset category.',
        ], 500);
    }
}
//asset return maintainance
public function apiSubmitAssetMaintenance(Request $request)
{
    try {
        \Log::info('Asset Maintenance Submit API Called.');
        \Log::info('Request Data:', $request->all());

        $validator = Validator::make($request->all(), [
            'asset_type' => 'required|string|max:255',
            'asset_id' => 'required|string|exists:assets,id', // adjust column if needed
            'issue_description' => 'required|string|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = \Auth::guard('employee-api')->user();
        if (!$user) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized or unauthenticated user.'
            ], 401);
        }

        $maintenance = new \App\Models\AssetMaintenance();
        $maintenance->request_id = 'REQ' . time();
        $maintenance->asset_type = $request->asset_type;
        $maintenance->asset_id = $request->asset_id;
        $maintenance->requested_by = (string) $user->id;
        $maintenance->request_date = \Carbon\Carbon::now();
        $maintenance->issue_description = $request->issue_description;
        $maintenance->status = 'pending';
        $maintenance->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Asset Maintenance request submitted successfully.',
            'data' => [
                'id' => $maintenance->id,
                'asset_id' => $maintenance->asset_id,
                'status' => $maintenance->status,
            ]
        ], 200);

    } catch (\Exception $e) {
        \Log::error('Error in apiSubmitAssetMaintenance: ' . $e->getMessage());

        return response()->json([
            'status' => 'error',
            'message' => $e->getMessage(), // show actual error
        ], 500);
    }
}
//assetreturnmaintainance
public function apiReturnAssetsRequest(Request $request)
{
    $user = Auth::guard('employee-api')->user();

    if (!$user) {
        return response()->json(['error' => 'Unauthorized'], 401);
    }

    try {
        $query = AssignAsset::with(['asset_type', 'employee'])
            ->whereIn('status', ['return_request', 'final_returned'])
            ->latest();

        if ($user->designation != 2) {
            $query->where('employee_id', $user->id);
        }

        $assets = $query->get()->map(function ($row) {
            $status = match ($row->status) {
                'return_request' => 'Return Requested',
                'assigned'       => 'Assigned',
                'returned'       => 'Returned',
                'final_returned' => 'Final Returned',
                default          => ucfirst($row->status ?? '-'),
            };

            $canFinalReturn = !in_array($row->status, ['returned', 'final_returned']);

            return [
                'id' => $row->id,
                'request_id' => $row->request_id,
                'employee_name' => trim(optional($row->employee)->first_name . ' ' .
                                       optional($row->employee)->middle_name . ' ' .
                                       optional($row->employee)->last_name),
                'asset_type' => $row->asset_type->name ?? '-',
                'asset_id' => $row->asset_id ?? '-',
                'status' => $status,
                'raw_status' => $row->status,
                'assigned_date' => $row->assign_date,
                'return_reason' => $row->return_reason ?? '-',
                'returned_at' => $row->returned_at ?? '-',
                'action_available' => $canFinalReturn,
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $assets,
        ]);
    } catch (\Exception $e) {
        \Log::error('Return Assets Request Error: ' . $e->getMessage());
        return response()->json(['error' => 'Internal Server Error'], 500);
    }
}
//main
public function maintenance_assets_request(Request $request)
{
    $user = Auth::guard('employee-api')->user();

    if (!$user) {
        return response()->json(['error' => 'Unauthorized'], 401);
    }

    try {
        $data = AssetMaintenance::with('requester');

        return datatables()->of($data)
            ->addIndexColumn()
            ->addColumn('requested_by', function ($row) {
                if ($row->requester) {
                    $emp = $row->requester;
                    return trim(($emp->first_name ?? '') . ' ' . ($emp->middle_name ?? '') . ' ' . ($emp->last_name ?? ''));
                }
                return 'Unknown';
            })
            ->addColumn('DT_RowId', function ($row) {
                return 'row-maintenance-' . $row->id;
            })
            ->setRowId(function ($row) {
                return 'row-maintenance-' . $row->id;
            })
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
            ->rawColumns(['action']) // Needed if you're returning HTML in the 'action' column
            ->make(true);
    } catch (\Exception $e) {
        \Log::error('Error in maintenance_assets_request: ' . $e->getMessage());
        return response()->json(['error' => 'Internal Server Error'], 500);
    }
}
// ✅ Final Return API
public function submitReturnRequest(Request $request)
{
    $user = Auth::guard('employee-api')->user();

    if (!$user) {
        return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 401);
    }

    try {
        $request->validate([
            'assign_id' => 'required|exists:assign_asset,id',
            'condition' => 'required|string',
            'comments'  => 'nullable|string',
        ]);

        $assign = \App\Models\AssignAsset::findOrFail($request->assign_id);

        // Step 1: Update assign_asset table
        $assign->status = 'final_returned';
        $assign->condition = $request->condition;
        $assign->comments = $request->comments;
        $assign->final_returned_by = $user->id;
        $assign->final_returned_at = now();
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
            'status' => 'success',
            'message' => 'Asset returned successfully!',
            'data' => [
                'id' => $assign->id,
                'status' => $assign->status,
                'return_reason' => $assign->return_reason,
                'returned_at' => $assign->returned_at,
                'action_html' => '<span class="badge bg-secondary">No Action</span>',
            ]
        ]);
    } catch (\Exception $e) {
        \Log::error('submitReturnRequest Error: ' . $e->getMessage());

        return response()->json([
            'status' => 'error',
            'message' => 'Server error: ' . $e->getMessage(),
        ], 500);
    }
}
//getinitiatedisposed
public function apiDisposalRequests(Request $request)
{
    $user = Auth::guard('employee-api')->user();

    try {
        // Allowed statuses
        $statuses = ['requested', 'admin_confirmed', 'admin_rejected', 'Disposed'];

        // Fetch inventory with assetType relation
        $inventories = \App\Models\Inventory::with('assetType')
            ->whereIn('status', $statuses)
            ->latest()
            ->get();

        // Format data
        $data = $inventories->map(function ($row) {
            return [
                'id' => $row->id,
                'asset_id' => $row->asset_id,
                'asset_name' => $row->assetType->name ?? 'N/A',
                'condition_before_disposal' => $row->condition_before_disposal ?? 'N/A',
                'supporting_documents' => $row->supporting_documents
                    ? str_replace('public', '', $row->supporting_documents)
                    : null,
                'status' => $row->status,
                'reason_for_disposal' => $row->reason_for_disposal ?? '-',
                'remarks' => $row->remarks ?? '-',
                'disposal_requested_at' => $row->disposal_requested_at
                    ? \Carbon\Carbon::parse($row->disposal_requested_at)->format('d M Y H:i:s')
                    : 'N/A',
                'final_action' => $row->status === 'admin_confirmed'
                    ? [
                        'label' => 'Final Disposed',
                        'action_url' => url('user/disposal/add_final_disposed/' . $row->id),
                    ]
                    : [
                        'label' => 'No Action',
                        'action_url' => null,
                    ],
            ];
        });

        return response()->json([
            'status' => 'success',
            'message' => 'Disposal requests fetched successfully.',
            'data' => $data,
        ]);
    } catch (\Exception $e) {
        \Log::error('Error in apiDisposalRequests: ' . $e->getMessage());

        return response()->json([
            'status' => 'error',
            'message' => 'Something went wrong while fetching disposal requests.',
        ], 500);
    }
}
//getasset
// ✅ Get Asset IDs by Prefix
public function getAssetIdsByPrefix(Request $request)
{
    try {
        $modelId = $request->input('model_id');

        // Validate model_id
        if (!$modelId || !is_numeric($modelId)) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid model_id provided.'
            ], 400);
        }

        $assetType = \App\Models\AssetType::find($modelId);

        if (!$assetType) {
            return response()->json([
                'status' => false,
                'message' => 'Asset type not found.'
            ], 404);
        }

        $prefix = $assetType->prefix;

        $assets = \App\Models\Inventory::where('asset_id', 'like', 'UT-' . $prefix . '-%')
            ->get(['asset_id', 'status']);

        return response()->json([
            'status' => true,
            'message' => 'Asset IDs loaded successfully!',
            'asset_ids' => $assets
        ], 200);
    } catch (\Exception $e) {
        \Log::error('Error in getAssetIdsByPrefix: ' . $e->getMessage());

        return response()->json([
            'status' => false,
            'message' => 'Server error occurred.'
        ], 500);
    }
}
//submitdisposed
public function apiSubmitDisposalRequest(Request $request)
{
    try {
        \Log::info('Disposal Request API Called.');
        \Log::info('Request Data:', $request->all());

        $user = \Auth::guard('employee-api')->user();
        if (!$user) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized'
            ], 401);
        }

        // Validate request
        $validator = Validator::make($request->all(), [
            'asset_id' => 'required|string|max:255',
            'asset_name' => 'nullable|string|max:255',
            'condition_before_disposal' => 'nullable|string',
            'supporting_documents' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:3048',
            'reason_for_disposal' => 'nullable|string',
            'remarks' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        // Fetch the inventory record
        $inventory = \App\Models\Inventory::where('asset_id', $request->asset_id)->first();

        if (!$inventory) {
            return response()->json([
                'status' => 'error',
                'message' => 'Asset not found in inventory.'
            ], 404);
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

        // Update inventory record
        $inventory->condition_before_disposal = $request->input('condition_before_disposal');
        $inventory->supporting_documents = $filePath;
        $inventory->reason_for_disposal = $request->input('reason_for_disposal');
        $inventory->remarks = $request->input('remarks');
        $inventory->status = 'requested';
        $inventory->disposal_requested_at = now();
        $inventory->timestamps = false; // prevent updated_at change
        $inventory->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Asset disposal request submitted successfully.',
            'data' => [
                'asset_id' => $inventory->asset_id,
                'status' => $inventory->status
            ]
        ], 200);

    } catch (\Exception $e) {
        \Log::error('Error in apiSubmitDisposalRequest: ' . $e->getMessage());

        return response()->json([
            'status' => 'error',
            'message' => 'Server error: ' . $e->getMessage()
        ], 500);
    }
}
//add disposed
public function apiAddFinalDisposed(Request $request, $id = null)
{
    try {
        \Log::info('Final Disposal API Called.');
        \Log::info('Request Data:', $request->all());

        $user = \Auth::guard('employee-api')->user();
        if (!$user) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized'
            ], 401);
        }

        // Validate request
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

        // Fetch or create the inventory row
        // Fetch or create the inventory row
if ($id) {
    $row = \App\Models\Inventory::with('assetType')->find($id);
    if (!$row) {
        return response()->json([
            'status' => 'error',
            'message' => "Inventory row not found for id $id."
        ], 404);
    }
} else {
    $row = new \App\Models\Inventory;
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
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('uploads/supporting_documents', $filename, 'public');
            $row->supporting_documents = $filename;
        }

        // Prevent the updated_at field from being changed
        $row->timestamps = false;

        // Save the row
        $row->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Final Disposal Processed Successfully.',
            'asset_id' => $row->asset_id
        ], 200);

    } catch (\Exception $e) {
        \Log::error('Error in apiAddFinalDisposed: ' . $e->getMessage());

        return response()->json([
            'status' => 'error',
            'message' => 'Server error occurred.'
        ], 500);
    }
}

//fetch the final disposed
// get final disposal list (API)
public function apiGetFinalDisposals(Request $request)
{
    try {
        \Log::info('API - Fetch Final Disposals Called.');

        $user = \Auth::guard('employee-api')->user();
        if (!$user) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized'
            ], 401);
        }

        // Fetch disposals with allowed statuses
        $data = \App\Models\Inventory::whereIn('status', [
            'admin_confirmed',
            'admin_rejected',
            'requested',
            'Disposed'
        ])->latest()->get();

        // Transform for API response
        $disposals = $data->map(function ($row) {
            return [
                'asset_id'            => $row->asset_id,
                'asset_name'          => $row->asset_name,
                'disposal_date'       => $row->disposal_date 
                    ? \Carbon\Carbon::parse($row->disposal_date)->format('d M Y')
                    : null,
                'disposal_method'     => $row->disposal_method,
                'recipient_name'      => $row->recipient_name,
                'recipient_contact'   => $row->recipient_contact,
                'amount_received'     => $row->amount_received,
                'mode_of_transfer'    => $row->mode_of_transfer,
                'supporting_documents'=> $row->supporting_documents 
                    ? str_replace('public', '', $row->supporting_documents)
                    : null,
                'final_remarks'       => $row->final_remarks,
                'status'              => match($row->status) {
                    'requested'       => 'Requested',
                    'under_review'    => 'Under Review',
                    'hr_approved'     => 'Approved',
                    'hr_rejected'     => 'HR Rejected',
                    'admin_confirmed' => 'Approved',
                    'admin_rejected'  => 'Rejected',
                    'Disposed'        => 'Final Disposed',
                    default           => 'Unknown',
                },
                'action'              => 'No Action',
            ];
        });

        return response()->json([
            'status' => 'success',
            'message' => 'Final Disposals Loaded Successfully',
            'data' => $disposals
        ], 200);

    } catch (\Exception $e) {
        \Log::error('Error in apiGetFinalDisposals: ' . $e->getMessage());

        return response()->json([
            'status' => 'error',
            'message' => 'Server error occurred.'
        ], 500);
    }
}













}







    
    










