<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Employees;
use Carbon\Carbon;
use Illuminate\Http\Request; // Assuming your Employees model is named 'Employee'
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables; // Import Auth facade

class AttendenceController extends Controller
{
    public function todayrecords(Request $request)
    {
        // Get the currently logged-in user's ID
        $loggedInUserId = Auth::id();

        $isSecondarySupervisor = Employees::where('secondary_supervisor', $loggedInUserId)->exists();

        if ($request->ajax()) {
            $query = Attendance::with('employee')->whereDate('check_in', Carbon::today());

            // Apply filters
            if (isset($request->employee) && ! empty($request->employee)) {
                $query->where('user_id', $request->employee);
            }

            if ($request->status) {
                $query->where('status', $request->status);
            }

            $data = $query->latest()->get();

            return DataTables::of($data)
                ->addColumn('user_id', function ($row) {
                    return $row->employee
                        ? $row->employee->first_name.' '.$row->employee->middle_name.' '.$row->employee->last_name
                        : 'N/A';
                })
                ->addColumn('check_in', function ($row) {
                    return $row->check_in ? Carbon::parse($row->check_in)->format('d-m-Y H:i:s A') : 'N/A';
                })
                ->addColumn('check_out', function ($row) {
                    return $row->check_out ? Carbon::parse($row->check_out)->format('d-m-Y H:i:s A') : 'Present';
                })
                ->addColumn('time', function ($row) {
                    if (! $row->check_in) {
                        return 'N/A';
                    }
                    $checkInTime = Carbon::parse($row->check_in);
                    $checkOutTime = $row->check_out ? Carbon::parse($row->check_out) : now();
                    $diff = $checkInTime->diff($checkOutTime);

                    return sprintf('%02d Hours %02d Minutes %02d Seconds', $diff->h, $diff->i, $diff->s);
                })
                ->addColumn('remark', function ($row) {
                    return $row->remark ?? 'N/A';
                })
                ->addColumn('status', function ($row) {
                    switch ($row->status) {
                        case 'full_day':
                            return '<span class="badge bg-success text-white d-inline-flex align-items-center badge-xs"><i class="ti ti-point-filled me-1"></i>Full Day</span>';
                        case 'half_day':
                            return '<span class="badge bg-warning text-white d-inline-flex align-items-center badge-xs"><i class="ti ti-point-filled me-1"></i>Half Day</span>';
                        case 'absent':
                            return '<span class="badge bg-danger text-white d-inline-flex align-items-center badge-xs"><i class="ti ti-point-filled me-1"></i>Absent</span>';
                        default:
                            return '<span class="badge bg-secondary text-white d-inline-flex align-items-center badge-xs"><i class="ti ti-point-filled me-1"></i>Pending</span>';
                    }
                })
                ->addColumn('action', function ($row) use ($isSecondarySupervisor) {
                    // Only show action buttons if the logged-in user is a secondary supervisor
                    // and the status is not 'absent' (as per your original logic)
                    if ($isSecondarySupervisor && $row->status != 'absent') {
                        $html = '<div class="action-buttons">';
                        $html .= '<button class="btn btn-sm btn-success update-status-btn" data-id="'.$row->id.'" data-status="full_day">Full Day</button>';
                        $html .= '<button class="btn btn-sm btn-warning update-status-btn" data-id="'.$row->id.'" data-status="half_day">Half Day</button>';
                        $html .= '</div>';

                        return $html;
                    }

                    return '<span class="badge bg-primary text-white">No Action</span>';
                })
                ->rawColumns(['status', 'action'])
                ->make(true);
        }

        // Pass the secondary supervisor status to the view
        return view('admin.attendence.today', compact('isSecondarySupervisor'));
    }

