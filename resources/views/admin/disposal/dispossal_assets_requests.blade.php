@extends('layout.admin')
@section('content')


@section('css')
    <!-- DataTables CSS -->
    <link href="{{ url('') }}/datatable/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="{{ url('') }}/datatable/buttons.bootstrap5.min.css" rel="stylesheet">
@endsection

@section('js')




<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


<script src="{{ url('') }}/datatable/jquery-3.7.1.min.js"></script>
<!-- Bootstrap 5 JS -->
{{-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script> --}}

<!-- DataTables JS -->
<script src="{{ url('') }}/datatable/jquery.dataTables.min.js"></script>
<script src="{{ url('') }}/datatable/dataTables.bootstrap5.min.js"></script>

<!-- DataTables Export Buttons -->
<script src="{{ url('') }}/datatable/dataTables.buttons.min.js"></script>
<script src="{{ url('') }}/datatable/buttons.bootstrap5.min.js"></script>
<script src="{{ url('') }}/datatable/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script src="{{ url('') }}/datatable/buttons.html5.min.js"></script>
<script src="{{ url('') }}/datatable/buttons.print.min.js"></script>

<script>

    $(document).ready(function () {
        console.log('Reload');

        let table = $('#datatable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('dispossal_assets_requests') }}",
                dataSrc: function (json) {
                        console.log("Ajax JSON Response:", json); // 👈 yahan console print hoga
                        return json.data;
                    },
                    error: function (xhr, error, thrown) {
                        console.error("Ajax Load Error:", xhr.responseText);
                    }
                
            },
            responsive: true,
            ordering: false,
            dom: 'Bfrtip',
            pageLength: 10,
            buttons: [
                { extend: 'copy', className: 'btn btn-primary' },
                { extend: 'csv', className: 'btn btn-success' },
                { extend: 'excel', className: 'btn btn-info' },
                { extend: 'pdf', className: 'btn btn-danger' }
            ],
            columns: [
                { data: null, name: 'sn', orderable: false, searchable: false },
                { data: 'asset_name', name: 'asset_name' },
                { data: 'asset_id', name: 'asset_id' },
                { data: 'updated_at', name: 'updated_at' },
                { data: 'condition_before_disposal', name: 'condition_before_disposal' },
                { data: 'supporting_documents', name: 'supporting_documents' , orderable: false, searchable: false,render: function(data, type, row) {
                        if (data) {
                            return '<a href="' + data + '" download class="btn btn-sm btn-info">Download</a>';
                        } else {
                            return '<span class="text-muted">No file</span>';
                        }
                    } 
                },
                { data: 'status', name: 'status', orderable: false, searchable: false },
                { data: 'reason_for_disposal', name: 'reason_for_disposal' },
                { data: 'remarks', name: 'remarks' },
                { data: 'action', name: 'action' },
            ],
            rowCallback: function (row, data, index) {
                $('td:eq(0)', row).html(index + 1 + table.page.info().start);
            }
        });
    });

    // Filter Form Submission
    $('#filterForm').on('submit', function (e) {
        e.preventDefault();
        table.ajax.reload(null, false); // Prevent full page refresh
    });

// )};

    // Add Asset Form Submissiondispo
    $('#disposal_submit_form').on('submit', function (e) {
        consol.log('disposal_submit_form');
        e.preventDefault();
        let form = $(this);
        let formData = new FormData(this);
        let saveBtn = $('#saveBtn');

        saveBtn.html('<i class="spinner-border spinner-border-sm"></i> Saving...').prop('disabled', true);

        $.ajax({
            url: "{{ route('disposal_requests') }}",
            method: "POST",
            data: formData,
            processData: false,
            contentType: false,
            beforeSend: function () {
                form.find('.error-text').text('');
            },
            success: function (response) {
                if (response.status == 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: response.message,
                        timer: 2000, // Auto close after 2 seconds
                        showConfirmButton: false
                    }).then(() => {
                        table.ajax.reload(null, false); // Reload DataTable
                        $('#addasset').modal('hide'); // Close Bootstrap modal
                        form[0].reset(); // Reset the form
                    });
                }
            },
            error: function (xhr) {
                let errors = xhr.responseJSON.errors;
                if (errors) {
                    $.each(errors, function (key, value) {
                        $('.' + key + '_error').text(value[0]);
                    });
                }
            },
            complete: function () {
                saveBtn.html('Save').prop('disabled', false);
            }
        });
    });



