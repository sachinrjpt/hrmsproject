@extends('layout.admin')
@section('content')
	<!-- Page Wrapper -->
    <div class="page-wrapper">
        <div class="content">
            <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
                <div class="my-auto mb-2">
                    <h2 class="mb-1">Edit Inventory</h2>
                    <nav>
                        <ol class="breadcrumb mb-0">
                            {{-- <li class="breadcrumb-item">
                                Inventory
                            </li> --}}
                            <li class="breadcrumb-item active" aria-current="page">Edit Inventory</li>
                        </ol>
                    </nav>
                </div>
            </div>
         <div class="card">
                @if(session()->has('success'))
                <div class="alert alert-solid-success alert-dismissible fade show m-3">
                        {{ session()->get('success') }}    
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"><i class="fas fa-xmark"></i></button>
                </div>
                @endif

                
                <div class="card-header d-flex align-items-center justify-content-between flex-wrap row-gap-3">
                    <h5>Inventory Information</h5>
                </div>
                <div class="card-body">
                    <form method="post" id="invetory_form">
                        @csrf 
                        <div class="row">
                            <div class="col-sm-6 col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Asset ID<span class="text-danger"> *</span></label>
                                    <input type="text" class="form-control" name="asset_id" value="{{ $row->id }}" readonly>
                                    <span class="text-danger asset_id_error texterror"></span>
                                </div>									
                            </div>

                            <div class="col-sm-6 col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Model Name<span class="text-danger"> *</span></label>
                                    <select name="asset_name" class="js-example-basic-single select2"  id="modelname" onchange="fetchModelDetails(this.value)">
                                        <option selected value="">Select Model</option>
                                        @foreach(App\Models\AssetType::where('status','Y')->get() as $key => $value)
                                        <option value="{{ $value->id }}" {{ $row->asset_name == $value->id ? 'selected' : '' }}>
                                            {{ $value->name }}
                                        </option>
                                        @endforeach
                                    </select>
                                    
                                    <span class="text-danger asset_name_error texterror"></span>
                                </div>									
                            </div>
                            


                            <div class="col-sm-6 col-md-12">
                                <div class="mb-3">
                                    <label class="form-label">Asset Details<span class="text-danger"> *</span></label>
                                    <textarea name="asset_details" id="asset_details" cols="30" class="form-control" rows="2">{{ old('asset_details', $row->asset_details ?? '') }}</textarea>
                                    <span class="text-danger asset_details_error texterror"></span>
                                </div>									
                            </div>

                            <div class="col-sm-6 col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Purchase Date<span class="text-danger"> *</span></label>
                                    <input type="date" class="form-control" name="purchase_date" value="{{ old('purchase_date', $row->purchase_date ?? '') }}">
                                    <span class="text-danger purchase_date_error texterror"></span>
                                </div>									
                            </div>
                           
                            <div class="col-sm-6 col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Purchase Cost<span class="text-danger"> *</span></label>
                                    <input type="number" class="form-control" name="puchase_cost" placeholder="Enter purchase cost" value="{{ old('puchase_cost', $row->puchase_cost ?? '') }}">
                                    <span class="text-danger puchase_cost_error texterror"></span>
                                </div>									
                            </div>


                            <div class="col-sm-6 col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Vendor<span class="text-danger"> *</span></label>
                                    <input type="text" class="form-control" value="{{ old('vendor', $row->vendor ?? '') }}" name="vendor">
                                    <span class="text-danger vendor_error texterror"></span>
                                </div>									
                            </div>


                            
                            <div class="col-sm-6 col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Assign To<span class="text-danger"> *</span></label>
                                    <select name="assigned_user" class="js-example-basic-single select2" id="designation">
                                        <option selected value="">Select Employee</option>
                                        @foreach (App\Models\Employees::where('status', 'Y')->orderBy('first_name')->get() as $value)
                                        <option value="{{ $value->id }}" {{ $row->assigned_user == $value->id ? 'selected' : '' }}>
                                            {{ $value->first_name . ' ' . ($value->middle_name ? $value->middle_name . ' ' : '') . $value->last_name . ' ('.$value->employee_id.')'}}
                                        </option>
                                    @endforeach
                                    </select>
                                    <span class="text-danger assigned_user_error texterror"></span>
                                </div>									
                            </div>
                            
                            
                            <div class="col-sm-6 col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Assigned Date<span class="text-danger"> *</span></label>
                                    <input type="date" class="form-control" name="assigned_date" value="{{ old('assigned_date', $row->assigned_date ?? date('Y-m-d')) }}">
                                    <span class="text-danger assigned_date_error texterror"></span>
                                </div>									
                            </div>

                            <div class="col-sm-6 col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Depreciation Rate <span class="">( % )</span><span class="text-danger"> *</span></label>
                                    <input type="number" class="form-control" readonly id="depreciation_rate" name="depreciation_rate" value="{{ old('depreciation_rate', $row->depreciation_rate ?? '') }}">
                                    <span class="text-danger depreciation_rate_error texterror"></span>
                                </div>									
                            </div>

                            <div class="col-sm-6 col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Current Value<span class="text-danger"> *</span></label>
                                    <input type="number" class="form-control" name="current_value" readonly value="{{ old('current_value', $row->current_value ?? '') }}">
                                    <span class="text-danger current_value_error texterror"></span>
                                </div>									
                            </div>
                            <div class="col-sm-6 col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Office Location<span class="text-danger"> *</span></label>
                                    <input type="text" class="form-control" name="office_location" value="{{ old('office_location', $row->office_location ?? '') }}">
                                    <span class="text-danger office_location_error texterror"></span>
                                </div>									
                            </div>

                            <div class="col-sm-6 col-md-12">
                                <div class="mb-3">
                                    <label class="form-label">Remarks<span class="text-danger"> *</span></label>
                                    <textarea name="remarks" id="remarks" cols="30" class="form-control" rows="2">{{ old('remarks', $row->remarks ?? '') }}</textarea>
                                    <span class="text-danger remarks_error texterror"></span>
                                </div>									
                            </div>
                           


                            <div class="col-sm-6 col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Project Name<span class="text-danger"> *</span></label>
                                    <input type="text" class="form-control" name="project_name" value="{{ old('project_name', $row->project_name ?? '') }}">
                                    <span class="text-danger project_name_error texterror"></span>
                                </div>									
                            </div>


                            <div class="col-sm-6 col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Project Code<span class="text-danger"> *</span></label>
                                    <input type="text" class="form-control" name="project_code" value="{{ old('project_code', $row->project_code ?? '') }}">
                                    <span class="text-danger project_code_error texterror"></span>
                                </div>									
                            </div>

                            <div class="col-sm-6 col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Budget Line Item<span class="text-danger"> *</span></label>
                                    <input type="text" class="form-control" value="{{ old('project_activity', $row->project_activity ?? '') }}" name="project_activity">
                                    <span class="text-danger project_activity_error texterror"></span>
                                </div>									
                            </div>

                            <div class="col-sm-6 col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Voucher Number<span class="text-danger"> *</span></label>
                                    <input type="text" class="form-control" value="{{ old('voucher_number', $row->voucher_number ?? '') }}" name="voucher_number">
                                    <span class="text-danger voucher_number_error texterror"></span>
                                </div>									
                            </div>

                            <div class="col-sm-6 col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Voucher Date<span class="text-danger"> *</span></label>
                                    <input type="date" class="form-control" name="voucher_date" value="{{ old('voucher_date', $row->voucher_date ?? '') }}">
                                    <span class="text-danger voucher_date_error  texterror"></span>
                                </div>									
                            </div>

                            <div class="col-sm-6 col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Status</label>
                                    <select class="select form-control" name="status" required>
                                        <option value="Available" {{ $row->status == 'Available' ? 'selected' : '' }}>Available</option>
                                        <option value="Assigned" {{ $row->status == 'Assigned' ? 'selected' : '' }}>Assigned</option>
                                        <option value="Needs Repair" {{ $row->status == 'Needs Repair' ? 'selected' : '' }}>Needs Repair</option>
                                        <option value="Missing" {{ $row->status == 'Missing' ? 'selected' : '' }}>Missing</option>
                                        <option value="Disposed" {{ $row->status == 'Disposed' ? 'selected' : '' }}>Disposed</option>
                                    </select>
                                    <span class="text-danger error-text mt-1 d-block status_error texterror"></span>
                                </div>
                            </div>

                            <div class="col-sm-6 col-md-4">
                                <div class="mb-3">
                                    <button type="submit" class="btn btn-primary">Save</button>
                                </div>									
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- /Page Wrapper -->

    <!-- Add Employee -->
    <div class="modal fade" id="addasset">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="d-flex align-items-center">
                        <h4 class="modal-title me-2">Add Asset</h4>
                        {{-- <span>Employee  ID : EMP -0024</span> --}}
                    </div>
                    <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal" aria-label="Close">
                        <i class="ti ti-x"></i>
                    </button>
                </div>
                <form id="addEmployeeForm" enctype="multipart/form-data">
                    @csrf
                
                    <div class="modal-body pb-0">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Asset Name <span class="text-danger"> *</span></label>
                                    <input type="text" class="form-control"  name="name">
                                    <span class="text-danger error-text mt-1 d-block name_error"></span>
                                </div>									
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Status</label>
                                    <select class="select form-control" name="status" required>
                                        <option value="Y">Active</option>
                                        <option value="N">Inactive</option>
                                    </select>
                                    <span class="text-danger error-text mt-1 d-block status_error"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-light border me-2" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" id="saveBtn" class="btn btn-primary">Save</button>
                    </div>
                </form>
                
            </div>
        </div>
    </div>
    <div class="modal fade" id="delete_modal">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body text-center">
                    <span class="avatar avatar-xl bg-transparent-danger text-danger mb-3">
                        <i class="ti ti-trash-x fs-36"></i>
                    </span>
                    <h4 class="mb-1">Confirm Delete</h4>
                    <p class="mb-3">You want to delete this item, this action cannot be undone.</p>
                    <div class="d-flex justify-content-center">
                        <a href="javascript:void(0);" class="btn btn-light me-3" data-bs-dismiss="modal">Cancel</a>
                        <a href="javascript:void(0);" id="confirm_delete" class="btn btn-danger">Yes, Delete</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @section('js')
    <script>
        $(document).ready(function () {
            $('#invetory_form').on('submit', function (e) {
                e.preventDefault(); // Prevent default form submission
                let form = $(this);
                let formData = new FormData(this);
                let saveBtn = form.find('button[type="submit"]'); // Select submit button
                saveBtn.html('<i class="spinner-border spinner-border-sm"></i> Saving...').prop('disabled', true);
                
                $.ajax({
                    url: "/asset/edit-inventory/{{ $row->id }}", // Replace with your actual route
                    method: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    beforeSend: function () {
                        $('.text-danger').text(''); // Clear previous errors
                    },
                    success: function (response) {
                        if (response.status === 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Success',
                                text: response.message,
                                timer: 2000,
                                showConfirmButton: false
                            }).then(() => {
                                window.location.href = "/asset/inventory"; // Redirect after success
                            });
                        }
                    },
                    error: function (xhr) {
                        let errors = xhr.responseJSON.errors;
                        if (errors) {
                            $.each(errors, function (key, value) {
                                $('.' + key + '_error').text(value[0]); // Show validation error under each field
                            });
                        }
                    },
                    complete: function () {
                        // Restore button text and enable it after completion
                        saveBtn.html('Save').prop('disabled', false);
                    }
                });
            });
        });
    </script>
    
