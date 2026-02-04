@extends('layout.admin')
@section('content')

@section('css')
<style>
     .wizard-steps {
        margin-bottom: 20px;
    display: flex;
    flex-wrap: wrap;
    gap: 9px;
}
        .step {
            width: max-content;
    text-align: center;
    border-radius: 0px;
    background-color: #000000;
    color: white;
    font-weight: bold;
    cursor: pointer;
    padding: 10px 10px;
        }
        .step.active {
            background-color: #f26522;
        }
        .wizard-content {
            display: none;
        }
        .wizard-content.active {
            display: block;
        }
</style>
@endsection

@section('js') <!-- JavaScript -->

<script src="{{ url('') }}/assets/employees.js"></script>

<script>
$(document).ready(function () {
    let currentStep = 0;
    const totalSteps = $(".wizard-content").length;

    function showStep(index) {
        $(".wizard-content").removeClass("active");
        $(".step").removeClass("active");

        $(".wizard-content").eq(index).addClass("active");
        $(".step").eq(index).addClass("active");

        $("#prevBtn").toggle(index > 0);
        $("#nextBtn").toggle(index < totalSteps - 1);
        $("#submitBtn").toggleClass("d-none", index < totalSteps - 1);
    }

    $("#nextBtn").on("click", function () {
        if (currentStep < totalSteps - 1) {
            currentStep++;
            showStep(currentStep);
        }
    });

    $("#prevBtn").on("click", function () {
        if (currentStep > 0) {
            currentStep--;
            showStep(currentStep);
        }
    });

    $(".step").on("click", function () {
        currentStep = $(this).data("step");
        showStep(currentStep);
    });
});


$(document).ready(function () {
    $("#wizardForm").on("submit", function (e) {
        e.preventDefault();
        
        let formData = new FormData(this); // Use FormData to handle file uploads
        let employeeId = "{{ $row->id }}"; // Ensure this variable is correctly passed

        // Append CSRF token (Important for Laravel)
        formData.append('_token', $('meta[name="csrf-token"]').attr('content'));

        $.ajax({
            url: "/employees/updateemployepost/" + employeeId, // Update route
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            beforeSend: function () {
                $("#submitBtn").prop("disabled", true).text("Updating...");
            },
            success: function (response) {
                if (response.status === "success") { // Check Laravel response status
                    Swal.fire("Success!", response.message, "success");

                    $("#wizardForm")[0].reset();
                    $("#output").attr("src", "/images/employees.png"); // Reset image preview
                    $("#submitBtn").attr("disabled", false).text("Submit");
                } else {
                    Swal.fire("Error!", "Something went wrong!", "error");
                }
            },
            error: function (xhr) {
                $("#submitBtn").prop("disabled", false).text("Submit");

                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    $(".text-danger").text(""); // Clear previous errors

                    $.each(errors, function (key, value) {
                        $("." + key + "_error").text(value[0]); // Show error messages
                    });
                } else {
                    Swal.fire("Error!", "Something went wrong!", "error");
                }
            }
        });
    });

    // Function to preview uploaded image
    function loadFile(event) {
        var output = document.getElementById('output');
        output.src = URL.createObjectURL(event.target.files[0]);
        output.onload = function () {
            URL.revokeObjectURL(output.src);
        };
    }
    // Bind the function to the file input change event
    $("#picture").on("change", loadFile);
});

$(document).ready(function() {
    $('#salaryType').change(function() {
        let type = $(this).val();
        $('.consultant-fields, .permanent-fields').addClass("d-none"); // Hide all

        if (type == 'consultant') {
            $('.consultant-fields').removeClass("d-none"); // Show consultant fields
        } else if (type == 'permanent') {
            $('.permanent-fields').removeClass("d-none"); // Show permanent fields
        }
    });

    //// Function to calculate and display tenure
    //function calculateTenure() {
    //    let joiningDate = $('#joining_date').val();
    //    if (joiningDate) {
    //        let startDate = new Date(joiningDate);
    //        let today = new Date();
    //        let timeDifference = today.getTime() - startDate.getTime();
    //        let dayDifference = Math.floor(timeDifference / (1000 * 3600 * 24));
    //        $('#tenure_of_work').val(dayDifference + ' days');
    //    } else {
    //        $('#tenure_of_work').val('');
    //    }
    //}

    //// Bind the function to the joining date input change event
    //$('#joining_date').on('change', calculateTenure);
    //// Also, call it on page load if a value is already present
    //calculateTenure();
});



function convertDaysToYMD(totalDays) {
    if (totalDays === "" || isNaN(totalDays)) {
        return "N/A";
    }
    
    let years = Math.floor(totalDays / 365);
    let months = Math.floor((totalDays % 365) / 30);
    let days = (totalDays % 365) % 30;

    let result = [];
    if (years > 0) result.push(`${years} years`);
    if (months > 0) result.push(`${months} months`);
    if (days > 0) result.push(`${days} days`);

    return result.join(' ');
}

window.onload = function() {
    const inputField = document.getElementById('tenure_of_work');
    if (inputField) {
        // " days" को हटाकर सिर्फ नंबर लें
        const totalDaysString = inputField.value.replace(' days', '');
        const totalDays = parseInt(totalDaysString);

        if (!isNaN(totalDays)) {
            inputField.value = convertDaysToYMD(totalDays);
        } else {
            inputField.value = "N/A";
        }
    }
};
</script>
@endsection

	<!-- Page Wrapper -->
    <div class="page-wrapper">
        <div class="content">

            <!-- Breadcrumb -->
            <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
                <div class="my-auto mb-2">
                    <h2 class="mb-1">Update Employee</h2>
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item">
                                Update Employee
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">Employee</li>
                        </ol>
                    </nav>
                </div>
                <div class="d-flex my-xl-auto right-content align-items-center flex-wrap ">
                    <div class="mb-2">
                        <a href="#" data-bs-toggle="modal" data-bs-target="#add_employee" class="btn btn-primary d-flex align-items-center"><i class="ti ti-circle-plus me-2"></i>Update</a>
                    </div>
                    <div class="head-icons ms-2">
                        <a href="javascript:void(0);" class="" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="Collapse" id="collapse-header">
                            <i class="ti ti-chevrons-up"></i>
                        </a>
                    </div>
                </div>
            </div>
            <!-- /Breadcrumb -->
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between flex-wrap row-gap-3">
                    <h5>{{ $row->first_name }} {{ $row->last_name }}</h5>
                   
                </div>
                <div class="card-body p-0">
                    <div class="">
                        <div class="p-3">
                            <!-- Wizard Steps -->
                            <div class="wizard-steps">
                                <div class="step active" data-step="0">Basic Info</div>
                                <div class="step" data-step="1">Bank Info</div>
                                <div class="step" data-step="2">Salary Information</div>
                                <div class="step" data-step="3">Positional Information</div>
                                <div class="step" data-step="4">Personal Information</div>
                                <div class="step" data-step="5">Biographical Information</div>
                                <div class="step" data-step="6">Emergency Contact</div>
                                <div class="step" data-step="7">Accident Policy</div>
                                <div class="step" data-step="8">Login Info</div>
                            </div>
                    
                            <!-- Form Content -->
                            <form id="wizardForm">
                                <div class="wizard-content active">
                                    {{-- --basic_info --}}
                                   <div class="row">
                                    <div class="col-12 mb-3">
                                        <h4>Basic Information</h4>
                                    </div>

                                    <div class="col-sm-6 col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">First Name <span class="text-danger"> *</span></label>
                                            <input type="text" class="form-control" name="first_name" value="{{ $row->first_name ?? "" }}">
                                            <span class="text-danger first_name_error"></span>
                                        </div>									
                                    </div>


                                    <div class="col-sm-6 col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Middle Name</label>
                                            <input type="text" class="form-control" name="middle_name" value="{{ $row->middle_name ?? "" }}">
                                            <span class="text-danger middle_name_error"></span>
                                        </div>									
                                    </div>
                                    <div class="col-sm-6 col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Last Name</label>
                                            <input type="text" class="form-control" value="{{ $row->last_name ?? "" }}" name="last_name">
                                            <span class="text-danger last_name_error"></span>
                                        </div>									
                                    </div>

                                    <div class="col-sm-6 col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Email Address<span class="text-danger"> *</span></label>
                                            <input type="email" value="{{ $row->email ?? "" }}" class="form-control" name="email">
                                            <span class="text-danger email_error"></span>
                                        </div>									
                                    </div>

                        
                                    <div class="col-sm-6 col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Mobile Number <span class="text-danger"> *</span></label>
                                            <input type="number" value="{{ $row->phone ?? "" }}" class="form-control" name="mobile">
                                            <span class="text-danger mobile_error"></span>
                                        </div>									
                                    </div>


                                    <div class="col-sm-6 col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Emergency Contact<span class="text-danger"> *</span></label>
                                            <input type="number" class="form-control" name="emergency_contact" value="{{ $row->emergency_contact ?? '' }}">
                                            <span class="text-danger emergency_contact_error"></span>
                                        </div>									
                                    </div>
                                   
                                   
                                    <div class="col-sm-6 col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Country<span class="text-danger"> *</span></label>
                                            <select id="countryDropdown" name="country" class="form-control">
    <option value="">Select Country</option>
    <option value="India" {{ ($row->country ?? '') == 'India' ? 'selected' : '' }}>India</option>
    <option value="USA" {{ ($row->country ?? '') == 'USA' ? 'selected' : '' }}>USA</option>
    <option value="UK" {{ ($row->country ?? '') == 'UK' ? 'selected' : '' }}>UK</option>