</script>

<script>
    function setDeleteId(id) {
        let deleteUrl = "/delete-row/asset_type/" + id;
        document.getElementById("confirm_delete").setAttribute("href", deleteUrl);
    }
</script>


@endsection
	<!-- Page Wrapper -->
    <div class="page-wrapper">
        <div class="content">
            <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
                <div class="my-auto mb-2">
                    <h2 class="mb-1">Disposal Assets Request</h2>
                    <nav>
                        <ol class="breadcrumb mb-0">
                            {{-- <li class="breadcrumb-item">
                                Disposal Assets Request
                            </li> --}}
                            <li class="breadcrumb-item active" aria-current="page">Disposal Assets Request</li>
                        </ol>
                    </nav>
                </div>
                <div class="d-flex my-xl-auto right-content align-items-center flex-wrap ">
                   
                    <div class="head-icons ms-2">
                        <a href="javascript:void(0);" class="" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="Collapse" id="collapse-header">
                            <i class="ti ti-chevrons-up"></i>
                        </a>
                    </div>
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
                    <h5>Disposal Assets Request</h5>
                </div>
                <div class="card-body p-0">
                    <div class="custom-datatable-filter table-responsive">
                        <table class="table datatable table-responsive w-100 table-hover" id="datatable">
                            <thead class="thead-light">
                                <tr>
                                    <th>S/N</th>
                                    {{-- <th>Name</th> --}}
                                    <th>Assets Name</th>
                                    <th>Asset Id</th>
                                    <th>Approved Date</th>
                                    <th>Condition Before Disposal</th>
                                    <th>Supporting Documents</th>
                                    <th>Status</th>
                                    <th>Reason For Disposal</th>
                                    <th>Remark</th>
                                    <th>Your Action</th></th>
                               </tr>
                            </thead>
                            <tbody>
                              </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Page Wrapper -->

    <!-- Add Employee -->
   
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


    @endsection
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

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

    let purchaseDate = new Date(purchaseDateStr);
    let month = purchaseDate.getMonth() + 1; // getMonth() is 0-based
    let adjustedRate = depreciationRate;
    let usedRatePercentage = 100;

    if (month >= 4 && month <= 9) {
        // April to September → full rate
        adjustedRate = depreciationRate;
        usedRatePercentage = 100;
    } else {
        // October to March → half rate
        adjustedRate = depreciationRate / 2;
        usedRatePercentage = 50;
    }

    if (purchaseCost > 0 && adjustedRate >= 0) {
        let currentValue = purchaseCost - (purchaseCost * (adjustedRate / 100));
        $('input[name="current_value"]').val(currentValue.toFixed(2));

        // Show alert with message
        $('#alert_message').html(`Using <strong>${usedRatePercentage}%</strong> of depreciation rate (<strong>${adjustedRate.toFixed(2)}%</strong>) based on the selected purchase date.`);
        $('#alert_div').show();
    } else {
        $('input[name="current_value"]').val('');
        $('#alert_div').hide();
    }
}

// Trigger calculation when any relevant input changes
$(document).on('input', 'input[name="puchase_cost"], #depreciation_rate, input[name="purchase_date"]', function () {
    calculateCurrentValue();
});




// Initialize Select2
$(document).ready(function () {
    // $('#modelname').select2();
});


</script>



<script>
    function confirmAction(status, requestId) {
        let actionText = status === 'approved' ? 'approve and forward' : 'decline';
        let redirectUrl = `/user/disposal/dispossal_assets_requests_action/${status}/${requestId}`;

        Swal.fire({
            title: `Are you sure?`,
            text: `Do you really want to ${actionText} this asset request?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: status === 'approved' ? '#28a745' : '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: status === 'approved' ? 'Yes, Approve' : 'Yes, Decline',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = redirectUrl;
            }
        });
    }
</script>