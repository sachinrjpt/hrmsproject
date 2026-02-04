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
                url: "{{ route('disposal_requests') }}",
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
                { data: 'disposal_requested_at', name: 'disposal_requested_at' },
                { data: 'condition_before_disposal', name: 'condition_before_disposal' },
                { data: 'supporting_documents', name: 'supporting_documents' , orderable: false, searchable: false,
                    render: function(data, type, row) {
                        if (data) {
                            return '<a href="' + data + '" download class="btn btn-sm btn-info">Download</a>';
                        } else {
                            return '<span class="text-muted">No file</span>';
                        }
                    } 
                },
                {
    data: 'status',
    name: 'status',
    orderable: false,
    searchable: false,
    render: function(data, type, row) {
        switch (data) {
            case 'requested':
                return '<span class="badge badge-primary">Requested</span>';
            case 'under_review':
                return '<span class="badge badge-warning">Under Review</span>';
            case 'hr_approved':
                return '<span class="badge badge-info">FM Approved</span>';
            case 'hr_rejected':
                return '<span class="badge badge-danger">FM Rejected</span>';
            case 'admin_confirmed':
                return '<span class="badge badge-success">Approved</span>';
            case 'admin_rejected':
                return '<span class="badge" style="background-color: #800000; color: white;">Rejected</span>';
            case 'Disposed':
                return '<span class="badge badge-danger">Disposed</span>';
            default:
                return '<span class="badge badge-secondary">Unknown</span>';
        }
    }
},

            
                { data: 'reason_for_disposal', name: 'reason_for_disposal' },
                { data: 'remarks', name: 'remarks' },
                { data: 'final_action', orderable: false, searchable: false } // 👈 Add this line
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
                    <h2 class="mb-1">Initiate Disposal</h2>
                    <nav>
                        <ol class="breadcrumb mb-0">
                            {{-- <li class="breadcrumb-item">
                                Initiate Disposal
                            </li> --}}
                            <li class="breadcrumb-item active" aria-current="page">Initiate Disposal</li>
                        </ol>
                    </nav>
                </div>
                <div class="d-flex my-xl-auto right-content align-items-center flex-wrap ">
                    <div class="mb-2">
                        <a href="#" data-bs-toggle="modal" data-bs-target="#addasset" class="btn btn-primary d-flex align-items-center"><i class="ti ti-circle-plus me-2"></i>New Request</a>
                    </div>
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
                    <h5>Initiate Disposal</h5>
                </div>
                <div class="card-body p-0">
                    <div class="custom-datatable-filter table-responsive">
                        <table class="table datatable table-responsive w-100 table-hover" id="datatable">
                            <thead class="thead-light">
                                <tr>
                                    <th>S/N</th>
                                    {{-- <th>Name</th> --}}
                                    <th>Asset Name</th>
                                    <th>Assets Id</th>
                                    <th>Initiate Date</th>
                                    <th>Condition</th>
                                    <th>Supporting Documents</th>
                                    <th>Status</th>
                                    <th>Reason For Disposal</th>
                                    <th>Remark</th>
                                    <th>Final Action</th>
                                    {{-- <th>Action</th> --}}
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

    <!-- Add assets -->
    <div class="modal fade" id="addasset">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <div class="d-flex align-items-center">
                    <h4 class="modal-title me-2">New Request</h4>
                </div>
                <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal" aria-label="Close">
                    <i class="ti ti-x"></i>
                </button>
            </div>

            <form method="POST" action="{{ route('disposal_store') }}" enctype="multipart/form-data" id="disposal_submit_form">
                @csrf
                <div class="row p-3">

                    {{-- Asset Type --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Asset Type <span class="text-danger">*</span></label>
                        <select name="asset_name" id="modelname" class="form-control select2 bg-light" onchange="fetchAssetIdsByModel(this.value)" required>
                            <option value="">Select Asset Type</option>
                            @foreach(App\Models\AssetType::where('status','Y')->get() as $value)
                                <option value="{{ $value->id }}">{{ $value->name }}</option>
                            @endforeach
                        </select>
                        <span class="text-danger asset_name_error texterror"></span>
                    </div>

                    {{-- Asset ID --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Asset ID <span class="text-danger">*</span></label>
                        <select class="form-control bg-light" id="asset_id" name="asset_id" required>
                            <option value="">Select Asset ID</option>
                        </select>
                        <span class="text-danger asset_id_error texterror"></span>
                    </div>

                    {{-- Condition Before Disposal --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Condition Before Disposal <span class="text-danger">*</span></label>
                        <select name="condition_before_disposal" class="form-control select2 bg-light" id="condition_before_disposal" required>
                            <option value="" disabled selected>Select Condition</option>
                            <option value="Working">Working</option>
                            <option value="Damaged">Damaged</option>
                            <option value="Obsolete">Obsolete</option>
                            <option value="Lost">Lost</option>
                            <option value="Stolen">Stolen</option>
                        </select>
                        <span class="text-danger condition_before_disposal_error texterror"></span>
                    </div>

                    {{-- Supporting Documents --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Supporting Documents <span class="text-danger">*</span></label>
                        <input type="file" name="supporting_documents" id="supporting_documents" class="form-control" required>
                        <span class="text-danger supporting_documents_error texterror"></span>
                    </div>

                    {{-- Reason for Disposal --}}
                    <div class="col-md-12 mb-3">
                        <label class="form-label">Reason for Disposal <span class="text-danger">*</span></label>
                        <textarea name="reason_for_disposal" class="form-control" rows="2" required></textarea>
                        <span class="text-danger reason_for_disposal_error texterror"></span>
                    </div>

                    {{-- Remarks --}}
                    <div class="col-md-12 mb-3">
                        <label class="form-label">Remarks <span class="text-danger">*</span></label>
                        <textarea name="remarks" class="form-control" rows="2" required></textarea>
                        <span class="text-danger remarks_error texterror"></span>
                    </div>

                    {{-- Submit Button --}}
                    <div class="col-md-12 text-end">
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>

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


    @endsection
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    $(document).ready(function () {
        $('#invetory_form').on('submit', function (e) {
            e.preventDefault(); // Stop default form action

            let form = $(this);
            let formData = new FormData(this);
            let saveBtn = form.find('button[type="submit"]');

            // ✅ Check if asset ID is selected and not disabled
            let selectedAssetOption = $('#asset_id option:selected');
            let selectedAssetId = selectedAssetOption.val();

            if (!selectedAssetId || selectedAssetOption.is(':disabled')) {
                $('.asset_id_error').text("Please select a valid (non-disposed) Asset ID.");
                return;
            }

            // Disable button and show spinner
            saveBtn.html('<i class="spinner-border spinner-border-sm"></i> Saving...').prop('disabled', true);

            $.ajax({
                url: "{{ route('disposal_store') }}",
                method: "POST",
                data: formData,
                processData: false,
                contentType: false,
                beforeSend: function () {
                    $('.text-danger').text(''); // Clear all previous errors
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
                            window.location.href = "/asset/inventory"; // Redirect on success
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
                    saveBtn.html('Save').prop('disabled', false); // Restore button state
                }
            });
        });
    });
</script>

<script>
function fetchAssetIdsByModel(modelId) {
    if (modelId) {
        $.ajax({
            url: "{{ route('get_asset_ids_by_prefix') }}",
            type: "GET",
            data: { model_id: modelId },
            success: function (response) {
                let assetSelect = $('#asset_id');
                assetSelect.empty();
                assetSelect.append('<option value="">Select Asset ID</option>');

                if (response.asset_ids.length > 0) {
                    response.asset_ids.forEach(function (asset) {
                        let status = asset.status.toLowerCase();
                        let isDisabled = ['disposed', 'requested', 'admin_rejected'].includes(status);

                        let label = asset.asset_id;
                        let styles = {};

                        if (status === 'disposed') {
                            label += ' (Disposed)';
                            styles = {
                                color: 'red',
                                'font-weight': 'bold',
                                'background-color': '#f8d7da'
                            };
                        } else if (status === 'requested') {
                            label += ' (Requested)';
                            styles = {
                                color: 'gray',
                                'font-style': 'italic',
                                'background-color': '#f0f0f0'
                            };
                        } else if (status === 'admin_rejected') {
                            label += ' (Rejected)';
                            styles = {
                                color: '#8B0000', // dark red
                                'font-weight': 'bold',
                                'font-style': 'italic',
                                'background-color': '#f5c6cb'
                            };
                        }else if (status === 'admin_confirmed') {
                            label += ' (Approved)';
                            styles = {
    color: '#333333', // charcoal gray
    'font-weight': 'bold',
    'font-style': 'italic',
    'background-color': '#e2e3e5' // light gray background
};
                        }

                        let option = $('<option>', {
                            value: isDisabled ? "" : asset.asset_id,
                            text: label,
                            disabled: isDisabled
                        }).css(styles);

                        assetSelect.append(option);
                    });
                } else {
                    assetSelect.append('<option value="" disabled selected>No assets found</option>');
                }

                Swal.fire({
                    position: 'top-end',
                    icon: 'success',
                    title: 'Asset IDs loaded',
                    showConfirmButton: false,
                    timer: 1500,
                    toast: true
                });
            },
            error: function () {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Could not load asset IDs.'
                });
            }
        });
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