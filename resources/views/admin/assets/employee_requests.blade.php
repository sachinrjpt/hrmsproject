@extends('layout.admin')
@section('content')

@section('css')
    <!-- DataTables CSS -->
    <link href="{{ url('') }}/datatable/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="{{ url('') }}/datatable/buttons.bootstrap5.min.css" rel="stylesheet">
    {{-- Assuming SweetAlert2 CSS is also included globally or here if needed --}}
    {{-- <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet"> --}}
    {{-- Assuming Select2 CSS is also included globally or here if needed --}}
    {{-- <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" /> --}}
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">

@endsection

@section('js')
<script src="{{ url('') }}/datatable/jquery-3.7.1.min.js"></script>
{{-- Bootstrap 5 JS is commented out, ensure it's loaded if needed for modals/dropdowns --}}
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

{{-- SweetAlert2 JS --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
{{-- Select2 JS --}}
{{-- <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script> --}}

<script>
    // Global variable for DataTable instance
    let table;

    $(document).ready(function () {
        // Initialize DataTable
        table = $('#datatable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('employee_requests') }}",
                data: function (d) {
                    d.designation = $('#designation').val(); // Pass designation filter
                    d.status = $('#status').val(); // Pass status filter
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
                { data: 'id', name: 'id' },
                { data: 'name', name: 'name' },
                { data: 'asset_types', name: 'asset_types' },
                { data: 'status', name: 'status', orderable: false, searchable: false },
                { data: 'quantity', name: 'quantity' },
                 {
                data: 'remark',
                name: 'remark',
                render: function (data) {
                    if (data && data.toLowerCase().includes('procurement request')) {
                        return `<span class="badge bg-warning text-light">Pending Procurement</span>`;
                    } else {
                        return data ?? '';
                    }
                }
            },
               @if($showAction)
                { data: 'action', name: 'action', orderable: false, searchable: false },
                @endif
            ],
            rowCallback: function (row, data, index) {
                $('td:eq(0)', row).html(index + 1 + table.page.info().start);
            }
        });

        // Initialize Select2 for initial elements (if Select2 is used)
        // $('.select2').select2();

        // Asset Index for dynamic rows in the assignment modal
        let assetIndex = 1;

        // Handle 'Add Another' button click for asset rows in assignment modal
    $('#addAssetRow').click(function () {
    const index = assetIndex++; // Use and increment index

    const assetRow = `
        <div class="row mb-3 asset-row align-items-end">
            <div class="col-md-5">
            <select name="assets[${index}][asset_type_id]" class="form-control select2 bg-light asset-type-select" data-index="${index}" required>
                    <option value="">Select Asset Type</option>
                    @foreach(App\Models\AssetType::where('status','Y')->get() as $value)
                        <option value="{{ $value->id }}">{{ $value->name }}</option>
                    @endforeach
                </select>
                <span class="text-danger asset_name_error texterror"></span>
            </div>

            <div class="col-md-5">
            <select class="form-control bg-light asset-id-select" name="assets[${index}][asset_id]" id="asset_id_${index}" required>
                    <option value="">Select Asset ID</option>
                </select>
                <span class="text-danger asset_id_error texterror"></span>
            </div>

            <div class="col-md-2 text-end">
                <button type="button" class="btn btn-outline-danger w-100 remove-asset-row">Remove</button>
            </div>
        </div>`;

    $('#asset-fields-container').append(assetRow);
});


        // Handle 'Remove' button click for dynamic asset rows
        $(document).on('click', '.remove-asset-row', function () {
            $(this).closest('.asset-row').remove();
        });

        // Handle opening the Asset Assignment Modal
        $(document).on('click', '.open-designation2-modal', function () {
    const requestId = $(this).data('id');
    const employeeId = $(this).data('employee');

    $('#designation2_request_id').val(requestId);
    $('#designation2_request_id_display').val(requestId);
    $('#employee_id').val(employeeId); // hidden input

    // Fetch full name by employee ID
    $.ajax({
        url: '/get-employee-name/' + employeeId,
        type: 'GET',
        success: function (response) {
            $('#employee_id_display').val(response.name);
        },
        error: function () {
            $('#employee_id_display').val('Name Not Found');
        }
    });

    // Set the form action dynamically
    $('#designation2Form').attr('action', '/asset/assign_asset/' + requestId);

    // Existing code to fetch asset summary remains here
    $.ajax({
        url: '/get-original-modified-assets/' + requestId,
        type: 'GET',
        success: function (response) {
           let html = '';

// Check if at least one section has data
if ((response.original && response.original.length > 0) || (response.modified && response.modified.length > 0)) {

    html += `
        <div class="fw-bold mb-2 text-info"></div>
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th colspan="2" class="text-center text-primary">📝 Original Request</th>
                        <th colspan="2" class="text-center text-warning">✏️ Modified Request</th>
                    </tr>
                    <tr>
                        <th>Asset Type</th>
                        <th>Quantity</th>
                        <th>Asset Type</th>
                        <th>Quantity</th>
                    </tr>
                </thead>
                <tbody>`;

    const maxLength = Math.max(
        response.original ? response.original.length : 0,
        response.modified ? response.modified.length : 0
    );

    for (let i = 0; i < maxLength; i++) {
        const orig = response.original?.[i] || { name: '-', quantity: '-' };
        const mod = response.modified?.[i] || { name: '-', quantity: '-' };

        html += `
            <tr>
                <td>${orig.name}</td>
                <td>${orig.quantity}</td>
                <td>${mod.name}</td>
                <td>${mod.quantity}</td>
            </tr>`;
    }

    html += `
                </tbody>
            </table>
        </div>
    `;

} else {
    html = '<div class="text-muted">No requested assets found.</div>';
}
 $('#asset-request-summary').html('<div class="alert alert-info">' + html + '</div>');
        },
        error: function () {
            $('#asset-request-summary').html('<div class="alert alert-warning">⚠️ Failed to fetch request summary.</div>');
        }
    });

    $('#designation2Modal').modal('show');
});


        // Handle 'Edit' button click for employee asset requests
        $(document).on('click', '.edit-btn', function () {
            let requestId = $(this).data('id');

            $.ajax({
                url: '/asset/edit-employee-asset-request/' + requestId,
                type: 'GET',
                success: function (response) {
                    $('#editModalContent').html(response); // Inject HTML into the modal content area
                    $('#editModal').modal('show'); // Show the edit modal
                },
                error: function () {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Failed to load edit form. Please try again.',
                    });
                }
            });
        });

        // Handle Filter Form Submission
        $('#filterForm').on('submit', function (e) {
            e.preventDefault();
            table.ajax.reload(null, false); // Reload DataTable without full page refresh
        });

        $('#asset_submit_form').on('submit', function (e) {
            e.preventDefault();
            let form = $(this);
            let formData = new FormData(this);
            let saveBtn = $('#saveBtn'); // Ensure this button exists within the form

            // Show loading state on button
            saveBtn.html('<i class="spinner-border spinner-border-sm"></i> Saving...').prop('disabled', true);

            $.ajax({
                url: "{{ route('store_asset_request') }}",
                method: "POST",
                data: formData,
                processData: false, // Important for FormData
                contentType: false, // Important for FormData
                beforeSend: function () {
                    form.find('.error-text').text(''); // Clear previous error messages
                },
                success: function (response) {
                    if (response.status === 'success') {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: response.message,
                            timer: 2000, // Auto close after 2 seconds
                            showConfirmButton: false
                        }).then(() => {
                            table.ajax.reload(null, false); // Reload DataTable
                            $('#addasset').modal('hide'); // Close Bootstrap modal (assuming 'addasset' is the ID of the modal)
                            form[0].reset(); // Reset the form
                        });
                    } else {
                        // Handle cases where status is not 'success' but no specific errors
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: response.message || 'An unknown error occurred.',
                        });
                    }
                },
                error: function (xhr) {
                    let errors = xhr.responseJSON.errors;
                    if (errors) {
                        // Display validation errors
                        $.each(errors, function (key, value) {
                            $('.' + key + '_error').text(value[0]);
                        });
                    } else {
                        // Generic error message for other AJAX errors
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'An error occurred during submission. Please try again.',
                        });
                    }
                },
                complete: function () {
                    saveBtn.html('Save').prop('disabled', false); // Restore button state
                }
            });
        });
    }); // End of main $(document).ready()

  