    public function attendencelist(Request $request)
    {
        $loggedInUserId = Auth::id();

        $isSecondarySupervisor = Employees::where('secondary_supervisor', $loggedInUserId)->exists();

        if ($request->ajax()) {
            $query = Attendance::with('employee');

            if ($request->employee) {
                $query->where('user_id', $request->employee);
            }

            if ($request->status) {
                $query->where('status', $request->status);
            }

            if ($request->date_range) {
                $dates = explode(' - ', $request->date_range);
                $startDate = Carbon::createFromFormat('d/m/Y', trim($dates[0]))->startOfDay();
                $endDate = Carbon::createFromFormat('d/m/Y', trim($dates[1]))->endOfDay();

                $query->whereBetween('check_in', [$startDate, $endDate]);
            }

            $data = $query->latest('check_in')->get();

            return DataTables::of($data)
                ->addColumn('user_id', function ($row) {
                    return $row->employee
                        ? $row->employee->first_name.' '.$row->employee->middle_name.' '.$row->employee->last_name
                        : 'N/A';
                })
                ->addColumn('check_in', function ($row) {
                    return $row->check_in ? Carbon::parse($row->check_in)->format('d-m-Y H:i:s A') : 'N/A';
                })
                ->addColumn('check_out', function ($row) {
                    return $row->check_out ? Carbon::parse($row->check_out)->format('d-m-Y H:i:s A') : 'Pending Checkout';
                })
                ->addColumn('time', function ($row) {
                    if (! $row->check_in) {
                        return 'N/A';
                    }
                    $checkInTime = Carbon::parse($row->check_in);
                    $checkOutTime = $row->check_out ? Carbon::parse($row->check_out) : now();
                    $diff = $checkInTime->diff($checkOutTime);

                    return sprintf('%02d Hours %02d Minutes %02d Seconds', $diff->h, $diff->i, $diff->s);
                })
                ->addColumn('remark', function ($row) {
                    return $row->remark ?? 'N/A';
                })
                ->addColumn('status', function ($row) {
                    $approvedByName = '';

                    // Check if approved_by exists and fetch employee name
                    if (! empty($row->approved_by)) {
                        $approver = \App\Models\Employees::find($row->approved_by);
                        if ($approver) {
                            $approvedByName = ' (Approved by '.trim($approver->first_name.' '.$approver->middle_name.' '.$approver->last_name).')';
                        }
                    }

                    switch ($row->status) {
                        case 'full_day':
                            return '<span class="badge bg-success text-white">Full Day'.$approvedByName.'</span>';
                        case 'half_day':
                            return '<span class="badge bg-warning text-white">Half Day'.$approvedByName.'</span>';
                        case 'absent':
                            return '<span class="badge bg-danger text-white">Absent'.$approvedByName.'</span>';
                        default:
                            return '<span class="badge bg-secondary text-white">Pending</span>';
                    }
                })
                ->addColumn('action', function ($row) use ($isSecondarySupervisor) {
                    if ($isSecondarySupervisor && $row->status != 'absent') {
                        $html = '<div class="action-buttons">';
                        $html .= '<button class="btn btn-sm btn-success update-status-btn" data-id="'.$row->id.'" data-status="full_day">Full Day</button>';
                        $html .= '<button class="btn btn-sm btn-warning update-status-btn" data-id="'.$row->id.'" data-status="half_day">Half Day</button>';
                        $html .= '</div>';

                        return $html;
                    }

                    return '<span class="badge bg-primary text-white">No Action</span>';
                })
                ->rawColumns(['status', 'action'])
                ->make(true);
        }

        return view('admin.attendence.attendencelist', compact('isSecondarySupervisor'));
    }

