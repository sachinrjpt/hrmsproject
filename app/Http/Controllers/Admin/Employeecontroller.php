<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EmployeePermission;
use App\Models\Employees;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class Employeecontroller extends Controller
{
    public function employees(Request $request)
    {
        if ($request->ajax()) {
            $query = Employees::latest();

            // Apply designation filter
            if ($request->designation) {
                $query->where('designation', $request->designation);
            }

            // Apply status filter
            if ($request->status) {
                $query->where('status', $request->status);
            }

            $data = $query->get();

            return DataTables::of($data)
                ->addColumn('profile_image', function ($row) {
                    return '<img src="'.asset($row->profile_image ?: 'images/employees.png').'" alt="Profile Image" class="rounded-circle" width="40" height="40">';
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
                            <a href="/employees/updateemployee/'.$row->id.'" class="me-2 edit-employee">
                                <i class="ti ti-edit"></i>
                            </a>
                            <a href="#" onclick="setDeleteId('.$row->id.')" class="delete-employee" data-id="'.$row->id.'" data-bs-toggle="modal" data-bs-target="#delete_modal">
                                <i class="ti ti-trash"></i>
                            </a>

                             <a href="/employees/view/'.$row->id.'"  class="delete-employee">
                                <i class="ti ti-eye"></i>
                            </a>
                            
                        </div>
                    ';
                })
                ->rawColumns(['profile_image', 'status', 'action'])
                ->make(true);
        }

        $data['total_employee'] = Employees::count();
        $data['active_employee'] = Employees::where('status', 'Y')->count();
        $data['inactive_employee'] = Employees::where('status', 'N')->count();
        $data['today_joiner'] = Employees::whereDate('created_at', now()->toDateString())->count();

        return view('admin.employees.index', $data);
    }

    // public function viewemployee($id)
    // {
    //     $row = Employees::with('designations')->with('portfolios')->with('emp_type')->with('immed_supervisor')->with('adi_supervisor')->findorfail($id);

    //     return view('admin.employees.view', compact('row'));

    // }
    
    public function viewemployee($id)
    {
       // $row = Employees::with('designations')->with('portfolios')->with('emp_type')->with('immed_supervisor')->with('adi_supervisor')->findorfail($id);

    $row = Employees::with([
    'designations',
    'portfolios',
    'emp_type',
    'immed_supervisor',
    'adi_supervisor',
    'primaryReportees',
    'secondaryReportees'
    ])->findOrFail($id);

return view('admin.employees.view', compact('row'));

      // return view('admin.employees.view', compact('row'));
   
    }


    public function employeeProfile($id)
{
    $row = Employees::with([
        'designations',
        'portfolios',
        'emp_type',
        'immed_supervisor',
        'adi_supervisor',
        'primaryReportees',
        'secondaryReportees'
    ])->findOrFail($id);

    // EmployeeController.php
return view('employee.profile', compact('row'));
}

    public function deleteemployee($id)
    {
        $employee = Employees::findOrFail($id);

        // Delete the profile image if it exists
        if ($employee->profile_image && file_exists(public_path($employee->profile_image))) {
            unlink(public_path($employee->profile_image));
        }

        // Delete the employee record
        $employee->delete();

        return redirect()->back()->with('success', 'Employee deleted successfully');
    }

    public function storeemployee(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'mobile' => 'required|numeric|digits:10|unique:employees,phone',
            'email' => 'required|email|unique:employees,email',
            'profile_image' => 'nullable|image|mimes:jpg,jpeg,png|max:4096', // Max 4MB
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // **Generate Employee ID**
        $lastEmployee = Employees::latest('id')->first(); // Get last employee by ID
        $newIdNumber = $lastEmployee ? $lastEmployee->id + 1 : 1; // Increment last ID
        $employeeId = str_pad($newIdNumber, 6, '0', STR_PAD_LEFT); // Convert to 6-digit format

        // **Upload Profile Image**
        $imagePath = null;
        if ($request->hasFile('profile_image')) {
            $imageName = time().'.'.$request->profile_image->extension();
            $request->profile_image->move(public_path('uploads/employees'), $imageName);
            $imagePath = 'uploads/employees/'.$imageName;
        }

        // **Insert Employee**
        Employees::create([
            'employee_id' => $employeeId, // Save generated Employee ID
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'phone' => $request->mobile,
            'email' => $request->email,
            'profile_image' => $imagePath,
        ]);

        return response()->json(['success' => true, 'message' => 'Employee added successfully', 'employee_id' => $employeeId]);
    }

    public function updateemployee(Request $request, $id)
    {
        // Employee + permissions load karo
        $row = Employees::with('permissions')->findOrFail($id);

        // permissions ko easy lookup map banao
        $permissionMap = $row->permissions
            ->mapWithKeys(function ($p) {
                return ["{$p->resource}_{$p->permission}" => true];
            })
            ->toArray();

        return view('admin.employees.edit', compact('row', 'permissionMap'));
    }

    // public function updateemployepost(Request $request,$id){
    //     $row = Employees::findorfail($id);
    //     return response()->json([
    //         'status' => 'success',
    //         'message' => 'Employee details updated successfully!',
    //     ]);
    // }

    public function assignPermissions(Request $request, $employeeId = null)
    {
        // If employee_id is passed (update case), use it
        // Else fallback to employee_name (add case)
        $employee = $employeeId
            ? Employees::find($employeeId)
            : Employees::find($request->employee_name);

        if (! $employee) {
            return redirect()->back()->with('error', 'Employee not found.');
        }

        $permissions = $request->input('permissions', []);

        $existingPermissions = EmployeePermission::where('employee_id', $employee->id)
            ->get()
            ->keyBy(function ($item) {
                return "{$item->resource}_{$item->permission}";
            });

        $allResources = ['employees', 'attendence', 'department', 'assets', 'disposal', 'assets_budget'];
        $allActions = ['read', 'write', 'update', 'delete'];

        foreach ($allResources as $resource) {
            foreach ($allActions as $action) {

                $key = "{$resource}_{$action}";

                if (isset($permissions[$resource][$action]) && $permissions[$resource][$action] == 1) {

                    if (! $existingPermissions->has($key)) {
                        EmployeePermission::create([
                            'employee_id' => $employee->id,
                            'resource' => $resource,
                            'permission' => $action,
                        ]);
                    }

                } else {
                    if ($existingPermissions->has($key)) {
                        $existingPermissions->get($key)->delete();
                    }
                }
            }
        }

        $employee->is_team = $request->is_team == 'Y' ? 'Y' : 'N';
        $employee->save();

        return true; // 👈 important (for reuse)
    }

    public function updateemployepost(Request $request, $id)
    {

        // echo "<pre>";

        // print_r($request->all());
        // die;

        $employee = Employees::findOrFail($id);

        // Validate Request Data
        $request->validate([
            'profile_image' => 'nullable|image|mimes:jpg,jpeg,png|max:4048',
            'address_proof' => 'nullable|mimes:jpg,jpeg,png,pdf|max:4048', // Only PDF
            'policy' => 'nullable',
            'agent' => 'nullable',
            'ipdata' => 'nullable',
            'apdata' => 'nullable',
        ]);

        // Handle Profile Image Upload
        if ($request->hasFile('profile_image')) {
            if ($employee->profile_image && file_exists(public_path($employee->profile_image))) {
                unlink(public_path($employee->profile_image));
            }

            $imageName = time().'.'.$request->profile_image->extension();
            $request->profile_image->move(public_path('uploads/employees'), $imageName);
            $employee->profile_image = 'uploads/employees/'.$imageName;
        }

        // Handle Address Proof Upload
        if ($request->hasFile('address_proof')) {
            if ($employee->address_proof && file_exists(public_path($employee->address_proof))) {
                unlink(public_path($employee->address_proof));
            }

            $pdfName = time().'.'.$request->address_proof->extension();
            $request->address_proof->move(public_path('uploads/employees/documents'), $pdfName);
            $employee->address_proof = 'uploads/employees/documents/'.$pdfName;
        }

        // Convert JSON Fields
        $employee->policy = json_encode($request->policy);
        $employee->agent = json_encode($request->agent);
        $employee->ipdata = json_encode($request->ipdata);
        $employee->apdata = json_encode($request->apdata);

        // Update Other Fields
        $fields = [
            'first_name', 'last_name', 'middle_name', 'phone', 'email',  'emergency_contact',
            'country', 'state', 'district', 'zip_code', 'attendance_time', 'employee_type',
            'account_number', 'bank_name', 'ifsc_code', 'branch_address', 'account_holder_name',
            'account_type', 'salaryType', 'probation_start_date', 'probation_end_date', 'start_date', 'end_date',
            'monthly_consultancy', 'increment', 'staff_loan_installment', 'tds_deduction',
            'immediate_supervisor', 'additional_supervisor', 'pf_account_no', 'basic_pay',
            'special_allowance', 'hra', 'conveyance_allowance', 'medical_allowance',
            'total_pay', 'deductions', 'employees_provident_fund', 'professional_tax',
            'income_tax', 'employers_contribution', 'employers_provident_fund', 'gratuity',
            'cost_to_organization', 'portfolio', 'designation', 'project_affiliation',
            'hire_date', 'joining_date', 'exit_date', 'tenure_of_work', 'leaving_reason',
            'volunt_termination', 'reporting_to', 'reporting_supervisor', 'branch', 'secondary_supervisor', 'hr', 'mediclaim_policy',
            'next_of_kin', 'no_of_adult_dependants', 'minor_dependants', 'minor_dependants', 'uan_no', 'qualification',
            'majorsubject', 'dob', 'gender', 'status', 'marital_status', 'social_category',
            'name_pan', 'pan_no', 'name_aadhar', 'aadhar_no', 'permanent_address',
            'present_address', 'blood_group', 'religion', 'work_permit',
            'emergency_contact_person', 'emergency_contact_relationship', 'emergency_contact_number',
        ];

        // Hash Password if Provided
        if ($request->filled('password')) {
            $employee->password = Hash::make($request->password);
        }

        if ($request->exit_date === null || $request->exit_date === '') {
            $employee->exit_date = null;
        }

        foreach ($fields as $field) {
            if ($request->has($field)) {
                $employee->$field = $request->$field;
            }
        }

        // Save Updated Data
        $employee->save();

        $this->assignPermissions($request, $employee->id);

        return response()->json([
            'status' => 'success',
            'message' => 'Employee updated successfully!',
            'profile_image' => asset($employee->profile_image),
            'address_proof' => asset($employee->address_proof),
        ]);
    }
}