function fetchAssetIdsByModel(assetTypeId, assetIdSelectElement) {
    if (!assetTypeId) {
        $(assetIdSelectElement).html('<option value="">Select Asset ID</option>').prop('disabled', true);
        return;
    }

    $(assetIdSelectElement).prop('disabled', false);

    $.ajax({
        url: '/get-asset-ids-by-type/' + assetTypeId,
        type: 'GET',
        success: function (response) {
            let options = '<option value="">Select Asset ID</option>';
            if (response && response.length > 0) {
                response.forEach(function (asset) {
                    // If asset is assigned, disable the option and style it gray
                    if (asset.status === 'Assigned') {
                        options += `<option value="${asset.asset_id}" disabled style="background-color: #d3d3d3; color: #555;">${asset.asset_id} (Assigned)</option>`;
                    } else {
                        options += `<option value="${asset.asset_id}">${asset.asset_id}</option>`;
                    }
                });
            } else {
                options += '<option value="">No Asset ID Found</option>';
            }
            $(assetIdSelectElement).html(options);
        },
        error: function (xhr) {
            console.error("Error fetching asset IDs:", xhr.responseText);
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Error fetching asset IDs. Please try again.',
            });
            $(assetIdSelectElement).html('<option value="">Error loading IDs</option>').prop('disabled', true);
        }
    });
}
    
    
    // Dynamic event delegation for newly added selects