    public function attendance_varify(Request $request)
    {
        // $loggedInUserId = Auth::id();

        $loggedInUserId = Auth::guard('employee')->id();
        // dd($loggedInUserId);
        // Step 1: Get employee IDs where secondary_supervisor is the logged-in user
        $employeeIds = Employees::where('secondary_supervisor', $loggedInUserId)->pluck('id')->toArray();

        // Determine if the logged-in user is a secondary supervisor for any employee
        $isSecondarySupervisor = ! empty($employeeIds);

        if ($request->ajax()) {
            $query = Attendance::with('employee');

            // Apply filter if the logged-in user is a secondary supervisor
            if ($isSecondarySupervisor) {
                $query->whereIn('user_id', $employeeIds);
            } else {
                return DataTables::of([])->make(true);
            }

            // Filter by Employee
            if ($request->filled('employee')) {
                $query->where('user_id', $request->employee);
            }

            // Filter by Status
            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

            // Filter by Date Range
            if ($request->filled('date_range')) {
                $dates = explode(' - ', $request->date_range);
                if (count($dates) === 2) {
                    try {
                        $startDate = Carbon::createFromFormat('d/m/Y', trim($dates[0]))->startOfDay();
                        $endDate = Carbon::createFromFormat('d/m/Y', trim($dates[1]))->endOfDay();
                        $query->whereBetween('check_in', [$startDate, $endDate]);
                    } catch (\Exception $e) {
                        Log::error('Invalid date range format in attendance_varify: '.$request->date_range.' Error: '.$e->getMessage());
                    }
                }
            }

            $data = $query->latest('check_in')->get();

            return DataTables::of($data)
                ->addColumn('user_id', function ($row) {
                    return $row->employee
                        ? $row->employee->first_name.' '.$row->employee->middle_name.' '.$row->employee->last_name
                        : 'N/A';
                })
                ->addColumn('id', function ($row) {
                    return $row->id;
                })
                ->addColumn('check_in', function ($row) {
                    return $row->check_in ? Carbon::parse($row->check_in)->format('d-m-Y H:i:s A') : 'N/A';
                })
                ->addColumn('check_out', function ($row) {
                    return $row->check_out ? Carbon::parse($row->check_out)->format('d-m-Y H:i:s A') : 'Pending Checkout';
                })
                ->addColumn('time', function ($row) {
                    if (! $row->check_in) {
                        return 'N/A';
                    }
                    $checkInTime = Carbon::parse($row->check_in);
                    $checkOutTime = $row->check_out ? Carbon::parse($row->check_out) : Carbon::now();
                    $diff = $checkInTime->diff($checkOutTime);

                    return sprintf('%02d Hours %02d Minutes %02d Seconds', $diff->h, $diff->i, $diff->s);
                })
                ->addColumn('remark', function ($row) {
                    return $row->remark ?? 'N/A';
                })
                ->addColumn('status', function ($row) {
                    $approvedByName = '';

                    // Check if approved_by exists and fetch employee name
                    if (! empty($row->approved_by)) {
                        $approver = \App\Models\Employees::find($row->approved_by);
                        if ($approver) {
                            $approvedByName = ' (Approved by '.trim($approver->first_name.' '.$approver->middle_name.' '.$approver->last_name).')';
                        }
                    }

                    switch ($row->status) {
                        case 'full_day':
                            return '<span class="badge bg-success text-white">Full Day'.$approvedByName.'</span>';
                        case 'half_day':
                            return '<span class="badge bg-warning text-white">Half Day'.$approvedByName.'</span>';
                        case 'absent':
                            return '<span class="badge bg-danger text-white">Absent'.$approvedByName.'</span>';
                        default:
                            return '<span class="badge bg-secondary text-white">Pending</span>';
                    }
                })

                ->addColumn('action', function ($row) use ($isSecondarySupervisor) {
                    // Use the $isSecondarySupervisor determined in the controller for rendering action buttons
                    if ($isSecondarySupervisor) {
                        $html = '<div class="action-buttons">';
                        if ($row->status === 'pending') {
                            $html .= '<button class="btn btn-sm btn-success update-status-btn" data-id="'.$row->id.'" data-status="full_day">Full Day</button>';
                            $html .= '<button class="btn btn-sm btn-warning update-status-btn" data-id="'.$row->id.'" data-status="half_day">Half Day</button>';
                            $html .= '<button class="btn btn-sm btn-danger update-status-btn" data-id="'.$row->id.'" data-status="absent">Absent</button>';
                        } elseif ($row->status !== 'absent') {
                            $html .= '<button class="btn btn-sm btn-danger update-status-btn" data-id="'.$row->id.'" data-status="absent">Absent</button>';
                        } else {
                            $html .= '<span class="badge bg-primary text-white">No Action</span>';
                        }
                        $html .= '</div>';

                        return $html;
                    }

                    return '<span class="badge bg-primary text-white">No Action</span>';
                })
                ->rawColumns(['status', 'action'])
                ->make(true);
        }

        // Pass isSecondarySupervisor to the view for conditional rendering of elements
        return view('employee.attendence.attendance_varify', compact('isSecondarySupervisor'));
    }