</select>
                                            <span class="text-danger country_error"></span>
                                        </div>									
                                    </div>


                                    <div class="col-sm-6 col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">State<span class="text-danger"> *</span></label>
                                            <input type="text" class="form-control" name="state" value="{{ $row->state ?? '' }}">
                                            <span class="text-danger state_error"></span>
                                        </div>									
                                    </div>


                                    <div class="col-sm-6 col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">District<span class="text-danger"> *</span></label>
                                            <input type="text" class="form-control" name="district" value="{{ $row->district ?? '' }}">
                                            <span class="text-danger district_error"></span>
                                        </div>									
                                    </div>
                                    
                                    
                                    <div class="col-sm-6 col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Zip Code<span class="text-danger"> *</span></label>
                                            <input type="number" class="form-control" name="zip_code" value="{{ $row->zip_code ?? '' }}">
                                            <span class="text-danger zip_code_error"></span>
                                        </div>									
                                    </div>
                        

                                    <div class="col-sm-6 col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Office Time<span class="text-danger"> *</span></label>
                                            <select name="attendance_time" class="js-example-basic-single select2">
                                                <option value="Support office" {{ $row->attendance_time == 'Support office' ? 'selected' : '' }}>
                                                    Support office
                                                </option>
                                                <option value="General Timing(10:00 - 18:30)" {{ $row->attendance_time == 'General Timing(10:00 - 18:30)' ? 'selected' : '' }}>
                                                    General Timing(10:00 - 18:30)
                                                </option>
                                            </select>
                                            
                                            <span class="text-danger attendance_time_error"></span>
                                        </div>									
                                    </div>

                                    <div class="col-sm-6 col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Employee Type<span class="text-danger"> *</span></label>
                                            <select  name="employee_type" class="js-example-basic-single select2">
                                                    @foreach (App\Models\EmployeetypeModel::where('status', 'Y')->latest()->get() as $key => $value)
                                                        <option value="{{ $value->id }}" {{ $row->employee_type == $value->id ? 'selected' : '' }}>
                                                            {{ $value->name }}
                                                        </option>
                                                    @endforeach
                                            </select>
                                            <span class="text-danger attendance_time_error"></span>
                                        </div>									
                                    </div>

                                  

                                   </div>
                                </div>
                                <div class="wizard-content">
                                   {{-- bank_info --}}

                                   <div class="row">
                                    <div class="col-12 mb-3">
                                        <h4>Bank Information</h4>
                                    </div>

                                    <div class="col-sm-6 col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Account Number <span class="text-danger"> *</span></label>
                                            <input type="number" class="form-control" name="account_number" value="{{ $row->account_number ?? "" }}">
                                            <span class="text-danger account_number_error"></span>
                                        </div>									
                                    </div>


                                    
                                    <div class="col-sm-6 col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Bank Name <span class="text-danger"> *</span></label>
                                            <input type="text" class="form-control" name="bank_name" value="{{ $row->bank_name ?? "" }}">
                                            <span class="text-danger bank_name_error"></span>
                                        </div>									
                                    </div>
                                    <div class="col-sm-6 col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">IFSC Code <span class="text-danger"> *</span></label>
                                            <input type="text" class="form-control" name="ifsc_code" value="{{ $row->ifsc_code ?? "" }}">
                                            <span class="text-danger ifsc_code_error"></span>
                                        </div>									
                                    </div>
                                    <div class="col-sm-6 col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Branch Address<span class="text-danger"> *</span></label>
                                            <input type="text" class="form-control" name="branch_address" value="{{ $row->branch_address ?? "" }}">
                                            <span class="text-danger branch_address_error"></span>
                                        </div>									
                                    </div>
                                    <div class="col-sm-6 col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Account Holder's Name<span class="text-danger"> *</span></label>
                                            <input type="text" class="form-control" name="account_holder_name" value="{{ $row->account_holder_name ?? "" }}">
                                            <span class="text-danger account_holder_name_error"></span>
                                        </div>									
                                    </div>

                                    <div class="col-sm-6 col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Type of Account<span class="text-danger"> *</span></label>
                                            <select  name="account_type" class="js-example-basic-single select2">
                                                <option value="Savings" {{ ($row->account_type ?? '') == 'Savings' ? 'selected' : '' }}>Savings</option>
                                                <option value="Current" {{ ($row->account_type ?? '') == 'Current' ? 'selected' : '' }}>Current</option>

                                            </select>
                                            <span class="text-danger account_type_error"></span>
                                        </div>									
                                    </div>
                                   </div>

                                </div>
                                <div class="wizard-content">
                                {{-- Salary Information    --}}


                                <div class="row">
                                    <div class="col-12 mb-3">
                                        <h4>Salary Information</h4>
                                    </div>


                                    
                                    <div class="col-sm-6 col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Salary Type<span class="text-danger">*</span></label>
                                            <select  name="salaryType" id="salaryType" class="form-select">
                                                <option value="">Select</option>
                                                <option value="consultant" {{ ($row->salaryType ?? '') == 'consultant' ? 'selected' : '' }}>FOR CONSULTANTS</option>
                                                <option value="permanent" {{ ($row->salaryType ?? '') == 'permanent' ? 'selected' : '' }}>FOR PERMANENT</option>
                                            
                                            </select>
                                            <span class="text-danger account_type_error"></span>
                                        </div>									
                                    </div>


                                    
                                    <div class="col-sm-6 col-md-4">
                                        <div class="mb-3 h-100">
                                            <label class="form-label">Probation Start Date (Only for those on Probation)*</label>
                                            <input type="date" class="form-control" name="probation_start_date" value="{{ $row->probation_start_date ?? '' }}">
                                            <span class="text-danger probation_start_date_error"></span>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-md-4">
                                        <div class="mb-3 h-100">
                                            <label class="form-label">Probation End Date (Only for those on Probation)*</label>
                                            <input type="date" class="form-control" name="probation_end_date" value="{{ $row->probation_end_date ?? '' }}">
                                            <span class="text-danger probation_end_date_error"></span>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-md-4">
                                        <div class="mb-3 h-100">
                                            <label class="form-label">Start Date*</label>
                                            <input type="date" class="form-control" name="start_date" value="{{ $row->start_date ?? '' }}">
                                            <span class="text-danger start_date_error"></span>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-md-4">
                                        <div class="mb-3 h-100">
                                            <label class="form-label">End Date</label>
                                            <input type="date" class="form-control" name="end_date" value="{{ $row->end_date ?? '' }}">
                                            <span class="text-danger end_date_error"></span>
                                        </div>
                                    </div>
                                    
                                    <div class="col-sm-6 col-md-4">
                                        <div class="mb-3 h-100">
                                            <label class="form-label">Monthly Consultancy (INR)</label>
                                            <input type="number" class="form-control" name="monthly_consultancy" value="{{ $row->monthly_consultancy ?? '' }}">
                                            <span class="text-danger monthly_consultancy_error"></span>
                                        </div>
                                    </div>
                                    
                                    <div class="col-sm-6 col-md-4">
                                        <div class="mb-3 h-100">
                                            <label class="form-label">Increment (INR)</label>
                                            <input type="number" class="form-control" name="increment" value="{{ $row->increment ?? '' }}">
                                            <span class="text-danger increment_error"></span>
                                        </div>
                                    </div>
                                    
                                    <div class="col-sm-6 col-md-4">
                                        <div class="mb-3 h-100">
                                            <label class="form-label">Staff Loan Installment</label>
                                            <input type="number" class="form-control" name="staff_loan_installment" value="{{ $row->staff_loan_installment ?? '' }}">
                                            <span class="text-danger staff_loan_installment_error"></span>
                                        </div>
                                    </div>

                                    <div class="col-sm-6 col-md-4 consultant-fields @if($row->salaryType == "consultant") @else d-none @endif ">
                                            <div class="mb-3">
                                                <label class="form-label">TDS Deduction (INR)</label>
                                                <input type="number" class="form-control" name="tds_deduction" value="{{ $row->tds_deduction ?? '' }}">
                                                <span class="text-danger tds_deduction_error"></span>
                                            </div>
                                        </div>


                                    <div class="permanent-fields @if($row->salaryType == "permanent") @else d-none @endif row">
                                        <div class="col-sm-6 col-md-4">
                                            <div class="mb-3 h-100">
                                                <label class="form-label">Immediate Supervisor *</label>
                                                <select name="immediate_supervisor" class="js-example-basic-single select2">
                                                    <option value="">Select One</option>
                                                    @foreach (App\Models\Employees::where('status', 'Y')->latest()->get() as $value)
                                                        <option value="{{ $value->id }}" {{ ($row->immediate_supervisor ?? '') == $value->id ? 'selected' : '' }}>
                                                            {{ $value->first_name }} {{ $value->middle_name }} {{ $value->last_name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <span class="text-danger immediate_supervisor_error"></span>
                                            </div>
                                        </div>
                                        
                                        <div class="col-sm-6 col-md-4">
                                            <div class="mb-3 h-100">
                                                <label class="form-label">Additional Supervisor *</label>
                                                <select name="additional_supervisor" class="js-example-basic-single select2">
                                                    <option value="">Select One</option>
                                                    @foreach (App\Models\Employees::where('status', 'Y')->latest()->get() as $value)
                                                        <option value="{{ $value->id }}" {{ ($row->additional_supervisor ?? '') == $value->id ? 'selected' : '' }}>
                                                            {{ $value->first_name }} {{ $value->middle_name }} {{ $value->last_name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <span class="text-danger additional_supervisor_error"></span>
                                            </div>
                                        </div>
                                        <div class="col-sm-6 col-md-4">
                                            <div class="mb-3 h-100">
                                                <label class="form-label">UAN No.</label>
                                                <input type="text" class="form-control" name="uan_no" value="{{ $row->uan_no ?? '' }}">
                                                <span class="text-danger uan_no_error"></span>
                                            </div>
                                        </div>
                                        
                                        <div class="col-sm-6 col-md-4">
                                            <div class="mb-3 h-100">
                                                <label class="form-label">PF Account No.</label>
                                                <input type="text" class="form-control" name="pf_account_no" value="{{ $row->pf_account_no ?? '' }}">
                                                <span class="text-danger pf_account_no_error"></span>
                                            </div>
                                        </div>
                                        
                                        <div class="col-sm-6 col-md-4">
                                            <div class="mb-3 h-100">
                                                <label class="form-label">Basic Pay</label>
                                                <input type="text" class="form-control" name="basic_pay" value="{{ $row->basic_pay ?? '' }}">
                                                <span class="text-danger basic_pay_error"></span>
                                            </div>
                                        </div>
                                        
                                        <div class="col-sm-6 col-md-4">
                                            <div class="mb-3 h-100">
                                                <label class="form-label">Special Allowance</label>
                                                <input type="text" class="form-control" name="special_allowance" value="{{ $row->special_allowance ?? '' }}">
                                                <span class="text-danger special_allowance_error"></span>
                                            </div>
                                        </div>
                                        
                                        <div class="col-sm-6 col-md-4">
                                            <div class="mb-3 h-100">
                                                <label class="form-label">HRA</label>
                                                <input type="text" class="form-control" name="hra" value="{{ $row->hra ?? '' }}">
                                                <span class="text-danger hra_error"></span>
                                            </div>
                                        </div>
                                        <div class="col-sm-6 col-md-4">
                                            <div class="mb-3 h-100">
                                                <label class="form-label">Conveyance Allowance</label>
                                                <input type="text" class="form-control" name="conveyance_allowance" value="{{ $row->conveyance_allowance ?? '' }}">
                                                <span class="text-danger conveyance_allowance_error"></span>
                                            </div>
                                        </div>
                                        
                                        <div class="col-sm-6 col-md-4">
                                            <div class="mb-3 h-100">
                                                <label class="form-label">Medical Allowance</label>
                                                <input type="text" class="form-control" name="medical_allowance" value="{{ $row->medical_allowance ?? '' }}">
                                                <span class="text-danger medical_allowance_error"></span>
                                            </div>
                                        </div>
                                        
                                        <div class="col-sm-6 col-md-4">
                                            <div class="mb-3 h-100">
                                                <label class="form-label">Total Pay</label>
                                                <input type="text" class="form-control" name="total_pay" value="{{ $row->total_pay ?? '' }}">
                                                <span class="text-danger total_pay_error"></span>
                                            </div>
                                        </div>
                                        
                                        <div class="col-sm-6 col-md-4">
                                            <div class="mb-3 h-100">
                                                <label class="form-label">Deductions</label>
                                                <input type="text" class="form-control" name="deductions" value="{{ $row->deductions ?? '' }}">
                                                <span class="text-danger deductions_error"></span>
                                            </div>
                                        </div>
                                        
                                        <div class="col-sm-6 col-md-4">
                                            <div class="mb-3 h-100">
                                                <label class="form-label">Employees Provident Fund</label>
                                                <input type="text" class="form-control" name="employees_provident_fund" value="{{ $row->employees_provident_fund ?? '' }}">
                                                <span class="text-danger employees_provident_fund_error"></span>
                                            </div>
                                        </div>
                                        
                                        <div class="col-sm-6 col-md-4">
                                            <div class="mb-3 h-100">
                                                <label class="form-label">Professional Tax</label>
                                                <input type="text" class="form-control" name="professional_tax" value="{{ $row->professional_tax ?? '' }}">
                                                <span class="text-danger professional_tax_error"></span>
                                            </div>
                                        </div>
                                        
                                        <div class="col-sm-6 col-md-4">
                                            <div class="mb-3 h-100">
                                                <label class="form-label">Income Tax</label>
                                                <input type="text" class="form-control" name="income_tax" value="{{ $row->income_tax ?? '' }}">
                                                <span class="text-danger income_tax_error"></span>
                                            </div>
                                        </div>
                                        
                                        <div class="col-sm-6 col-md-4">
                                            <div class="mb-3 h-100">
                                                <label class="form-label">Employer's Contribution</label>
                                                <input type="text" class="form-control" name="employers_contribution" value="{{ $row->employers_contribution ?? '' }}">
                                                <span class="text-danger employers_contribution_error"></span>
                                            </div>
                                        </div>
                                        
                                        <div class="col-sm-6 col-md-4">
                                            <div class="mb-3 h-100">
                                                <label class="form-label">Employer's Provident Fund</label>
                                                <input type="text" class="form-control" name="employers_provident_fund" value="{{ $row->employers_provident_fund ?? '' }}">
                                                <span class="text-danger employers_provident_fund_error"></span>
                                            </div>
                                        </div>
                                        
                                        <div class="col-sm-6 col-md-4">
                                            <div class="mb-3 h-100">
                                                <label class="form-label">Gratuity</label>
                                                <input type="text" class="form-control" name="gratuity" value="{{ $row->gratuity ?? '' }}">
                                                <span class="text-danger gratuity_error"></span>
                                            </div>
                                        </div>
                                        
                                        <div class="col-sm-6 col-md-4">
                                            <div class="mb-3 h-100">
                                                <label class="form-label">Cost to Organization (Total Amount)</label>
                                                <input type="text" class="form-control" name="cost_to_organization" value="{{ $row->cost_to_organization ?? '' }}">
                                                <span class="text-danger cost_to_organization_error"></span>
                                            </div>
                                        </div>
                                    </div>
                                    {{-- end-salery-type  --}}
                                   </div>



                                </div>
                                <div class="wizard-content">
                                   {{-- positional information --}}


                                   <div class="row">
                                    <div class="col-12 mb-3">
                                        <h4>Positional Information</h4>
                                    </div>

                                    <div class="col-sm-6 col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Portfolio <span class="text-danger"> *</span></label>
                                            <select name="portfolio" class="js-example-basic-single select2">
                                                @foreach (App\Models\Portfolio::where('status', 'Y')->latest()->get() as $value)
                                                <option value="{{ $value->id }}" {{ ($row->portfolio ?? '') == $value->id ? 'selected' : '' }}>
                                                    {{ $value->name }}
                                                </option>   
                                            @endforeach
                                            </select>
                                            <span class="text-danger portfolio_error"></span>
                                        </div>									
                                    </div>
                                    
                                    <div class="col-sm-6 col-md-4">
                                        <div class="mb-3">
                                            <label class="form-label">Designation <span class="text-danger"> *</span></label>
                                            <select name="designation" class="js-example-basic-single select2">
                                                @foreach (App\Models\EmployeeDestination::where('status', 'Y')->latest()->get() as $value)
                                                    <option value="{{ $value->id }}" {{ ($row->designation ?? '') == $value->id ? 'selected' : '' }}>
                                                        {{ $value->designation }}
                                                    </option>   
                                                @endforeach
                                            </select>
                                            <span class="text-danger designation_error"></span>
                                        </div>									
                                    </div>
                                    

                                    <!--<div class="col-sm-6 col-md-4">-->
                                    <!--    <div class="mb-3">-->
                                    <!--        <label class="form-label">Project Affiliation <span class="text-danger"> *</span></label>-->
                                    <!--        <select name="project_affiliation" class="js-example-basic-single select2">-->
                                    <!--            <option value="EG" {{ ($row->project_affiliation ?? '') == 'EG' ? 'selected' : '' }}>EG</option>-->
                                    <!--            <option value="APF" {{ ($row->project_affiliation ?? '') == 'APF' ? 'selected' : '' }}>APF</option>-->
                                    <!--        </select>-->
                                    <!--        <span class="text-danger project_affiliation_error"></span>-->
                                    <!--    </div>									-->
                                    <!--</div>-->
                                    
                                    <div class="col-sm-6 col-md-4">
                                        <div class="mb-3 h-100">
                                            <label class="form-label">Hire Date <span class="text-danger">*</span></label>
                                            <input type="date" class="form-control" name="hire_date" value="{{ $row->hire_date ?? '' }}">
                                            <span class="text-danger hire_date_error"></span>
                                        </div>
                                    </div>
                                
                                    
                                    <div class="col-sm-6 col-md-4">
                                        <div class="mb-3 h-100">
                                            <label class="form-label">Joining Date <span class="text-danger"> *</span></label>
                                            <input type="date" class="form-control" id="joining_date" name="joining_date" value="{{ $row->joining_date ?? '' }}">
                                            <span class="text-danger joining_date_error"></span>
                                        </div>									
                                    </div>
                                    
                                    
                                    
                                    
                                    <div class="col-sm-6 col-md-4">
                                        <div class="mb-3 h-100">
                                            <label class="form-label">Exit Date</label>
                                            <input type="date" class="form-control" name="exit_date" value="{{ $row->exit_date ?? '' }}">
                                            <span class="text-danger exit_date_error"></span>
                                        </div>
                                    </div>
                                    
                                    <div class="col-sm-6 col-md-4">
                                        <div class="mb-3 h-100">
                                            <label class="form-label">Tenure of Work</label>
                                            <input type="text" class="form-control" id="tenure_of_work" name="tenure_of_work" value="{{ $row->tenure_of_work ?? '' }}" readonly>
                                            <span class="text-danger tenure_of_work_error"></span>
                                        </div>									
                                     </div>
                                   
                                    <div class="col-sm-6 col-md-4">
                                        <div class="mb-3 h-100">
                                            <label class="form-label">Leaving Reason <span class="text-danger">*</span></label>
                                            <select name="leaving_reason" id="treason" class="js-example-basic-single select2 form-control">
                                                <option value="">Select Reason</option>
                                                <option value="Personal" {{ ($row->leaving_reason ?? '') == 'Personal' ? 'selected' : '' }}>Personal</option>
                                                <option value="Better Prospects" {{ ($row->leaving_reason ?? '') == 'Better Prospects' ? 'selected' : '' }}>Better Prospects</option>
                                                <option value="Illness" {{ ($row->leaving_reason ?? '') == 'Illness' ? 'selected' : '' }}>Illness</option>
                                                <option value="Death" {{ ($row->leaving_reason ?? '') == 'Death' ? 'selected' : '' }}>Death</option>
                                                <option value="Voluntary Exit" {{ ($row->leaving_reason ?? '') == 'Voluntary Exit' ? 'selected' : '' }}>Voluntary Exit</option>
                                                <option value="Incompatibility" {{ ($row->leaving_reason ?? '') == 'Incompatibility' ? 'selected' : '' }}>Incompatibility</option>
                                                <option value="Others" {{ ($row->leaving_reason ?? '') == 'Others' ? 'selected' : '' }}>Others</option>
                                            </select>
                                            <span class="text-danger leaving_reason_error"></span>
                                        </div>
                                    </div>
                                    
                                    <div class="col-sm-6 col-md-4">
                                        <div class="mb-3 h-100">
                                            <label class="form-label">Voluntary Leaving <span class="text-danger">*</span></label>
                                            <select name="volunt_termination" id="volunt_termination" class="js-example-basic-single select2 form-control">
                                                <option value="">Select One</option>
                                                <option value="Yes" {{ ($row->volunt_termination ?? '') == 'Yes' ? 'selected' : '' }}>Yes</option>
                                                <option value="No" {{ ($row->volunt_termination ?? '') == 'No' ? 'selected' : '' }}>No</option>
                                            </select>
                                            <span class="text-danger volunt_termination_error"></span>
                                        </div>
                                    </div>
                                    


                                    <!--<div class="col-sm-6 col-md-4">-->
                                    <!--    <div class="mb-3 h-100">-->
                                    <!--        <label class="form-label">Reporting To <span class="text-danger">*</span></label>-->
                                    <!--        <select name="reporting_to" id="reporting_to" class="js-example-basic-single select2 form-control">-->
                                    <!--            <option value="">Select One</option>-->
                                    <!--            <option value="Primary supervisor" {{ ($row->reporting_to ?? '') == 'Primary supervisor' ? 'selected' : '' }}>Primary Supervisor</option>-->
                                    <!--            <option value="Secondary supervisor" {{ ($row->reporting_to ?? '') == 'Secondary supervisor' ? 'selected' : '' }}>Secondary Supervisor</option>-->
                                    <!--        </select>-->
                                    <!--        <span class="text-danger reporting_to_error"></span>-->
                                    <!--    </div>-->
                                    <!--</div>-->
                                    

                                    <div class="col-sm-6 col-md-4">
                                        <div class="mb-3 h-100">
                                            <label class="form-label">Primary Supervisor <span class="text-danger">*</span></label>
                                            <select name="reporting_supervisor" id="reporting_supervisor" class="js-example-basic-single select2 form-control">
                                                <option value="">Select One</option>
                                                @foreach (App\Models\Employees::where('status', 'Y')->latest()->get() as $value)
                                                    <option value="{{ $value->id }}" {{ ($row->reporting_supervisor ?? '') == $value->id ? 'selected' : '' }}>
                                                        {{ $value->first_name }} {{ $value->middle_name }} {{ $value->last_name }}
                                                    </option>
                                                @endforeach 
                                            </select>
                                            <span class="text-danger reporting_supervisor_error"></span>
                                        </div>
                                    </div> 
                                    
                                    
                                   <div class="col-sm-6 col-md-4">
                                        <div class="mb-3 h-100">
                                            <label class="form-label">Branch<span class="text-danger">*</span></label>
                                            <select name="branch" id="branch" class="js-example-basic-single select2 form-control">
                                                <option value="">Select One</option>
                                                @foreach (App\Models\EmployeeBranchModel::latest()->get() as $value)
                                                    <option value="{{ $value->id }}" {{ ($row->branch ?? '') == $value->id ? 'selected' : '' }}>
                                                        {{ $value->branch }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <span class="text-danger reporting_supervisor_error"></span>
                                        </div>
                                    </div>


                                    
                                      <div class="col-sm-6 col-md-4">
                                        <div class="mb-3 h-100">
                                            <label class="form-label">Secondary Supervisor <span class="text-danger">*</span></label>
                                            <select name="secondary_supervisor" id="secondary_supervisor" class="js-example-basic-single select2 form-control">
                                                <option value="">Select One</option>
                                                @foreach (App\Models\Employees::where('status', 'Y')->latest()->get() as $value)
                                                    <option value="{{ $value->id }}" {{ ($row->secondary_supervisor ?? '') == $value->id ? 'selected' : '' }}>
                                                        {{ $value->first_name }} {{ $value->middle_name }} {{ $value->last_name }}
                                                    </option>
                                                @endforeach 
                                            </select>
                                            <span class="text-danger reporting_supervisor_error"></span>
                                        </div>
                                    </div>
                                    
                                    
                                     <div class="col-sm-6 col-md-4">
                                        <div class="mb-3 h-100">
                                            <label class="form-label">HR <span class="text-danger">*</span></label>
                                            <select name="hr" id="hr" class="js-example-basic-single select2 form-control">
                                                <option value="">Select One</option>
                                                @foreach (App\Models\Employees::where('status', 'Y')->latest()->get() as $value)
                                                    <option value="{{ $value->id }}" {{ ($row->hr ?? '') == $value->id ? 'selected' : '' }}>
                                                        {{ $value->first_name }} {{ $value->middle_name }} {{ $value->last_name }}
                                                    </option>
                                                @endforeach 
                                            </select>
                                            <span class="text-danger reporting_supervisor_error"></span>
                                        </div>
                                    </div>
                                   </div>



                                </div>


                                <div class="wizard-content">
                                    <div class="row">
                                        <div class="col-12 mb-3">
                                            <h4>Personal Information</h4>
                                        </div>


                                        <div class="col-sm-6 col-md-6">
    <div class="mb-3 h-100">
        <label class="form-label">Do you have a personal mediclaim policy? <span class="text-danger">*</span></label>
        <select name="mediclaim_policy" id="mediclaim_policy" class="js-example-basic-single select2 form-control">
            <option value="No" {{ ($row->mediclaim_policy ?? '') == 'No' ? 'selected' : '' }}>No</option>
            <option value="Yes" {{ ($row->mediclaim_policy ?? '') == 'Yes' ? 'selected' : '' }}>Yes</option>
        </select>
        <span class="text-danger mediclaim_policy_error"></span>
    </div>
</div>

<!--<div class="col-sm-6 col-md-6">-->
<!--    <div class="mb-3 h-100">-->
<!--        <label class="form-label">Next of Kin</label>-->
<!--        <input type="text" class="form-control" name="next_of_kin" value="{{ old('next_of_kin', $row->next_of_kin ?? '') }}">-->
<!--        <span class="text-danger next_of_kin_error"></span>-->
<!--    </div>-->
<!--</div>-->

<div class="col-sm-6 col-md-6">
    <div class="mb-3 h-100">
        <label class="form-label">No. of Adult Dependants</label>
        <input type="number" class="form-control" name="no_of_adult_dependants" value="{{ old('no_of_adult_dependants', $row->no_of_adult_dependants ?? '') }}">
        <span class="text-danger no_of_adult_dependants_error"></span>
    </div>
</div>
<div class="col-sm-6 col-md-6">
    <div class="mb-3 h-100">
        <label class="form-label">No. of Minor Dependants</label>
        <input type="number" class="form-control" name="minor_dependants" placeholder="Minor Dependants" value="{{ old('minor_dependants', $row->minor_dependants ?? '') }}">
        <span class="text-danger minor_dependants_error"></span>
    </div>
</div>

<div class="col-sm-6 col-md-6">
    <div class="mb-3 h-100">
        <label class="form-label">Highest Education Qualification</label>
        <textarea class="form-control" name="qualification" placeholder="Qualification">{{ old('qualification', $row->qualification ?? '') }}</textarea>
        <span class="text-danger qualification_error"></span>
    </div>
</div>

<div class="col-sm-6 col-md-6">
    <div class="mb-3 h-100">
        <label class="form-label">Major Subject</label>
        <textarea class="form-control" name="majorsubject" placeholder="Subject">{{ old('majorsubject', $row->majorsubject ?? '') }}</textarea>
        <span class="text-danger majorsubject_error"></span>
    </div>
</div>
                                        
                                    </div>


                                    
                                </div>


                                <div class="wizard-content">
                                    <div class="row">
                                        <div class="col-12 mb-3">
                                            <h4>Biographical Information</h4>
                                        </div>

                                        <div class="col-sm-6 col-md-4">
                                            <div class="mb-3 h-100">
                                                <label class="form-label">Date of Birth <span class="text-danger">*</span></label>
                                                <input type="date" class="form-control" name="dob" id="dob" value="{{ old('dob', $row->dob ?? '') }}">
                                                <span class="text-danger dob_error"></span>
                                            </div>
                                        </div>
                                        
                                        <div class="col-sm-6 col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label">Gender <span class="text-danger">*</span></label>
                                                <select name="gender" id="gender" class="js-example-basic-single select2 form-control">
                                                    <option value="">Select Gender</option>
                                                    <option value="Male" {{ old('gender', $row->gender ?? '') == 'Male' ? 'selected' : '' }}>Male</option>
                                                    <option value="Female" {{ old('gender', $row->gender ?? '') == 'Female' ? 'selected' : '' }}>Female</option>
                                                    <option value="Third Gender" {{ old('gender', $row->gender ?? '') == 'Third Gender' ? 'selected' : '' }}>Third Gender</option>
                                                </select>
                                                <span class="text-danger gender_error"></span>
                                            </div>
                                        </div>
                                        
                                        <div class="col-sm-6 col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label">Marital Status</label>
                                                <select name="marital_status" class="js-example-basic-single select2 form-control">
                                                    <option value="Single" {{ old('marital_status', $row->marital_status ?? '') == 'Single' ? 'selected' : '' }}>Single</option>
                                                    <option value="Married" {{ old('marital_status', $row->marital_status ?? '') == 'Married' ? 'selected' : '' }}>Married</option>
                                                    <option value="Divorced" {{ old('marital_status', $row->marital_status ?? '') == 'Divorced' ? 'selected' : '' }}>Divorced</option>
                                                    <option value="Widowed" {{ old('marital_status', $row->marital_status ?? '') == 'Widowed' ? 'selected' : '' }}>Widowed</option>
                                                    <option value="Other" {{ old('marital_status', $row->marital_status ?? '') == 'Other' ? 'selected' : '' }}>Other</option>
                                                </select>
                                                <span class="text-danger marital_status_error"></span>
                                            </div>
                                        </div>
                                        
                                        <div class="col-sm-6 col-md-4">
                                            <div class="mb-3 h-100">
                                                <label class="form-label">Social Category</label>
                                                <input type="text" class="form-control" name="social_category" value="{{ old('social_category', $row->social_category ?? '') }}">
                                                <span class="text-danger social_category_error"></span>
                                            </div>
                                        </div>
                                        <div class="col-sm-6 col-md-4">
                                            <div class="mb-3 h-100">
                                                <label class="form-label">Name (as per PAN Card)</label>
                                                <input type="text" class="form-control" name="name_pan" value="{{ old('name_pan', $row->name_pan ?? '') }}">
                                                <span class="text-danger name_pan_error"></span>
                                            </div>
                                        </div>
                                        
                                        <div class="col-sm-6 col-md-4">
                                            <div class="mb-3 h-100">
                                                <label class="form-label">PAN Card No.</label>
                                                <input type="text" class="form-control" name="pan_no" value="{{ old('pan_no', $row->pan_no ?? '') }}">
                                                <span class="text-danger pan_no_error"></span>
                                            </div>
                                        </div>
                                        
                                        <div class="col-sm-6 col-md-6">
                                            <div class="mb-3 h-100">
                                                <label class="form-label">Name (as per Aadhar Card)</label>
                                                <input type="text" class="form-control" name="name_aadhar" value="{{ old('name_aadhar', $row->name_aadhar ?? '') }}">
                                                <span class="text-danger name_aadhar_error"></span>
                                            </div>
                                        </div>
                                        
                                        <div class="col-sm-6 col-md-6">
                                            <div class="mb-3 h-100">
                                                <label class="form-label">Aadhar Card No.</label>
                                                <input type="text" class="form-control" name="aadhar_no" value="{{ old('aadhar_no', $row->aadhar_no ?? '') }}">
                                                <span class="text-danger aadhar_no_error"></span>
                                            </div>
                                        </div>
                                        
                                        <div class="col-12"></div>
                                        
                                        <div class="col-sm-6 col-md-6">
                                            <div class="mb-3 h-100">
                                                <label class="form-label">Permanent Address</label>
                                                <textarea class="form-control" name="permanent_address">{{ old('permanent_address', $row->permanent_address ?? '') }}</textarea>
                                                <span class="text-danger permanent_address_error"></span>
                                            </div>
                                        </div>
                                        
                                        <div class="col-sm-6 col-md-6">
                                            <div class="mb-3 h-100">
                                                <label class="form-label">Current Address</label>
                                                <textarea class="form-control" name="present_address">{{ old('present_address', $row->present_address ?? '') }}</textarea>
                                                <span class="text-danger present_address_error"></span>
                                            </div>
                                        </div>
                                        <div class="col-sm-6 col-md-6">
                                            <div class="mb-3 h-100">
                                                <label class="form-label">Upload an address proof (Aadhar Card / Electricity Bill / Driving License)</label>
                                                <input type="file" accept="application/pdf" class="form-control" name="address_proof">
                                                <span class="text-danger address_proof_error "></span>
                                                @if (!empty($row->address_proof))
                                                    <p class="mt-2 badge badge-primary pt-2"><a href="{{ asset($row->address_proof) }}" class="text-white" target="_blank">View Uploaded Proof</a></p>
                                                @endif
                                            </div>
                                        </div>
                                        
                                        <div class="col-sm-6 col-md-6">
                                            <div class="mb-3 h-100">
                                                <label class="form-label">Blood Group</label>
                                                <input type="text" class="form-control" name="blood_group" value="{{ old('blood_group', $row->blood_group ?? '') }}">
                                                <span class="text-danger blood_group_error"></span>
                                            </div>
                                        </div>
                                        
                                        <div class="col-sm-6 col-md-6">
                                            <div class="mb-3 h-100">
                                                <label class="form-label">Religion</label>
                                                <input type="text" class="form-control" name="religion" value="{{ old('religion', $row->religion ?? '') }}">
                                                <span class="text-danger religion_error"></span>
                                            </div>
                                        </div>
                                                                                
                                            {{-- <div class="col-sm-6 col-md-4" style="display:none;">
                                                <div class="mb-3 h-100">
                                                    <label class="form-label">EEO Class</label>
                                                    <input type="text" class="form-control" name="eeo_class">
                                                    <span class="text-danger eeo_class_error"></span>
                                                </div>
                                            </div> --}}

                                            <div class="col-sm-6 col-md-6">
                                                <div class="mb-3 h-100">
                                                    <label class="form-label">Work Permit</label>
                                                    <select name="work_permit" class="js-example-basic-single select2 form-control">
                                                        <option value="Yes" {{ old('work_permit', $row->work_permit ?? '') == 'Yes' ? 'selected' : '' }}>Yes</option>
                                                        <option value="No" {{ old('work_permit', $row->work_permit ?? '') == 'No' ? 'selected' : '' }}>No</option>
                                                    </select>
                                                    <span class="text-danger work_permit_error"></span>
                                                </div>
                                            </div>
                                            
                                            <div class="col-sm-6 col-md-6">
                                                <div class="mb-3 h-100">
                                                    <label class="form-label">Photograph</label>
                                                    <input type="file" accept="image/*" name="profile_image" class="form-control" onchange="loadFile(event)">
                                                    <small id="fileHelp" class="text-muted">
                                                        @php
                                                            $profileImage = isset($row->profile_image) ? url($row->profile_image) : url('images/employees.png');
                                                        @endphp
                                                        <img src="{{ $profileImage }}" id="output" width="100" class="img-thumbnail mt-3 img-preview" />
                                                    </small>
                                                    <span class="text-danger profile_image_error"></span>
                                                </div>
                                            </div>
                                         
                                        <script>
                                            function loadFile(event) {
                                                var output = document.getElementById('output');
                                                output.src = URL.createObjectURL(event.target.files[0]);
                                                output.onload = function() {
                                                    URL.revokeObjectURL(output.src);
                                                }
                                            }
                                        </script>
                                    </div>
                                </div>
                    


                                <div class="wizard-content">
                                   
                                    <div class="row">
                                        <div class="col-12 mb-3">
                                            <h4>Emergency Contact</h4>
                                            
                                        </div>

                                        <div class="col-sm-6 col-md-4">
                                            <div class="mb-3 h-100">
                                                <label class="form-label">Emergency Contact Person</label>
                                                <input type="text" class="form-control" name="emergency_contact_person" value="{{ old('emergency_contact_person', $row->emergency_contact_person ?? '') }}">
                                                <span class="text-danger emergency_contact_person_error"></span>
                                            </div>
                                        </div>
                                        
                                        <div class="col-sm-6 col-md-4">
                                            <div class="mb-3 h-100">
                                                <label class="form-label">Emergency Contact Relationship</label>
                                                <input type="text" class="form-control" name="emergency_contact_relationship" value="{{ old('emergency_contact_relationship', $row->emergency_contact_relationship ?? '') }}">
                                                <span class="text-danger emergency_contact_relationship_error"></span>
                                            </div>
                                        </div>
                                        
                                        <div class="col-sm-6 col-md-4">
                                            <div class="mb-3 h-100">
                                                <label class="form-label">Emergency Contact</label>
                                                <input type="text" class="form-control" name="emergency_contact_number" value="{{ old('emergency_contact_number', $row->emergency_contact_number ?? '') }}">
                                                <span class="text-danger emergency_contact_number_error"></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                                <div class="wizard-content">
                                   
                                    <div class="row">
                                        <div class="col-12 mb-3">
                                            <h4>Accident Policy</h4>
                                        </div>


                                        @php
                                        $policy = json_decode($row->policy, true); // Decode policy as an associative array
                                    @endphp
                                    
                                    <div class="col-sm-6 col-md-4">
                                        <div class="mb-3 h-100">
                                            <label class="form-label">Policy No.</label>
                                            <input type="text" class="form-control" name="policy[policy_no]" 
                                                   value="{{ old('policy.policy_no', $policy['policy_no'] ?? '') }}">
                                            <span class="text-danger policy_no_error"></span>
                                        </div>
                                    </div>
                                    
                                  
                                
                                <div class="col-sm-6 col-md-4">
                                    <div class="mb-3 h-100">
                                        <label class="form-label">Policy Name</label>
                                        <input type="text" class="form-control" name="policy[policy_name]" 
                                               value="{{ old('policy.policy_name', $policy['policy_name'] ?? '') }}">
                                        <span class="text-danger policy_name_error"></span>
                                    </div>
                                </div>
                                
                                <div class="col-sm-6 col-md-4">
                                    <div class="mb-3 h-100">
                                        <label class="form-label">Cover Note No.</label>
                                        <input type="text" class="form-control" name="policy[cover_note_no]" 
                                               value="{{ old('policy.cover_note_no', $policy['cover_note_no'] ?? '') }}">
                                        <span class="text-danger cover_note_no_error"></span>
                                    </div>
                                </div>
                                
                                <div class="col-sm-6 col-md-4">
                                    <div class="mb-3 h-100">
                                        <label class="form-label">Cover Note Date</label>
                                        <input type="date" class="form-control" name="policy[cover_note_date]" 
                                               value="{{ old('policy.cover_note_date', $policy['cover_note_date'] ?? '') }}">
                                        <span class="text-danger cover_note_date_error"></span>
                                    </div>
                                </div>
                                
                                <div class="col-sm-6 col-md-4">
                                    <div class="mb-3 h-100">
                                        <label class="form-label">Insured's Code</label>
                                        <input type="text" class="form-control" name="policy[insured_code]" 
                                               value="{{ old('policy.insured_code', $policy['insured_code'] ?? '') }}">
                                        <span class="text-danger insured_code_error"></span>
                                    </div>
                                </div>
                                
                                <div class="col-sm-6 col-md-4">
                                    <div class="mb-3 h-100">
                                        <label class="form-label">Insured's Name</label>
                                        <input type="text" class="form-control" name="policy[insured_name]" 
                                               value="{{ old('policy.insured_name', $policy['insured_name'] ?? '') }}">
                                        <span class="text-danger insured_name_error"></span>
                                    </div>
                                </div>
                                
                                <div class="col-sm-6 col-md-4">
                                    <div class="mb-3 h-100">
                                        <label class="form-label">Insured's Address</label>
                                        <textarea class="form-control" name="policy[insured_address]" 
                                                  placeholder="Insured's Address">{{ old('policy.insured_address', $policy['insured_address'] ?? '') }}</textarea>
                                        <span class="text-danger insured_address_error"></span>
                                    </div>
                                </div>
                                
                                <div class="col-sm-6 col-md-4">
                                    <div class="mb-3 h-100">
                                        <label class="form-label">Issue Office Name</label>
                                        <input type="text" class="form-control" name="policy[issue_office_name]" 
                                               value="{{ old('policy.issue_office_name', $policy['issue_office_name'] ?? '') }}">
                                        <span class="text-danger issue_office_name_error"></span>
                                    </div>
                                </div>
                                
                                <div class="col-sm-6 col-md-4">
                                    <div class="mb-3 h-100">
                                        <label class="form-label">Issue Office Address</label>
                                        <textarea class="form-control" name="policy[issue_office_address]" 
                                                  placeholder="Issue Office Address">{{ old('policy.issue_office_address', $policy['issue_office_address'] ?? '') }}</textarea>
                                        <span class="text-danger issue_office_address_error"></span>
                                    </div>
                                </div>
                                
                                <div class="col-sm-6 col-md-4">
                                    <div class="mb-3 h-100">
                                        <label class="form-label">Issue Office Code</label>
                                        <input type="number" class="form-control" name="policy[issue_office_code]" 
                                               value="{{ old('policy.issue_office_code', $policy['issue_office_code'] ?? '') }}">
                                        <span class="text-danger issue_office_code_error"></span>
                                    </div>
                                </div>
                                
                                        
                                        <div class="col-12 mb-4">
                                            <div class="alert alert-success" role="alert">Agent/Broker's Details</div>
                                        </div>

                                        @php
                                        $agent = json_decode($row->agent, true); // Decode JSON as an associative array
                                    @endphp
                                    
                                    <div class="col-sm-6 col-md-4">
                                        <div class="mb-3 h-100">
                                            <label class="form-label">Dev Office Code</label>
                                            <input type="text" class="form-control" name="agent[dev_office_code]" 
                                                   value="{{ old('agent.dev_office_code', $agent['dev_office_code'] ?? '') }}">
                                            <span class="text-danger dev_office_code_error"></span>
                                        </div>
                                    </div>
                                    
                                    <div class="col-sm-6 col-md-4">
                                        <div class="mb-3 h-100">
                                            <label class="form-label">Agent/Broker's Name</label>
                                            <input type="text" class="form-control" name="agent[agent_broker_name]" 
                                                   value="{{ old('agent.agent_broker_name', $agent['agent_broker_name'] ?? '') }}">
                                            <span class="text-danger agent_broker_name_error"></span>
                                        </div>
                                    </div>
                                    
                                    <div class="col-sm-6 col-md-4">
                                        <div class="mb-3 h-100">
                                            <label class="form-label">Agent/Broker's Mobile Number</label>
                                            <input type="tel" class="form-control" name="agent[agent_broker_mobile]" 
                                                   value="{{ old('agent.agent_broker_mobile', $agent['agent_broker_mobile'] ?? '') }}">
                                            <span class="text-danger agent_broker_mobile_error"></span>
                                        </div>
                                    </div>
                                    
                                    <div class="col-sm-6 col-md-4">
                                        <div class="mb-3 h-100">
                                            <label class="form-label">Agent/Broker's Address</label>
                                            <textarea class="form-control" name="agent[agent_broker_address]">{{ old('agent.agent_broker_address', $agent['agent_broker_address'] ?? '') }}</textarea>
                                            <span class="text-danger agent_broker_address_error"></span>
                                        </div>
                                    </div>
                                    
                                    <div class="col-sm-6 col-md-4">
                                        <div class="mb-3 h-100">
                                            <label class="form-label">Agent/Broker's Email ID</label>
                                            <input type="email" class="form-control" name="agent[agent_broker_email]" 
                                                   value="{{ old('agent.agent_broker_email', $agent['agent_broker_email'] ?? '') }}">
                                            <span class="text-danger agent_broker_email_error"></span>
                                        </div>
                                    </div>
                                    
                                    <div class="col-sm-6 col-md-4">
                                        <div class="mb-3 h-100">
                                            <label class="form-label">Policy Start Date</label>
                                            <input type="date" class="form-control" name="agent[policy_start_date]" 
                                                   value="{{ old('agent.policy_start_date', $agent['policy_start_date'] ?? '') }}">
                                            <span class="text-danger policy_start_date_error"></span>
                                        </div>
                                    </div>
                                    
                                    <div class="col-sm-6 col-md-4">
                                        <div class="mb-3 h-100">
                                            <label class="form-label">Policy End Date</label>
                                            <input type="date" class="form-control" name="agent[policy_end_date]" 
                                                   value="{{ old('agent.policy_end_date', $agent['policy_end_date'] ?? '') }}">
                                            <span class="text-danger policy_end_date_error"></span>
                                        </div>
                                    </div>
                                    
                                    <div class="col-sm-6 col-md-4">
                                        <div class="mb-3 h-100">
                                            <label class="form-label">Sum Insured</label>
                                            <input type="number" class="form-control" name="agent[sum_insured]" 
                                                   value="{{ old('agent.sum_insured', $agent['sum_insured'] ?? '') }}">
                                            <span class="text-danger sum_insured_error"></span>
                                        </div>
                                    </div>
                                    
                                    <div class="col-sm-6 col-md-4">
                                        <div class="mb-3 h-100">
                                            <label class="form-label">Additional Covers</label>
                                            <input type="text" class="form-control" name="agent[additional_covers]" 
                                                   value="{{ old('agent.additional_covers', $agent['additional_covers'] ?? '') }}">
                                            <span class="text-danger additional_covers_error"></span>
                                        </div>
                                    </div>
                                    
                                    <div class="col-sm-6 col-md-4">
                                        <div class="mb-3 h-100">
                                            <label class="form-label">Gross Premium</label>
                                            <input type="number" class="form-control" name="agent[gross_premium]" 
                                                   value="{{ old('agent.gross_premium', $agent['gross_premium'] ?? '') }}">
                                            <span class="text-danger gross_premium_error"></span>
                                        </div>
                                    </div>
                                    
                                    <div class="col-sm-6 col-md-4">
                                        <div class="mb-3 h-100">
                                            <label class="form-label">Co-Insurance Details</label>
                                            <textarea class="form-control" name="agent[co_insurance_details]">{{ old('agent.co_insurance_details', $agent['co_insurance_details'] ?? '') }}</textarea>
                                            <span class="text-danger co_insurance_details_error"></span>
                                        </div>
                                    </div>

                                        <div class="col-12 mb-4">
                                            <div class="alert alert-success" role="alert">Details of Insured Persons</div>
                                        </div>

                                        @php
                                        $ipdata = json_decode($row->ipdata, true); // Decode JSON as an associative array
                                    @endphp
                                    
                                    <div class="col-sm-6 col-md-4">
                                        <div class="mb-3 h-100">
                                            <label class="form-label">Name</label>
                                            <input type="text" class="form-control" name="ipdata[name]" 
                                                   value="{{ old('ipdata.name', $ipdata['name'] ?? '') }}">
                                            <span class="text-danger name_error"></span>
                                        </div>
                                    </div>
                                    
                                    <div class="col-sm-6 col-md-4">
                                        <div class="mb-3 h-100">
                                            <label class="form-label">Relationship with Insured</label>
                                            <input type="text" class="form-control" name="ipdata[relationship_with_insured]" 
                                                   value="{{ old('ipdata.relationship_with_insured', $ipdata['relationship_with_insured'] ?? '') }}">
                                            <span class="text-danger relationship_with_insured_error"></span>
                                        </div>
                                    </div>
                                    
                                    <div class="col-sm-6 col-md-4">
                                        <div class="mb-3 h-100">
                                            <label class="form-label">Age</label>
                                            <input type="number" class="form-control" name="ipdata[age]" 
                                                   value="{{ old('ipdata.age', $ipdata['age'] ?? '') }}">
                                            <span class="text-danger age_error"></span>
                                        </div>
                                    </div>
                                    
                                    <div class="col-sm-6 col-md-4">
                                        <div class="mb-3 h-100">
                                            <label class="form-label">Sex</label>
                                            <select class="form-control" name="ipdata[sex]">
                                                <option value="Male" {{ old('ipdata.sex', $ipdata['sex'] ?? '') == 'Male' ? 'selected' : '' }}>Male</option>
                                                <option value="Female" {{ old('ipdata.sex', $ipdata['sex'] ?? '') == 'Female' ? 'selected' : '' }}>Female</option>
                                                <option value="Other" {{ old('ipdata.sex', $ipdata['sex'] ?? '') == 'Other' ? 'selected' : '' }}>Other</option>
                                            </select>
                                            <span class="text-danger sex_error"></span>
                                        </div>
                                    </div>
                                    
                                    <div class="col-sm-6 col-md-4">
                                        <div class="mb-3 h-100">
                                            <label class="form-label">Section</label>
                                            <input type="text" class="form-control" name="ipdata[section]" 
                                                   value="{{ old('ipdata.section', $ipdata['section'] ?? '') }}">
                                            <span class="text-danger section_error"></span>
                                        </div>
                                    </div>
                                    
                                    <div class="col-sm-6 col-md-4">
                                        <div class="mb-3 h-100">
                                            <label class="form-label">Sum Insured</label>
                                            <input type="number" class="form-control" name="ipdata[sum_insured]" 
                                                   value="{{ old('ipdata.sum_insured', $ipdata['sum_insured'] ?? '') }}">
                                            <span class="text-danger sum_insured_error"></span>
                                        </div>
                                    </div>
                                    
                                    <div class="col-sm-6 col-md-4">
                                        <div class="mb-3 h-100">
                                            <label class="form-label">Additional Covers</label>
                                            <input type="text" class="form-control" name="ipdata[additional_covers]" 
                                                   value="{{ old('ipdata.additional_covers', $ipdata['additional_covers'] ?? '') }}">
                                            <span class="text-danger additional_covers_error"></span>
                                        </div>
                                    </div>

                                    <div class="col-12 mb-4">
                                            <div class="alert alert-success" role="alert">
                                                Additional Details of Insured Persons
                                            </div>
                                        </div>


                                        @php
                                        $apdata = json_decode($row->apdata, true); // Decode JSON as an associative array
                                    @endphp
                                    
                                    <div class="col-sm-6 col-md-4">
                                        <div class="mb-3 h-100">
                                            <label class="form-label">Name</label>
                                            <input type="text" class="form-control" name="apdata[name]" 
                                                   value="{{ old('apdata.name', $apdata['name'] ?? '') }}">
                                            <span class="text-danger name_error"></span>
                                        </div>
                                    </div>
                                    
                                    <div class="col-sm-6 col-md-4">
                                        <div class="mb-3 h-100">
                                            <label class="form-label">Occupation</label>
                                            <input type="text" class="form-control" name="apdata[occupation]" 
                                                   value="{{ old('apdata.occupation', $apdata['occupation'] ?? '') }}">
                                            <span class="text-danger occupation_error"></span>
                                        </div>
                                    </div>
                                    
                                    <div class="col-sm-6 col-md-4">
                                        <div class="mb-3 h-100">
                                            <label class="form-label">Pre-existing Disabilities</label>
                                            <input type="text" class="form-control" name="apdata[pre_existing_disabilities]" 
                                                   value="{{ old('apdata.pre_existing_disabilities', $apdata['pre_existing_disabilities'] ?? '') }}">
                                            <span class="text-danger pre_existing_disabilities_error"></span>
                                        </div>
                                    </div>
                                    
                                    <div class="col-sm-6 col-md-4">
                                        <div class="mb-3 h-100">
                                            <label class="form-label">Risk Group</label>
                                            <input type="text" class="form-control" name="apdata[risk_group]" 
                                                   value="{{ old('apdata.risk_group', $apdata['risk_group'] ?? '') }}">
                                            <span class="text-danger risk_group_error"></span>
                                        </div>
                                    </div>
                                    
                                    <div class="col-sm-6 col-md-4">
                                        <div class="mb-3 h-100">
                                            <label class="form-label">Assignee Name</label>
                                            <input type="text" class="form-control" name="apdata[assignee_name]" 
                                                   value="{{ old('apdata.assignee_name', $apdata['assignee_name'] ?? '') }}">
                                            <span class="text-danger assignee_name_error"></span>
                                        </div>
                                    </div>
                                    
                                    <div class="col-sm-6 col-md-4">
                                        <div class="mb-3 h-100">
                                            <label class="form-label">Share (%)</label>
                                            <input type="number" class="form-control" name="apdata[ad_share_percent]" 
                                                   value="{{ old('apdata.ad_share_percent', $apdata['ad_share_percent'] ?? '') }}">
                                            <span class="text-danger ad_share_percent_error"></span>
                                        </div>
                                    </div>
                                    
                                    <div class="col-sm-6 col-md-4">
                                        <div class="mb-3 h-100">
                                            <label class="form-label">Assignee Relationship</label>
                                            <input type="text" class="form-control" name="apdata[assignee_relationship]" 
                                                   value="{{ old('apdata.assignee_relationship', $apdata['assignee_relationship'] ?? '') }}">
                                            <span class="text-danger assignee_relationship_error"></span>
                                        </div>
                                    </div>
                                    
                                    </div>
                                </div>


                                <div class="wizard-content">
                                    <div class="row">
                                        <div class="col-12 mb-3">
                                            <h4>Login Information</h4>
                                        </div>

                                        <div class="col-sm-6 col-md-4">
                                            <div class="mb-3 h-100">
                                                <label class="form-label">Employee Email</label>
                                                <input type="text" value="{{ $row->email ?? "" }}" readonly disabled  class="form-control">
                                                <span class="text-danger password_error"></span>
                                            </div>
                                        </div>
                                        
                                        <div class="col-sm-6 col-md-4">
                                            <div class="mb-3 h-100">
                                                <label class="form-label">Password</label>
                                                <input type="password" class="form-control" name="password">
                                                <span class="text-danger password_error"></span>
                                            </div>
                                        </div>

                                        <div class="col-sm-6 col-md-4">
                                            <div class="mb-3 h-100">
                                                <label class="form-label">Password Confirmation</label>
                                                <input type="password" class="form-control" name="password_confirmation">
                                                <span class="text-danger password_confirmation_error"></span>
                                            </div>
                                        </div>


                                        <div class="col-sm-6 col-md-4">
                                            <div class="mb-3">
                                                <label class="form-label">Is Active <span class="text-danger">*</span></label>
                                                <select name="status" class="js-example-basic-single select2 form-control">
                                                    <option value="Y" {{ old('status', $row->status ?? '') == 'Y' ? 'selected' : '' }}>Yes</option>
                                                    <option value="N" {{ old('status', $row->status ?? '') == 'N' ? 'selected' : '' }}>No</option>
                                                </select>
                                                <span class="text-danger status_error"></span>
                                            </div>									
                                        </div>

                                    </div>
                                </div>
                                <!-- Navigation Buttons -->
                                <div class="d-flex justify-content-between mt-4">
                                    <button type="button" class="btn btn-secondary" id="prevBtn" style="display: none;">Previous</button>
                                    <button type="button" class="btn btn-primary" id="nextBtn">Next</button>
                                    <button type="submit" class="btn btn-success d-none" id="submitBtn">Submit</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>
    <!-- /Page Wrapper -->
@endsection