<script>
    function fetchModelDetails(modelId) {
        console.log('Selected Model ID:', modelId);
    
        if (modelId) {
            $.ajax({
                url: "{{ route('model_type_depreciation') }}",
                type: "GET",
                data: { model_id: modelId },
                success: function (response) {
                    if (response.status) {
                        $('#depreciation_rate').val(response.concession); // Set depreciation rate
                        calculateCurrentValue(); // Call function to update current value
    
                        // Show success message
                        Swal.fire({
                            position: 'top-end',
                            icon: 'success',
                            title: 'Success!',
                            text: response.message,
                            showConfirmButton: false,
                            timer: 2000,
                            toast: true
                        });
    
                    } else {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Warning!',
                            text: response.message
                        });
                    }
                },
                error: function (xhr) {
                    console.log(xhr.responseText);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'Something went wrong. Please try again!'
                    });
                }
            });
        } else {
            Swal.fire({
                icon: 'info',
                title: 'No Selection!',
                text: 'Please select a model.'
            });
        }
    }
    
    // Function to calculate Current Value
    function calculateCurrentValue() {
        let purchaseCost = parseFloat($('input[name="puchase_cost"]').val()) || 0;
        let depreciationRate = parseFloat($('#depreciation_rate').val()) || 0;
    
        if (purchaseCost > 0 && depreciationRate >= 0) {
            let currentValue = purchaseCost - (purchaseCost * (depreciationRate / 100));
            $('input[name="current_value"]').val(currentValue.toFixed(2)); // Set calculated value
        } else {
            $('input[name="current_value"]').val(''); // Reset if invalid
        }
    }
    
    // Trigger calculation when purchase cost changes
    $(document).on('input', 'input[name="puchase_cost"]', function () {
        calculateCurrentValue();
    });
    
    
    // Initialize Select2
    $(document).ready(function () {
        // $('#modelname').select2();
    });
    
    
    </script>

    @endsection

    @endsection