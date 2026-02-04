<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\CompensatoryLeaveRequest;
use App\Models\Employees;
use App\Models\EmployeetypeModel;
use App\Models\Holiday;
use App\Models\LeaveApplication;
use App\Models\LeaveEntitlement;
use App\Models\LeaveType;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class LeavesController extends Controller
{
    public function compensatoryLeavePage()
    {
        return view('admin.leaves.compensatory_leave');
    }

    // Show only approved/rejected requests for self and reportees (excluding self as reportee)
    public function getApprovedRejectedCompensatoryLeaveRequests(Request $request)
    {
        $user = Auth::guard('employee')->user();

        if (! $user) {
            return response()->json([], 401);
        }

        try {
            $data = CompensatoryLeaveRequest::with(['employee', 'employee.supervisor'])
                ->whereIn('status', ['Approved', 'Rejected'])
                ->where(function ($query) use ($user) {
                    $query->where('employee_id', $user->id)
                        ->orWhereHas('employee', function ($q) use ($user) {
                            $q->where('reporting_supervisor', $user->id)
                                ->where('id', '!=', $user->id);
                        });
                })
                ->orderBy('date', 'desc');

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('employee_id', function ($row) {
                    return optional($row->employee)->first_name ?? 'N/A';
                })
                ->addColumn('status_date', function ($row) {
                    if ($row->status === 'Approved' && $row->approved_at) {
                        return Carbon::parse($row->approved_at)->format('Y-m-d H:i:s');
                    } elseif ($row->status === 'Rejected' && $row->rejected_at) {
                        return Carbon::parse($row->rejected_at)->format('Y-m-d H:i:s');
                    }

                    return 'N/A';
                })
                ->addColumn('reporting_supervisor', function ($row) {
                    $supervisor = optional($row->employee)->supervisor;

                    return optional($supervisor)->first_name ?? 'N/A';
                })
                ->addColumn('action', function () {
                    return '<span class="badge bg-secondary">No Action</span>';
                })
                ->rawColumns(['action'])
                ->make(true);
        } catch (\Exception $e) {
            \Log::error('Error fetching approved/rejected compensatory leave data: '.$e->getMessage());

            return response()->json(['error' => 'Internal Server Error. Please contact support.'], 500);
        }
    }

    public function getPendingCompensatoryLeaveRequests(Request $request)
    {
        $user = Auth::guard('employee')->user();

        if (! $user) {
            return response()->json([], 401);
        }

        try {
            $data = CompensatoryLeaveRequest::with('employee')
                ->where('status', 'Pending')
                ->where(function ($query) use ($user) {
                    $query->where('employee_id', $user->id)
                        ->orWhereHas('employee', function ($q) use ($user) {
                            $q->where('reporting_supervisor', $user->id)
                                ->where('id', '!=', $user->id);
                        });
                })
                ->orderBy('date', 'asc');

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('employee_id', function ($row) {
                    return optional($row->employee)->first_name ?? 'N/A';
                })
                ->addColumn('action', function ($row) {
                    $loggedInUser = Auth::guard('employee')->user();
                    if ($loggedInUser && optional($row->employee)->reporting_supervisor == $loggedInUser->id) {
                        return '
                            <button class="btn btn-sm btn-success" onclick="updateStatus('.$row->id.', \'Approved\')">Approve</button>
                            <button class="btn btn-sm btn-danger" onclick="updateStatus('.$row->id.', \'Rejected\')">Reject</button>
                        ';
                    }

                    return '<span class="badge bg-info">No Action</span>';
                })
                ->rawColumns(['action'])
                ->make(true);
        } catch (\Exception $e) {
            \Log::error('Error fetching pending compensatory leave data: '.$e->getMessage());

            return response()->json(['error' => 'Internal Server Error. Please contact support.'], 500);
        }
    }

    public function storeCompensatoryLeaveRequest(Request $request)
    {
        $user = Auth::guard('employee')->user();

        if (! $user) {
            return response()->json(['success' => false, 'message' => 'Unauthorized.'], 401);
        }

        $validator = Validator::make($request->all(), [
            'date' => 'required|date',
            'check_in' => 'required',
            'check_out' => 'required',
            'duration' => 'required|in:0.5,1.0',
            'reporting_supervisor' => 'required|string|max:255',
            'reason' => 'nullable|string|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $existingRequest = CompensatoryLeaveRequest::where('employee_id', $user->id)
            ->where('date', $request->date)
            ->first();

        if ($existingRequest) {
            return response()->json([
                'success' => false,
                'message' => 'You have already submitted a compensatory leave request for this date.',
                'type' => 'danger',
            ], 409);
        }

        CompensatoryLeaveRequest::create([
            'employee_id' => $user->id,
            'date' => $request->date,
            'check_in' => $request->check_in,
            'check_out' => $request->check_out,
            'duration' => $request->duration,
            'status' => 'Pending',
            'reporting_supervisor' => $request->reporting_supervisor,
            'reason' => $request->reason,
        ]);

        return response()->json(['success' => true, 'message' => 'Leave request submitted successfully.', 'type' => 'success']);
    }

    public function updateCompensatoryLeaveStatus(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:compensatory_leave_requests,id',
            'status' => 'required|in:Approved,Rejected',
        ]);

        $leave = CompensatoryLeaveRequest::find($request->id);
        if (! $leave) {
            return response()->json(['success' => false, 'message' => 'Leave request not found.'], 404);
        }

        $user = Auth::guard('employee')->user();
        if (! $user || optional($leave->employee)->reporting_supervisor != $user->id) {
            return response()->json(['success' => false, 'message' => 'You are not authorized to update this leave request.'], 403);
        }

        $leave->status = $request->status;

        if ($request->status === 'Approved') {
            $leave->approved_at = Carbon::now();
            $leave->rejected_at = null;
            $message = 'Leave request approved successfully.';
            $type = 'success';
        } else {
            $leave->rejected_at = Carbon::now();
            $leave->approved_at = null;
            $message = 'Leave request rejected successfully.';
            $type = 'danger';
        }

        $leave->save();

        return response()->json(['success' => true, 'message' => $message, 'type' => $type]);
    }

    public function fetchAttendance(Request $request)
    {
        $user = Auth::guard('employee')->user();

        if (! $user) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $date = $request->date;

        $attendances = Attendance::where('user_id', $user->id)
            ->whereDate('check_in', $date)
            ->whereNotNull('check_out')
            ->get();

        if ($attendances->isEmpty()) {
            return response()->json(['success' => false, 'message' => 'No attendance found.']);
        }

        $checkIn = $attendances->min('check_in');
        $checkOut = $attendances->max('check_out');

        $checkInTime = Carbon::parse($checkIn);
        $checkOutTime = Carbon::parse($checkOut);

        $workedMinutes = $checkOutTime->diffInMinutes($checkInTime);
        $workedHours = round($workedMinutes / 60, 2);

        $duration = $workedHours >= 5 ? '1.0' : '0.5';

        $supervisorName = 'N/A';
        if ($user->reporting_supervisor) {
            $supervisor = \DB::table('employees')
                ->where('id', $user->reporting_supervisor)
                ->select('first_name')
                ->first();

            if ($supervisor) {
                $supervisorName = $supervisor->first_name;
            }
        }

        return response()->json([
            'success' => true,
            'data' => [
                'check_in' => $checkInTime->format('H:i:s'),
                'check_out' => $checkOutTime->format('H:i:s'),
                'worked_hours' => $workedHours,
                'duration' => $duration,
                'reporting_supervisor' => $supervisorName,
            ],
        ]);
    }

    public function pendingleavesrequest()
    {
        return view('admin.leaves.pending_request');
    }

    public function index(Request $request)
    {
        if ($request->ajax()) {
            // सभी employee types को एक बार में fetch करके name को id के साथ map करें
            $employeeTypes = EmployeetypeModel::pluck('name', 'id')->toArray();

            $data = LeaveType::latest()->get();

            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('applicable_categories', function ($row) use ($employeeTypes) {
                    // यदि applicable_categories खाली है, तो खाली स्ट्रिंग लौटाएं
                    if (empty($row->applicable_categories)) {
                        return '';
                    }

                    // comma-separated IDs को array में बदलें
                    $categoryIds = explode(',', $row->applicable_categories);

                    $categoryNames = [];
                    foreach ($categoryIds as $id) {
                        $id = trim($id); // Whitespace हटाएँ
                        // ID के आधार पर employee name को lookup करें
                        if (isset($employeeTypes[$id])) {
                            $categoryNames[] = $employeeTypes[$id];
                        }
                    }

                    // names को वापस comma-separated string में बदलें
                    return implode(', ', $categoryNames);
                })
                ->addColumn('action', function ($row) {
                    $btn = '<a href="javascript:void(0)" data-id="'.$row->id.'" class="edit-btn btn btn-primary btn-sm me-1">Edit</a>';
                    $btn .= '<a href="javascript:void(0)" data-id="'.$row->id.'" class="delete-btn btn btn-danger btn-sm">Delete</a>';

                    return $btn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        $employeeTypes = EmployeetypeModel::all();

        return view('admin.leaves.leave_type', compact('employeeTypes'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'leave_name' => 'required|string|max:255',
            'short_code' => 'required|string|max:10|unique:leave_types,short_code',
            'expires_annually' => 'nullable|boolean',
            'carry_forward_allowed' => 'nullable|boolean',
            'applicable_categories' => 'required|string', // Corrected validation to string
            'gender_applicability' => 'required|in:All,Male,Female,Others',
            'sandwich_rule_applicable' => 'nullable|boolean',
            'usable_during_notice_period' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = $request->except('applicable_categories');
        $data['expires_annually'] = $request->has('expires_annually');
        $data['carry_forward_allowed'] = $request->has('carry_forward_allowed');
        $data['sandwich_rule_applicable'] = $request->has('sandwich_rule_applicable');
        $data['usable_during_notice_period'] = $request->has('usable_during_notice_period');
        $data['applicable_categories'] = $request->input('applicable_categories'); // Already a comma-separated string

        LeaveType::create($data);

        return response()->json(['status' => 'success', 'message' => 'Leave type added successfully']);
    }

    public function edit($id)
    {
        $leaveType = LeaveType::findOrFail($id);

        return response()->json($leaveType);
    }

    public function update(Request $request, $id)
    {
        $leaveType = LeaveType::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'leave_name' => 'required|string|max:255',
            'short_code' => 'required|string|max:10|unique:leave_types,short_code,'.$id,
            'expires_annually' => 'nullable|boolean',
            'carry_forward_allowed' => 'nullable|boolean',
            'applicable_categories' => 'required|string', // Corrected validation to string
            'gender_applicability' => 'required|in:All,Male,Female,Others',
            'sandwich_rule_applicable' => 'nullable|boolean',
            'usable_during_notice_period' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = $request->except('applicable_categories');
        $data['expires_annually'] = $request->has('expires_annually');
        $data['carry_forward_allowed'] = $request->has('carry_forward_allowed');
        $data['sandwich_rule_applicable'] = $request->has('sandwich_rule_applicable');
        $data['usable_during_notice_period'] = $request->has('usable_during_notice_period');
        $data['applicable_categories'] = $request->input('applicable_categories'); // Already a comma-separated string

        $leaveType->update($data);

        return response()->json(['status' => 'success', 'message' => 'Leave type updated successfully']);
    }

    public function destroy($id)
    {
        $leaveType = LeaveType::findOrFail($id);
        $leaveType->delete();

        return response()->json(['status' => 'success', 'message' => 'Leave type deleted successfully']);
    }

    public function leave_entitlement(Request $request)
    {
        if ($request->ajax()) {
            $data = LeaveEntitlement::with('leaveType')->select('leave_entitlements.*');

            return DataTables::eloquent($data)
                ->addIndexColumn()
                ->addColumn('max_carry_forward_days', function ($row) {
                    return is_null($row->max_carry_forward_days)
                        ? '<span class="badge bg-danger">No CF Days</span>'
                        : '<span class="badge bg-success">'.$row->max_carry_forward_days.' Days</span>';
                })
                ->addColumn('action', function ($row) {
                    return '<button class="btn btn-sm btn-info edit-btn" data-id="'.$row->id.'">Edit</button>
                <button class="btn btn-sm btn-danger delete-btn" data-id="'.$row->id.'">Delete</button>';
                })
                ->rawColumns(['action', 'max_carry_forward_days']) // 👈 important for HTML rendering
                ->make(true);
        }

        $leaveTypes = LeaveType::all();
        $employeeTypes = EmployeeTypeModel::all();

        return view('admin.leaves.leave_entitlement', compact('leaveTypes', 'employeeTypes'));
    }

    public function store_leave_entitlement(Request $request)
    {
        $data = $request->validate([
            'leave_type_id' => 'required',
            'employee_category' => 'required',
            'tenure_band' => 'required',
            'annual_entitlement' => 'required|numeric',
            'max_carry_forward_days' => 'nullable|numeric',
        ]);

        // If max_carry_forward_days is missing or empty, set it to null
        if (! $request->has('max_carry_forward_days') || $request->max_carry_forward_days === '') {
            $data['max_carry_forward_days'] = null;
        }

        LeaveEntitlement::updateOrCreate(
            ['id' => $request->id],
            $data
        );

        return response()->json([
            'status' => 'success',
            'message' => 'Leave entitlement saved successfully',
        ]);
    }

    public function edit_leave_entitlement($id)
    {
        $entitlement = LeaveEntitlement::with('leaveType')->findOrFail($id);

        return response()->json($entitlement);
    }

    public function delete_leave_entitlement($id)
    {
        $entitlement = LeaveEntitlement::findOrFail($id);
        $entitlement->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Leave entitlement deleted successfully',
        ]);
    }

    public function getCarryForwardStatus($id)
    {
        $leaveType = LeaveType::find($id);

        if (! $leaveType) {
            return response()->json(['carry_forward_allowed' => 0]);
        }

        return response()->json(['carry_forward_allowed' => $leaveType->carry_forward_allowed]);
    }

public function viewtable()
{
    // Get the currently logged-in employee
    $user = Auth::guard('employee')->user();
    
    // Check if the logged-in employee is a supervisor (either reporting or secondary supervisor)
    $isSupervisor = Employees::where('reporting_supervisor', $user->id)
        ->orWhere('secondary_supervisor', $user->id)
        ->exists();

    // Collect the current employee data
    $employees = collect([$user]);

    // Get all leave types
    $leaveTypes = LeaveType::all();

    // Pass the employee, leave types, and supervisor check to the view
    return view('admin.leaves.leave_applications', compact('employees', 'leaveTypes', 'isSupervisor'));
}

    public function data()
    {
        $userId = Auth::guard('employee')->id();
        $query = LeaveApplication::with(['employee', 'leaveType'])->where('employee_id', $userId);

        return DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('employee_id', function (LeaveApplication $application) {
                return $application->employee->first_name ?? 'N/A';
            })
            ->addColumn('leave_type_id', function (LeaveApplication $application) {
                return $application->leaveType->leave_name ?? 'N/A';
            })
            ->addColumn('status_badge', function ($row) {
                $status = $row->status;
                if ($status === 'Approved') {
                    return '<span class="badge bg-success">Approved</span>';
                } elseif ($status === 'Rejected') {
                    return '<span class="badge bg-danger">Rejected</span>';
                } else {
                    return '<span class="badge bg-warning">Pending</span>';
                }
            })
            ->addColumn('action', function ($row) {
                if ($row->status === 'Pending') {
                    $btn = '<a href="javascript:void(0)" data-id="'.$row->id.'" class="edit-btn btn btn-sm btn-info text-white">Edit</a> ';
                    $btn .= '<a href="javascript:void(0)" data-id="'.$row->id.'" class="delete-btn btn btn-sm btn-danger">Delete</a>';

                    return $btn;
                } else {
                    return '<span class="badge bg-secondary">No Action</span>';
                }
            })

            ->rawColumns(['action', 'status_badge'])
            ->make(true);
    }

    public function storedata(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'employee_id' => 'required|exists:employees,id',
            'leave_type_id' => 'required|exists:leave_types,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'day_type' => 'required|in:full,half',
            'days_requested' => 'required|numeric|min:0.5',
            'half_day_type' => 'required_if:day_type,half',
            'reason' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'errors' => $validator->errors()], 422);
        }

        $employee = Employees::find($request->employee_id);
        $leaveType = LeaveType::find($request->leave_type_id);

        if (! $leaveType || ! $employee) {
            return response()->json(['status' => 'error', 'message' => 'Employee or Leave Type not found.'], 404);
        }

        $applicableCategories = explode(',', $leaveType->applicable_categories);
        if (! in_array($employee->employee_type, $applicableCategories)) {
            return response()->json([
                'status' => 'error',
                'message' => 'This leave type is not applicable for your employee type.',
            ], 403);
        }

        $startDate = Carbon::parse($request->start_date);
        $endDate = Carbon::parse($request->end_date);

        $daysRequested = $request->days_requested;

        LeaveApplication::create([
            'employee_id' => $request->employee_id,
            'leave_type_id' => $request->leave_type_id,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'day_type' => $request->day_type,
            'half_day_type' => $request->day_type === 'half' ? $request->half_day_type : null,
            'days_requested' => $daysRequested,
            'reason' => $request->reason,
            'status' => 'Pending',
        ]);

        return response()->json(['status' => 'success', 'message' => 'Leave Application submitted successfully.']);
    }

    protected function calculateDaysWithoutSandwichRule(Carbon $startDate, Carbon $endDate)
    {
        return $startDate->diffInDays($endDate) + 1;
    }

    protected function calculateDaysWithSandwichRule(Carbon $startDate, Carbon $endDate)
    {
        $days = 0;
        $tempDate = clone $startDate;

        while ($tempDate->lte($endDate)) {
            if ($this->isWorkingDay($tempDate)) {
                $days++;
            }
            $tempDate->addDay();
        }

        $beforeDate = clone $startDate;
        while ($this->isNonWorkingDay($beforeDate->subDay())) {
            $days++;
        }

        $afterDate = clone $endDate;
        while ($this->isNonWorkingDay($afterDate->addDay())) {
            $days++;
        }

        return $days;
    }

    protected function isWorkingDay(Carbon $date)
    {
        if ($date->dayOfWeek === Carbon::SUNDAY) {
            return false;
        }

        if ($date->dayOfWeek === Carbon::SATURDAY) {
            $weekOfMonth = floor(($date->day - 1) / 7) + 1;
            if ($weekOfMonth == 2 || $weekOfMonth == 4) {
                return false;
            }
        }

        if (Holiday::whereDate('date', $date->toDateString())->exists()) {
            return false;
        }

        return true;
    }

    protected function isNonWorkingDay(Carbon $date)
    {
        return ! $this->isWorkingDay($date);
    }

    public function editdata($id)
    {
        $application = LeaveApplication::with(['employee', 'leaveType'])->findOrFail($id);

        return response()->json($application);
    }

    private function calculateHalfDayWorkingDays(Carbon $start, Carbon $end)
    {
        $workingDays = 0;
        $temp = $start->copy();

        while ($temp->lte($end)) {

            $day = $temp->dayOfWeek; // 0 = Sunday
            $week = ceil($temp->day / 7);

            if ($day === 0) { // Sunday
                $temp->addDay();

                continue;
            }

            if ($day === 6 && $week === 4) { // 4th Saturday
                $temp->addDay();

                continue;
            }

            if (Holiday::whereDate('date', $temp->toDateString())->exists()) {
                $temp->addDay();

                continue;
            }

            $workingDays++;
            $temp->addDay();
        }

        return $workingDays * 0.5;
    }

    public function updatedata(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'employee_id' => 'required|exists:employees,id',
            'leave_type_id' => 'required|exists:leave_types,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'day_type' => 'required|in:full,half',
            'days_requested' => 'required|numeric|min:0.5',
            'half_day_type' => 'required_if:day_type,half',
            'reason' => 'required|string',
            'status' => 'required|in:Pending,Approved,Rejected',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'errors' => $validator->errors()], 422);
        }

        $employee = Employees::find($request->employee_id);
        $leaveType = LeaveType::find($request->leave_type_id);

        if (! $leaveType || ! $employee) {
            return response()->json(['status' => 'error', 'message' => 'Employee or Leave Type not found.'], 404);
        }

        $applicableCategories = explode(',', $leaveType->applicable_categories);
        if (! in_array($employee->employee_type, $applicableCategories)) {
            return response()->json([
                'status' => 'error',
                'message' => 'This leave type is not applicable for this employee type.',
            ], 403);
        }

        $startDate = Carbon::parse($request->start_date);
        $endDate = Carbon::parse($request->end_date);

        $daysRequested = $request->days_requested;

        $application = LeaveApplication::findOrFail($id);
        $application->update([
            'employee_id' => $request->employee_id,
            'leave_type_id' => $request->leave_type_id,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'day_type' => $request->day_type,
            'half_day_type' => $request->day_type === 'half' ? $request->half_day_type : null,
            'days_requested' => $daysRequested,
            'reason' => $request->reason,
            'status' => $request->status,
        ]);

        return response()->json(['status' => 'success', 'message' => 'Leave Application updated successfully.']);
    }

    public function destroydata($id)
    {
        $application = LeaveApplication::findOrFail($id);
        $application->delete();

        return response()->json(['status' => 'success', 'message' => 'Leave Application deleted successfully.']);
    }

    public function getLeaveTypeDetails($id)
    {
        $leaveType = LeaveType::findOrFail($id);

        return response()->json($leaveType);
    }

    public function leave_application_request(Request $request)
    {
        $userId = Auth::guard('employee')->id();

        if ($request->ajax()) {
            $userId = Auth::guard('employee')->id();

            $user = Auth::user(); // superadmin (web guard)

            $data = LeaveApplication::with(['employee', 'leaveType']);

            if (! Auth::guard('employee')->check()) {
                // ✅ Superadmin → NO FILTER
            } else {
                // ✅ Employee supervisor → filter
                $userId = Auth::guard('employee')->id();

                $data->whereHas('employee', function ($q) use ($userId) {
                    $q->where('reporting_supervisor', $userId)
                        ->orWhere('secondary_supervisor', $userId);
                });
            }

            return Datatables::of($data)
                ->addIndexColumn()
                ->addColumn('employee_name', function ($row) {
                    // Employee के first_name, middle_name और last_name को मिलाकर पूरा नाम बनाएं
                    $fullName = $row->employee->first_name;
                    if ($row->employee->middle_name) {
                        $fullName .= ' '.$row->employee->middle_name;
                    }
                    $fullName .= ' '.$row->employee->last_name;

                    return $fullName;
                })
                ->addColumn('leave_type_name', function ($row) {
                    // LeaveType रिलेशनशिप से leave_name प्राप्त करें
                    return $row->leaveType->leave_name;
                })
                ->addColumn('status_badge', function ($row) {
                    $status = $row->status;
                    if ($status === 'Approved') {
                        return '<span class="badge bg-success">Approved</span>';
                    } elseif ($status === 'Rejected') {
                        return '<span class="badge bg-danger">Rejected</span>';
                    } else {
                        return '<span class="badge bg-warning">Pending</span>';
                    }
                })
                ->addColumn('action', function ($row) {

                    if ($row->status === 'Pending') {
                        return '
            <button class="btn btn-success btn-sm approve-btn me-2" data-id="'.$row->id.'">
                <i class="fas fa-check"></i> Approve
            </button>
            <button class="btn btn-danger btn-sm reject-btn" data-id="'.$row->id.'">
                <i class="fas fa-times"></i> Reject
            </button>
        ';
                    }

                    return '<span class="badge bg-secondary">No Action</span>';
                })

                ->rawColumns(['employee_name', 'leave_type_name', 'status_badge', 'action'])
                ->make(true);
        }

        return view('admin.leaves.leave_application_request');
    }


    public function approve_leave($id)
    {

        $leaveApplication = LeaveApplication::with('employee')->findOrFail($id);

        // ❌ Superadmin cannot approve
        if (! Auth::guard('employee')->check()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Only supervisors can approve leaves.',
            ], 403);
        }

        $user = Auth::guard('employee')->user();

        $isSupervisor = $leaveApplication->employee->reporting_supervisor == $user->id
            || $leaveApplication->employee->secondary_supervisor == $user->id;

        if (! $isSupervisor) {
            return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 403);
        }

        if ($leaveApplication->status === 'Pending') {
            $leaveApplication->status = 'Approved';
            $leaveApplication->approval_details = 'Approved by Supervisor ('.$user->id.')';
            $leaveApplication->save();
        }

        return response()->json(['status' => 'success']);
    }

    public function reject_leave($id)
    {

        $leaveApplication = LeaveApplication::with('employee')->findOrFail($id);

        // ❌ Superadmin cannot reject
        // Only employee guard can approve
        if (! Auth::guard('employee')->check()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Only supervisors can reject leaves.',
            ], 403);
        }

        $user = Auth::guard('employee')->user();

        $isSupervisor = $leaveApplication->employee->reporting_supervisor == $user->id
            || $leaveApplication->employee->secondary_supervisor == $user->id;

        if (! $isSupervisor) {
            return response()->json(['status' => 'error', 'message' => 'Unauthorized'], 403);
        }

        if ($leaveApplication->status === 'Pending') {
            $leaveApplication->status = 'Rejected';
            $leaveApplication->approval_details = 'Rejected by Supervisor ('.$user->id.')';
            $leaveApplication->save();

            return response()->json(['status' => 'success']);
        }

        return response()->json(['status' => 'error', 'message' => 'Leave not pending']);
    }

    public function viewBalanceTable()
    {
        $userId = Auth::guard('employee')->id();

        return view('admin.leaves.leave_balances');
    }

    public function fetchLeaveBalance(Request $request)
    {
        // Retrieve the currently authenticated employee.
        $userId = Auth::guard('employee')->id();
        $employee = Employees::find($userId);

        if (! $employee) {
            return response()->json(['error' => 'Employee not found.'], 404);
        }

        // ✅ Employee type name fetch from employee_type table
        $employeeType = DB::table('employee_type')
            ->where('id', $employee->employee_type)
            ->value('name');  // sirf name uthayega

        // Get joining date to calculate tenure.
        $joiningDate = Carbon::parse($employee->joining_date);
        $now = Carbon::now();
        $tenureInYears = $joiningDate->diffInYears($now);

        $tenureBand = ($tenureInYears < 3) ? '<3 years' : '≥3 years';

        // Fetch entitlements based on employee_type (category) and tenure band.
        $entitlements = DB::table('leave_entitlements')
            ->join('leave_types', 'leave_entitlements.leave_type_id', '=', 'leave_types.id')
            ->where('leave_entitlements.employee_category', $employee->employee_type) // id se match
            ->where('leave_entitlements.tenure_band', $tenureBand)
            ->get();

        $leaveData = [];

        foreach ($entitlements as $entitlement) {
            $usedLeave = DB::table('leave_applications')
                ->where('employee_id', $employee->id)
                ->where('leave_type_id', $entitlement->leave_type_id)
                ->where('status', 'Approved')
                ->sum('days_requested');

            $carriedForward = 0;
            if ($entitlement->carry_forward_allowed) {
                $carriedForward = $entitlement->max_carry_forward_days ?? 0;
            }

            $balance = $entitlement->annual_entitlement + $carriedForward - $usedLeave;

            $leaveData[] = [
                'leave_name' => $entitlement->leave_name,
                'annual_entitlement' => round($entitlement->annual_entitlement, 2),
                'used' => round($usedLeave, 2),
                'carried_forward' => round($carriedForward, 2),
                'balance' => round($balance, 2),
                'employee_category' => $employeeType, // 👈 ab yaha name aayega
            ];
        }

        return response()->json(['data' => $leaveData]);
    }
}
