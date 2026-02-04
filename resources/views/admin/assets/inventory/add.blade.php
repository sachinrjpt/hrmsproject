@extends('layout.admin')
@section('content')
	<!-- Page Wrapper -->
    <div class="page-wrapper">
        <div class="content">
            <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
                <div class="my-auto mb-2">
                    <h2 class="mb-1">Add Inventory</h2>
                    <nav>
                        <ol class="breadcrumb mb-0">
                            {{-- <li class="breadcrumb-item">
                                Inventory
                            </li> --}}
                            <li class="breadcrumb-item active" aria-current="page">Add Inventory</li>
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

                            <div class="col-sm-6 col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Asset Type<span class="text-danger"> *</span></label>
                                    <select name="asset_name" id="modelname" class="js-example-basic-single select2" onchange="fetchModelDetails(this.value)">
                                        <option value="">Select Asset Type</option>
                                        @foreach(App\Models\AssetType::where('status','Y')->get() as $value)
                                            <option value="{{ $value->id }}">{{ $value->name }}</option>
                                        @endforeach
                                    </select>
                                    
                                    <span class="text-danger asset_name_error texterror"></span>
                                </div>
                            </div>


                            <div class="col-sm-6 col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Asset ID<span class="text-danger"> *</span></label>
                                    <input type="text" class="form-control" id="asset_id" name="asset_id" value="" readonly>
                                    <span class="text-danger asset_id_error texterror"></span>
                                </div>									
                            </div>


                            
                            <div class="col-sm-6 col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Asset Prefix<span class="text-danger"> *</span></label>
                                    <input type="text" class="form-control" name="asset_prefix" id="asset_prefix" readonly>
                                    <span class="text-danger asset_prefix_error texterror"></span>
                                </div>									
                            </div>

                           
                            <div class="col-sm-6 col-md-12">
                                <div class="mb-3">
                                    <label class="form-label">Asset Details<span class="text-danger"> *</span></label>
                                    <textarea name="asset_details" id="" cols="30" class="form-control" rows="2"></textarea>
                                    <span class="text-danger asset_details_error texterror"></span>
                                </div>									
                            </div>

                            <div class="col-sm-6 col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Purchase Date<span class="text-danger"> *</span></label>
                                    <input type="date" class="form-control" name="purchase_date">
                                    <span class="text-danger purchase_date_error texterror"></span>
                                </div>									
                            </div>
                            <div class="col-sm-6 col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Purchase Cost<span class="text-danger"> *</span></label>
                                    <input type="number" class="form-control" name="puchase_cost" placeholder="Enter purchase cost">
                                    <span class="text-danger puchase_cost_error texterror"></span>
                                </div>									
                            </div>

                            <div class="col-sm-6 col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Depreciation Rate <span class="">( % )</span><span class="text-danger"> *</span></label>
                                    <input type="number" class="form-control" readonly id="depreciation_rate" name="depreciation_rate">
                                    <span class="text-danger depreciation_rate_error texterror"></span>
                                </div>									
                            </div>

                            <div class="col-sm-6 col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Current Value<span class="text-danger"> *</span></label>
                                        <input type="number" class="form-control" name="current_value" readonly> 
                                        <span class="text-danger current_value_error texterror"></span>
                                    
                                        <!-- Button now placed separately with margin-top -->
                                        <div class="mt-2">
                                            <button type="button" class="btn btn-outline-primary btn-sm" id="show_schedule_btn">
                                                View Depreciation Schedule
                                            </button>
                                        </div>
                                    </div>
                                </div>
                              
                              
                                    <!-- <button type="button" class="btn btn-primary" id="show_schedule_btn">View Schedule</button> -->
                                    
                                    <!-- Bootstrap Modal for Depreciation Schedule -->
                                    <!-- Bootstrap Icons (Optional for icons) -->
                                    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
                                    
                                    <!-- Modal -->
                                    <div class="modal fade" id="depreciationModal" tabindex="-1" aria-labelledby="depreciationModalLabel" aria-hidden="true">
                                      <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                                        <div class="modal-content shadow-lg border-0 rounded-4 overflow-hidden">
                                    
                                          <!-- Modal Header -->
                                          <div class="modal-header bg-gradient text-white" style="background: linear-gradient(90deg, #007bff 0%, #00c6ff 100%);">
                                            <h5 class="modal-title fw-semibold" id="depreciationModalLabel">
                                              <i class="bi bi-graph-up-arrow me-2"></i>Depreciation Schedule
                                            </h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                          </div>
                                    
                                          <!-- Modal Body -->
                                          <div class="modal-body bg-light-subtle">
                                            <div class="table-responsive rounded-3">
                                              <table class="table table-bordered table-hover align-middle text-center bg-white" id="depreciation_table_modal">
                                                <thead style="background-color: #F26522;" class="fw-semibold text-dark">
                                                  <tr style="font-size: 16px;">
                                                    <th class="py-3">📅 Financial Year</th>
                                                    <th class="py-3">💸 Depreciation Amount (₹)</th>
                                                    <th class="py-3">📉 Remaining Value (₹)</th>
                                                  </tr>
                                                </thead>
                                                <tbody class="table-group-divider">
                                                  <!-- Rows will be dynamically inserted -->
                                                </tbody>
                                              </table>
                                            </div>
                                          </div>
                                    
                                          <!-- Modal Footer -->
                                          <div class="modal-footer bg-white">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                              Close
                                            </button>
                                          </div>
                                    
                                        </div>
                                      </div>
                                    </div>

                                            
                                            
                            <div class="col-md-12 mb-4" id="alert_div" style="display: none;">
                                <div class="alert alert-success d-flex align-items-center" role="alert">
									<i class="feather-check-circle flex-shrink-0 me-2"></i>
									<div id="alert_message" class="text-success">
										An example success alert with an icon
									</div>
								</div>
                            </div>

                            <div class="col-sm-6 col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Office Location<span class="text-danger"> *</span></label>
                                    <input type="text" class="form-control" name="office_location">
                                    <span class="text-danger office_location_error texterror"></span>
                                </div>									
                            </div>

                            <div class="col-sm-6 col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Vendor<span class="text-danger"> *</span></label>
                                    <input type="text" class="form-control" name="vendor">
                                    <span class="text-danger vendor_error texterror"></span>
                                </div>									
                            </div>


                          

                            <div class="col-sm-6 col-md-12">
                                <div class="mb-3">
                                    <label class="form-label">Remarks<span class="text-danger"> *</span></label>
                                    <textarea name="remarks" id="" cols="30" class="form-control" rows="2"></textarea>
                                    <span class="text-danger remarks_error texterror"></span>
                                </div>									
                            </div>

                            <div class="col-sm-6 col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Project Name<span class="text-danger"> *</span></label>
                                    <input type="text" class="form-control" name="project_name">
                                    <span class="text-danger project_name_error texterror"></span>
                                </div>									
                            </div>

                            <div class="col-sm-6 col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Project Code<span class="text-danger"> *</span></label>
                                    <input type="text" class="form-control" name="project_code">
                                    <span class="text-danger project_code_error texterror"></span>
                                </div>									
                            </div>

                            <div class="col-sm-6 col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Budget Line Item<span class="text-danger"> *</span></label>
                                    <input type="text" class="form-control" name="project_activity">
                                    <span class="text-danger project_activity_error texterror"></span>
                                </div>									
                            </div>

                            <div class="col-sm-6 col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Voucher Number<span class="text-danger"> *</span></label>
                                    <input type="text" class="form-control" name="voucher_number">
                                    <span class="text-danger voucher_number_error texterror"></span>
                                </div>									
                            </div>

                            <div class="col-sm-6 col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Voucher Date<span class="text-danger"> *</span></label>
                                    <input type="date" class="form-control" name="voucher_date">
                                    <span class="text-danger voucher_date_error  texterror"></span>
                                </div>									
                            </div>


                            
                            <div class="col-sm-6 col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Assign To<span class="text-danger"> *</span></label>
                                    <select name="assigned_user" class="js-example-basic-single select2" id="designation">
                                        <option selected value="">Select Employee</option>
                                        @foreach (App\Models\Employees::where('status', 'Y')->latest()->get() as $value)
                                        <option value="{{ $value->id }}">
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
                                    <input type="date" class="form-control" name="assigned_date" value="{{ date('Y-m-d') }}">
                                    <span class="text-danger assigned_date_error texterror"></span>
                                </div>									
                            </div>


                            <div class="col-sm-6 col-md-4">
                                <div class="mb-3">
                                    <label class="form-label">Status</label>
                                    <select class="select form-control" name="status" required>
                                        <option value="Available">Available</option>
                                        <option value="Assigned">Assigned</option>
                                        <option value="Needs Repair">Needs Repair</option>
                                        <option value="Missing">Missing</option>
                                        <!-- <option value="Disposed">Disposed</option>-->
                                    </select>
                                    <span class="text-danger error-text mt-1 d-block status_error texterror"></span>
                                </div>
                            </div>

                            <div class="col-sm-12 col-md-12">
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
                    url: "{{ route('addinventory') }}", // Replace with your actual route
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


        $.ajax({
            url: "{{ route('model_type_prefix') }}",
            type: "GET",
            data: { model_id: modelId },
            success: function (response) {
                if (response.status) {

                    // $('#asset_id').val('');

                    // let asset_id = $('#asset_idget').val();
                    // $('#asset_id').val('');

                    let inv_num;
                    if(response.inv_no == 0){
                       inv_num = 1
                    }else{
                        inv_num = (response.inv_no + 1)
                    }

                    let new_asset_id = 'UT-' + response.prefix + '-00' + inv_num;
                    $('#asset_id').val(new_asset_id);
                    console.log(new_asset_id);


                    $('#asset_prefix').val(response.prefix); // Set depreciation rate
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
    

    function fetchModelPrefix(modelId) {
    if (modelId) {
        $.ajax({
            url: "/api/model/prefix", // Or use route('model_type_prefix') if using web.php
            type: "GET",
            data: { model_id: modelId },
            success: function(response) {
                if (response.status) {
                    $('#model_name').val(response.prefix); // Populate the input field
                } else {
                    alert("Model not found!");
                }
            },
            error: function(xhr) {
                console.error(xhr);
                alert("Failed to fetch model name.");
            }
        });
    }
}


}


let depreciationScheduleGlobal = [];

function calculateCurrentValue() {
    let purchaseCost = parseFloat($('input[name="puchase_cost"]').val()) || 0;
    let depreciationRate = parseFloat($('#depreciation_rate').val()) || 0;
    let purchaseDateStr = $('input[name="purchase_date"]').val();

    if (!purchaseDateStr) {
        $('input[name="current_value"]').val('');
        $('.purchase_date_error').text('Please select the purchase date.');
        $('#alert_div').hide();
        return;
    } else {
        $('.purchase_date_error').text('');
    }

    const today = new Date();
    const purchaseDate = new Date(purchaseDateStr);
    const purchaseMonth = purchaseDate.getMonth() + 1;
    const purchaseYear = purchaseDate.getFullYear();
    const currentFYEndYear = today.getMonth() + 1 <= 3 ? today.getFullYear() : today.getFullYear() + 1;

    let currentValue = purchaseCost;
    let depreciationSchedule = [];
    let yearIndex = 0;
    let loopYear = purchaseYear;
    const firstYearHalfRate = purchaseMonth >= 10; // Oct to Mar

    while (loopYear < currentFYEndYear && currentValue > 50) {
        let effectiveRate = depreciationRate;
        if (yearIndex === 0 && firstYearHalfRate) {
            effectiveRate = depreciationRate / 2;
        }

        let depreciationAmount = currentValue * (effectiveRate / 100);
        currentValue -= depreciationAmount;
        currentValue = Math.max(currentValue, 0);

        depreciationSchedule.push({
            year: `${loopYear}-${loopYear + 1}`,
            depreciationAmount: depreciationAmount.toFixed(2),
            remainingValue: currentValue.toFixed(2)
        });

        loopYear++;
        yearIndex++;
    }

    depreciationScheduleGlobal = depreciationSchedule;
    $('input[name="current_value"]').val(currentValue.toFixed(2));

    let rateUsedText = (firstYearHalfRate)
        ? `Using <strong>50%</strong> depreciation rate (<strong>${(depreciationRate / 2).toFixed(2)}%</strong>) for the first year.`
        : `Using <strong>100%</strong> depreciation rate (<strong>${depreciationRate.toFixed(2)}%</strong>) from the first year.`;

    $('#alert_message').html(rateUsedText);
    $('#alert_div').show();
}

// Recalculate on input changes
$(document).on('input', 'input[name="puchase_cost"], #depreciation_rate, input[name="purchase_date"]', function () {
    calculateCurrentValue();
});

// Show schedule in modal on button click
$('#show_schedule_btn').on('click', function () {
    const tableBody = $('#depreciation_table_modal tbody');
    tableBody.empty();

    if (depreciationScheduleGlobal.length === 0) {
        alert("Please enter valid values to generate the depreciation schedule.");
        return;
    }

    depreciationScheduleGlobal.forEach(row => {
        tableBody.append(`
            <tr>
                <td>${row.year}</td>
                <td>₹${row.depreciationAmount}</td>
                <td>₹${row.remainingValue}</td>
            </tr>
        `);
    });

    // Show the modal
    const modal = new bootstrap.Modal(document.getElementById('depreciationModal'));
    modal.show();
});

</script>
    @endsection

    @endsection