    public function submitManualTime(Request $request)
    {
        $request->validate([
            'attendance_id' => 'required|exists:attendances,id',
            'check_in' => 'nullable|date_format:H:i:s',
            'check_out' => 'nullable|date_format:H:i:s',
        ]);

        try {
            $attendance = Attendance::findOrFail($request->attendance_id);

            // Extract date from check_in if it exists, else from check_out
            if ($attendance->check_in) {
                $baseDate = (new \DateTime($attendance->check_in))->format('Y-m-d');
            } elseif ($attendance->check_out) {
                $baseDate = (new \DateTime($attendance->check_out))->format('Y-m-d');
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Unable to determine attendance date. Check-in or Check-out must already exist.',
                ], 422);
            }

            $checkIn = $request->check_in;
            $checkOut = $request->check_out;

            if (! $checkIn && ! $checkOut) {
                return response()->json([
                    'success' => false,
                    'message' => 'Check-In or Check-Out is required.',
                ], 422);
            }

            if ($checkIn && $checkOut) {
                $checkInDateTime = new \DateTime("$baseDate $checkIn");
                $checkOutDateTime = new \DateTime("$baseDate $checkOut");

                // If check-out before check-in, assume overnight and add 1 day
                if ($checkOutDateTime < $checkInDateTime) {
                    $checkOutDateTime->modify('+1 day');
                }

                $diff = $checkInDateTime->diff($checkOutDateTime);
                $totalHours = $diff->h + ($diff->i / 60);

                if ($totalHours >= 6) {
                    $attendanceStatus = 'full_day';
                } else {
                    $attendanceStatus = 'half_day';
                }

                $attendance->check_in = $checkInDateTime->format('Y-m-d H:i:s');
                $attendance->check_out = $checkOutDateTime->format('Y-m-d H:i:s');
                $attendance->status = $attendanceStatus;

            } elseif ($checkOut) {
                // Only check_out being updated, check_in must exist
                if (! $attendance->check_in) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Check-In time not found for calculating duration.',
                    ], 422);
                }

                $checkInDateTime = new \DateTime($attendance->check_in);
                $checkOutDateTime = new \DateTime("$baseDate $checkOut");

                if ($checkOutDateTime < $checkInDateTime) {
                    $checkOutDateTime->modify('+1 day');
                }

                $diff = $checkInDateTime->diff($checkOutDateTime);
                $totalHours = $diff->h + ($diff->i / 60);

                if ($totalHours >= 6) {
                    $attendanceStatus = 'full_day';
                } else {
                    $attendanceStatus = 'half_day';
                }

                $attendance->check_out = $checkOutDateTime->format('Y-m-d H:i:s');
                $attendance->status = $attendanceStatus;
            } elseif ($checkIn) {
                // Only check-in being updated, keep existing check-out
                $checkInDateTime = new \DateTime("$baseDate $checkIn");
                $attendance->check_in = $checkInDateTime->format('Y-m-d H:i:s');
                // Optional: recalculate status if check_out also exists
            }

            // Update approval
            $loggedInUserId = Auth::guard('employee')->id();
            if ($loggedInUserId) {
                $attendance->approved_by = $loggedInUserId;
            }

            $attendance->save();

            return response()->json([
                'success' => true,
                'message' => 'Manual time updated successfully.',
                'display_status' => $attendance->status,
            ]);

        } catch (\Exception $e) {
            \Log::error('Manual Time Update Error: '.$e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Server error, failed to update manual time.',
            ], 500);
        }
    }

    public function updateStatus(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:attendances,id',
            'status' => 'required|in:full_day,half_day,absent',
        ]);

        try {
            $attendance = Attendance::findOrFail($request->id);
            $attendance->status = $request->status;
            $attendance->save();

            return response()->json(['success' => true, 'message' => 'Attendance status updated successfully!']);
        } catch (\Exception $e) {
            Log::error('Error updating attendance status: '.$e->getMessage());

            return response()->json(['success' => false, 'message' => 'Failed to update attendance status.'], 500);
        }
    }
}