$(document).on('change', '.asset-type-select', function () {
    const assetTypeId = $(this).val();
    const row = $(this).closest('.asset-row');
    const assetIdSelect = row.find('.asset-id-select');
    fetchAssetIdsByModel(assetTypeId, assetIdSelect[0]);
});

    function confirmAction(status, requestId) {
        let actionText = status === 'approved' ? 'approve and forward' : 'decline';
        let confirmButtonText = status === 'approved' ? 'Yes, Approve' : 'Yes, Decline';
        let confirmButtonColor = status === 'approved' ? '#28a745' : '#dc3545';
        let redirectUrl = `/asset/accept-or-decline-asset-request/${status}/${requestId}`;

        Swal.fire({
            title: `Are you sure?`,
            text: `Do you really want to ${actionText} this asset request?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: confirmButtonColor,
            cancelButtonColor: '#6c757d',
            confirmButtonText: confirmButtonText,
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = redirectUrl;
            }
        });
    }

    $(document).on('click', '.view-modified-btn', function () {
    const requestId = $(this).data('id');
    $('#modifiedAssetBody').html('<p class="text-muted">Loading modified data...</p>');
    $('#modifiedAssetModal').modal('show');

    $.ajax({
        url: '/get-modified-data/' + requestId,
        type: 'GET',
      success: function (response) {
    let modalBody = $('#modifiedAssetsModalBody');
    modalBody.empty();

    if (response.length === 0) {
        modalBody.append('<p>No modified assets found.</p>');
        return;
    }

    // Start table
    let tableHTML = `
        <div class="table-responsive">
        <table class="table table-bordered">
            <thead class="table-light">
                <tr>
                    <th>S/N</th>
                    <th>Asset Type(s)</th>
                    <th>Quantity</th>
                    <th>Remark</th>
                </tr>
            </thead>
            <tbody>
    `;

    response.forEach((item, index) => {
        const assetTypes = item.asset_types.join(', ');
        tableHTML += `
            <tr>
                <td>${index + 1}</td>
                <td>${assetTypes}</td>
                <td>${item.quantity}</td>
                <td>${item.remark}</td>
            </tr>
        `;
    });

    tableHTML += `
            </tbody>
        </table>
        </div>
    `;

    modalBody.append(tableHTML);
    $('#modifiedAssetsModal').modal('show');
},
error: function () {
            $('#modifiedAssetBody').html('<p class="text-danger">Failed to fetch modified data.</p>');
        }
    });
});



$(document).on('click', '.view-assigned-assets', function () {
    const requestId = $(this).data('id');
    const modalBody = $('#assignedAssetsModalBody');

    // Show loading placeholder
    modalBody.html('<div class="text-center text-muted py-3">Loading assets...</div>');

    // Open modal early but with loading content
    $('#assignedAssetsModal').modal('show');

    // Fetch data
    $.ajax({
        url: '/get-assigned-assets/' + requestId,
        type: 'GET',
        success: function (response) {
            let html = '';

            if (response.length === 0) {
                html = '<div class="text-center text-danger py-3">No assets assigned.</div>';
            } else {
                html += `
                    <div class="table-responsive animate__animated animate__fadeIn">
                        <table class="table table-bordered mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Employee Name</th>
                                    <th>Asset Type</th>
                                    <th>Asset ID</th>
                                    <th>Assign Date</th>
                                </tr>
                            </thead>
                            <tbody>`;

                response.forEach((item, index) => {
                    const nameParts = [];
                    if (item.employee?.first_name) nameParts.push(item.employee.first_name);
                    if (item.employee?.middle_name) nameParts.push(item.employee.middle_name);
                    if (item.employee?.last_name) nameParts.push(item.employee.last_name);

                    const employeeName = nameParts.join(' ') || 'N/A';

                    html += `
                        <tr>
                            <td>${index + 1}</td>
                            <td>${employeeName}</td>
                            <td>${item.asset_type?.name || 'N/A'}</td>
                            <td>${item.asset_id}</td>
                            <td>${item.assign_date ?? 'N/A'}</td>
                        </tr>`;
                });

                html += `</tbody></table></div>`;
            }

            modalBody.html(html);
        },
        error: function () {
            modalBody.html('<div class="text-center text-danger py-3">Failed to load assigned assets.</div>');
        }
    });
});




$(document).on('click', '.view-received-assets', function () {
    const requestId = $(this).data('id');
    const modalBody = $('#receivedAssetsModalBody');
    modalBody.html('<p class="text-muted">Loading received assets...</p>');

    $.ajax({
        url: '/get-received-assets/' + requestId,
        type: 'GET',
        success: function (response) {
            let body = '';
            if (response.length === 0) {
                body = '<p class="text-danger">No received assets found.</p>';
            } else {
                body = `
                    <div class="table-responsive animate__animated animate__fadeIn">
                        <table class="table table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Employee</th>
                                    <th>Asset Type</th>
                                    <th>Asset ID</th>
                                    <th>Assign Date</th>
                                </tr>
                            </thead>
                            <tbody>`;

                response.forEach((item, index) => {
                    let nameParts = [];
                    if (item.employee?.first_name) nameParts.push(item.employee.first_name);
                    if (item.employee?.middle_name) nameParts.push(item.employee.middle_name);
                    if (item.employee?.last_name) nameParts.push(item.employee.last_name);
                    const employeeName = nameParts.join(' ');

                    body += `
                        <tr>
                            <td>${index + 1}</td>
                            <td>${employeeName}</td>
                            <td>${item.asset_type?.name || '-'}</td>
                            <td>${item.asset_id}</td>
                            <td>${item.assign_date ?? '-'}</td>
                        </tr>`;
                });

                body += `</tbody></table></div>`;
            }

            modalBody.html(body);
            $('#receivedAssetsModal').modal('show'); // ✅ show AFTER data is ready
        },
        error: function () {
            modalBody.html('<p class="text-danger">Failed to fetch data.</p>');
            $('#receivedAssetsModal').modal('show');
        }
    });
});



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
                <h2 class="mb-1">Employee Asset Request</h2>
                <nav>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item active" aria-current="page">Employee Asset Request</li>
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

            <div class="card-header row-gap-3">
                <h5 class="mb-2">Employee Asset Request</h5>
                <p>✨ "Once you confirm, the admin will verify the request, ensuring the employee receives their assets promptly!"</p>
            </div>
            <div class="card-body p-0">
                <form id="filterForm" class="m-3 mb-0">
                    <div class="d-flex my-xl-auto right-content align-items-center flex-wrap row-gap-3">
                        <div class="dropdown me-3">
                            <select name="designation" class="js-example-basic-single select2" id="designation">
                                <option selected value="">Select Employee</option>
                                @foreach (App\Models\Employees::where('status', 'Y')->latest()->get() as $value)
                                <option value="{{ $value->id }}">
                                    {{ $value->first_name . ' ' . ($value->middle_name ? $value->middle_name . ' ' : '') . $value->last_name }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="dropdown me-3">
                            <select name="status" class="js-example-basic-single select2" id="status">
                                <option selected value="">Select Status</option>
                                <option value="requested">Employee Requested</option>
                                <option value="hr_approved">HR Approved</option>
                                <option value="hr_rejected">HR Rejected</option>
                                <option value="admin_confirmed">Confirmed</option>
                                <option value="admin_rejected">Admin Rejected</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">Filter</button>
                    </div>
                </form>
                <div class="custom-datatable-filter table-responsive">
                    <table class="table datatable table-responsive w-100 table-hover" id="datatable">
                        <thead class="thead-light">
                            <tr>
                                <th>S/N</th>
                                <th>Requested id</th>
                                <th>Employee Name</th>
                                <th>Assets</th>
                                <th>Status</th>
                                <th>Quantity</th>
                                <th>Remark</th>
                                  @if($showAction)
                                <th>Action</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            {{-- DataTables will populate this tbody --}}
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /Page Wrapper -->

<!-- Delete Confirmation Modal -->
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

<!-- Edit Modal Structure (empty body initially) -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content" id="editModalContent">
            <!-- Content will be loaded via AJAX -->
        </div>
    </div>
</div>

<!-- Asset Assignment Modal -->
<div class="modal fade" id="designation2Modal" tabindex="-1" aria-labelledby="designation2ModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content rounded-3">
            <div class="modal-header bg-light">
                <h5 class="modal-title" id="designation2ModalLabel">Asset Assignment Form</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <div id="asset-request-summary" class="mb-3"></div>

                <form id="designation2Form" method="POST">
                    @csrf
                    <div class="mb-3">
                        <!--<label class="form-label">Request ID</label>-->
                        <input type="hidden" class="form-control" id="designation2_request_id_display" readonly>
                        <input type="hidden" name="request_id" id="designation2_request_id">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Employee Name</label>
                        <input type="text" class="form-control" id="employee_id_display" readonly>
                        <input type="hidden" name="employee_id" id="employee_id">
                    </div>

                      {{-- Container for dynamically added asset rows --}}
                    <div id="asset-fields-container">
                        {{-- Initial asset row --}}
                        <div class="row mb-3 asset-row align-items-end">
                            <div class="col-md-5">
                                <label class="form-label">Asset Type <span class="text-danger">*</span></label>
                                <select name="assets[0][asset_type_id]" id="modelname" class="form-control select2 bg-light" onchange="fetchAssetIdsByModel(this.value, this.closest('.asset-row').querySelector('select[name*=\'[asset_id]\']'))" required>
                                    <option value="">Select Asset Type</option>
                                    @foreach(App\Models\AssetType::where('status','Y')->get() as $value)
                                    <option value="{{ $value->id }}">{{ $value->name }}</option>
                                    @endforeach
                                </select>
                                <span class="text-danger asset_name_error texterror"></span>
                            </div>

                            <div class="col-md-5">
                                <label class="form-label">Asset ID <span class="text-danger">*</span></label>
                                <select class="form-control bg-light" id="asset_id_0" name="assets[0][asset_id]" required>
                                    <option value="">Select Asset ID</option>
                                </select>
                                <span class="text-danger asset_id_error texterror"></span>
                            </div>

                            <div class="col-md-2 text-end">
                                {{-- The initial row might not need a remove button if it's always present --}}
                                <button type="button" class="btn btn-outline-danger w-100 remove-asset-row">Remove</button>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3 text-end">
                        <button type="button" class="btn btn-secondary btn-sm" id="addAssetRow">Add Another</button>
                    </div>

                    <div class="mb-3">
                        <label for="remarks" class="form-label">Remarks</label>
                        <textarea class="form-control" name="remarks" id="remarks" rows="3"></textarea>
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-primary" id="saveBtn">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>


<!-- modified data modal -->
<div class="modal fade" id="modifiedAssetsModal" tabindex="-1">
  <div class="modal-dialog modal-lg"> <!-- wider modal -->
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Modified Assets</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" id="modifiedAssetsModalBody">
        <!-- Table will be injected here -->
      </div>
    </div>
  </div>
</div>



<!-- Assigned Assets Modal -->
<div class="modal fade" id="assignedAssetsModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Assigned Assets</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" id="assignedAssetsModalBody">
        <!-- Asset list will be injected here -->
      </div>
    </div>
  </div>
</div>



<div class="modal fade" id="receivedAssetsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Received Assets</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="receivedAssetsModalBody">
                <!-- Content will be loaded here -->
            </div>
        </div>
    </div>
</div>

@endsection
