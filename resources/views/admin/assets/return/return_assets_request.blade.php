@extends('layout.admin')
@section('css')
    {{-- DataTables CSS --}}
    <link href="{{ url('datatable/dataTables.bootstrap5.min.css') }}" rel="stylesheet">
    {{-- DataTables Buttons CSS (still needed for export buttons) --}}
    <link href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css" rel="stylesheet">

    {{-- Custom CSS for table scrolling and header visibility --}}
    <style>
        /*
        The DataTables 'scrollX: true' option handles most of the scrolling behavior.
        We just need to ensure the table header and body are contained properly.
        */
        .dataTables_wrapper .dataTables_scrollBody {
            overflow-x: auto;
        }
    </style>
@endsection

@section('js')
    {{-- jQuery --}}
    <script src="{{ url('datatable/jquery-3.7.1.min.js') }}"></script>
    {{-- DataTables Core JS --}}
    <script src="{{ url('datatable/jquery.dataTables.min.js') }}"></script>
    {{-- DataTables Bootstrap 5 JS --}}
    <script src="{{ url('datatable/dataTables.bootstrap5.min.js') }}"></script>
    {{-- DataTables Buttons JS --}}
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script> {{-- For Excel export --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script> {{-- For PDF export --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script> {{-- For PDF export --}}
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script> {{-- HTML5 buttons (copy, csv, excel, pdf) --}}
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script> {{-- Print button (optional) --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script> {{-- Ensure Bootstrap JS is loaded for modals --}}

    <script>
        $(document).ready(function() {
            // Shared DataTable Options for both tables
            const commonDataTableOptions = {
                processing: true,
                serverSide: true,
                ordering: false, // Disable ordering (sorting)
                pageLength: 10, // Default number of rows per page
                dom: '<"row"<"col-md-6"B><"col-md-6"f>><"row"<"col-md-6"l><"col-md-6"r>>t<"row"<"col-md-6"i><"col-md-6"p>>',
                buttons: [{
                    extend: 'copy',
                    className: 'btn btn-primary btn-sm'
                }, {
                    extend: 'csv',
                    className: 'btn btn-success btn-sm'
                }, {
                    extend: 'excel',
                    className: 'btn btn-info btn-sm'
                }, {
                    extend: 'pdf',
                    className: 'btn btn-danger btn-sm'
                }],
                scrollX: true, // Enable horizontal scrolling for the table
                scrollCollapse: true // Collapse the table's viewport when the table content is smaller than the viewport.
            };

            // Init Return Table
            const returnTable = $('#datatable').DataTable({
                ...commonDataTableOptions, // Spread common options
                ajax: "{{ route('return_assets_request') }}",
                rowId: row => 'row-return-' + row.id, // Unique ID for return table rows
                columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    orderable: false,
                    searchable: false
                }, {
                    data: 'request_id',
                    name: 'request_id'
                }, {
                    data: 'employee_name',
                    name: 'employee_name'
                }, {
                    data: 'asset_type',
                    name: 'asset_type'
                }, {
                    data: 'asset_id',
                    name: 'asset_id'
                }, {
                    data: 'status',
                    name: 'status',
                    className: 'status-cell'
                }, {
                    data: 'assign_date',
                    name: 'assign_date'
                }, {
                    data: 'return_reason',
                    name: 'return_reason',
                    className: 'reason-cell'
                }, {
                    data: 'returned_at',
                    name: 'returned_at',
                    className: 'returned-cell'
                }, {
                    data: 'action',
                    name: 'action',
                    orderable: false,
                    searchable: false,
                    className: 'action-cell'
                }, ]
            });

            const maintenanceTable = $('#maintenanceTable').DataTable({
                ...commonDataTableOptions,
                ajax: "{{ route('maintenance_assets_request') }}",
                rowId: row => 'row-maintenance-' + row.id,
                columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    orderable: false,
                    searchable: false
                }, {
                    data: 'request_id',
                    name: 'request_id'
                }, {
                    data: 'asset_type',
                    name: 'asset_type'
                }, {
                    data: 'asset_id',
                    name: 'asset_id'
                }, {
                    data: 'requested_by',
                    name: 'requested_by'
                }, {
                    data: 'request_date',
                    name: 'request_date'
                }, {
                    data: 'issue_description',
                    name: 'issue_description'
                }, {
                    data: 'status',
                    name: 'status',
                    className: 'status-cell-maintenance',
                    render: function(data, type, row) {
                        if (type === 'display') {
                            let badgeClass = '';
                            switch (data) {
                                case 'Requested':
                                    badgeClass = 'bg-primary'; // नीले रंग का बैज
                                    break;
                                case 'Pending':
                                    badgeClass = 'bg-warning'; // पीले रंग का बैज
                                    break;
                                case 'Approved':
                                    badgeClass = 'bg-info'; // हल्के नीले रंग का बैज
                                    break;
                                case 'Completed':
                                    badgeClass = 'bg-success'; // हरे रंग का बैज
                                    break;
                                case 'Non-Repairable':
                                    badgeClass = 'bg-danger'; // लाल रंग का बैज
                                    break;
                                default:
                                    badgeClass = 'bg-secondary'; // डिफ़ॉल्ट बैज
                                    break;
                            }
                            return `<span class="badge ${badgeClass}">${data}</span>`;
                        }
                        return data;
                    }
                }, {
                    data: null,
                    name: 'action',
                    orderable: false,
                    searchable: false,
                    className: 'action-cell-maintenance',
                    render: function(data, type, row) {
                        if (row.status === 'Non-Repairable' || row.status === 'Requested' || row
                            .status === 'Rejected' || row.status === 'Completed') {
                            return '<span class="badge bg-secondary">No Action</span>';
                        }

                        if (row.status === 'Approved') {
                            return `
                            <button class="btn btn-success btn-sm mark-completed-btn" data-id="${row.id}">Completed</button>
                        `;
                        }

                        return `
                        <div class="d-flex gap-1">
                            <button class="btn btn-primary btn-sm approve-btn" data-id="${row.id}">View Request</button>
                            <button class="btn btn-danger btn-sm nonrepairable-btn" data-id="${row.id}">Non-Repairable</button>
                        </div>
                        `;
                    }
                }]
            });


            // Initially show Return Assets and hide Maintenance Assets
            $('#returnAssetsSection').removeClass('d-none');
            $('#maintenanceAssetsSection').addClass('d-none');

            $('#showMaintenanceAssetsBtn').on('click', function() {
                $('#returnAssetsSection').addClass('d-none');
                $('#maintenanceAssetsSection').removeClass('d-none');
                // Crucial for fixed headers/scrolling: Redraw the table after it becomes visible
                maintenanceTable.columns.adjust().draw();
            });

            $('#showReturnAssetsBtn').on('click', function() {
                $('#maintenanceAssetsSection').addClass('d-none');
                $('#returnAssetsSection').removeClass('d-none');
                // Crucial for fixed headers/scrolling: Redraw the table after it becomes visible
                returnTable.columns.adjust().draw();
            });

            // Show Return Modal
            $(document).on('click', '.return-asset', function() {
                $('#assign_id').val($(this).data('id'));
                $('#modal_asset_type').val($(this).data('asset-type'));
                $('#modal_asset_id').val($(this).data('asset-id'));
                const returnModal = new bootstrap.Modal(document.getElementById('returnAssetModal'));
                returnModal.show();
            });

            // Submit Return Request
            $('#returnAssetForm').submit(function(e) {
                e.preventDefault();
                const formData = $(this).serialize();

                $.ajax({
                    url: "{{ route('submit_return_request') }}",
                    method: "POST",
                    data: formData,
                    success: function(response) {
                        if (response.status === 'success') {
                            Swal.fire('Returned!', response.message, 'success');
                            $('#returnAssetModal').modal('hide');

                            // Update specific row cells instantly in the RETURN table
                            const row = $('#row-return-' + response.data.id);
                            if (row.length > 0) {
                                row.find('.status-cell').text(response.data.status);
                                row.find('.reason-cell').text(response.data.return_reason);
                                row.find('.returned-cell').text(response.data.returned_at);
                                row.find('.action-cell').html(response.data.action_html);
                            } else {
                                returnTable.ajax.reload(null, false);
                            }
                        } else {
                            Swal.fire('Error', response.message, 'error');
                        }
                    },
                    error: function() {
                        Swal.fire('Error', 'Something went wrong!', 'error');
                    }
                });
            });


            // Handle View Request for Maintenance
            $(document).on('click', '.approve-btn', function() {
                const assetId = $(this).data('id');

                $.ajax({
                    url: `/maintenance-assets/${assetId}`, // Adjust route if needed
                    method: 'GET',
                    success: function(data) {
                        $('#view_request_id').val(data.request_id);
                        $('#view_asset_type').val(data.asset_type);
                        $('#view_asset_id').val(data.asset_id);
                        $('#view_requested_by').val(data.requested_by);
                        $('#view_request_date').val(data.request_date);
                        $('#view_issue_description').val(data.issue_description);
                        $('#view_status').val(data.status);

                        // Fill repair fields if already present
                        $('input[name="project_names"]').val(data.project_names);
                        $('input[name="budget_items"]').val(data.budget_items);
                        $('input[name="assigned_technician"]').val(data.assigned_technician);
                        $('input[name="repair_cost"]').val(data.repair_cost);
                        $('textarea[name="repair_description"]').val(data.repair_description);

                        const modal = new bootstrap.Modal(document.getElementById('viewRequestModal'));
                        modal.show();
                    },
                    error: function() {
                        Swal.fire('Error', 'Unable to fetch asset request details.', 'error');
                    }
                });
            });

            $('#viewRequestForm').submit(function(e) {
                e.preventDefault(); // Prevent default form submission

                const requestId = $('#view_request_id').val(); // Get the request ID
                // Status को 'Requested'ना है।
                const status = 'Requested';

                $.ajax({
                    url: `/asset/maintenance-assets/${requestId}/assetsrepairemaintenancedetails`,
                    method: 'POST',
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content'), // CSRF token
                        status: status, // 'Requested' status भेजें
                        project_names: $('input[name="project_names"]').val(),
                        budget_items: $('input[name="budget_items"]').val(),
                        assigned_technician: $('input[name="assigned_technician"]').val(),
                        repair_cost: $('input[name="repair_cost"]').val(),
                        repair_description: $('textarea[name="repair_description"]').val()
                    },
                    success: function(response) {
                        // Check for the specific success message from the server
                        if (response.message === 'Maintenance Request Forwarded successfully.') {
                            Swal.fire('Updated!', response.message, 'success');
                            $('#viewRequestModal').modal('hide');

                            // Find the row using the rowId
                            const rowId = `row-maintenance-${response.id}`;
                            const row = $(`#${rowId}`);

                            if (row.length > 0) {
                                // Update the status cell
                                row.find('.status-cell-maintenance').html(
                                    `<span class="badge bg-primary">Requested</span>`);
                                // Update the action cell to "No Action"
                                row.find('.action-cell-maintenance').html(
                                    '<span class="badge bg-secondary">No Action</span>');
                            } else {
                                // If the row is not found, reload the table
                                maintenanceTable.ajax.reload(null, false);
                            }
                        } else {
                            Swal.fire('Success', response.message, 'success');
                        }
                    },
                    error: function(xhr) {
                        let errorMessage = 'Could not update request.';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        }
                        Swal.fire('Error', errorMessage, 'error');
                        console.error('AJAX Error:', xhr.responseText);
                    }
                });
            });


            $(document).on('click', '.nonrepairable-btn', function() {
                const id = $(this).data('id');
                const rowElement = $(this).closest('tr'); // Get the current row element

                Swal.fire({
                    title: "Mark as Non-Repairable?",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Yes, update it!",
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: '/mark-nonrepairable/' + id,
                            type: 'POST',
                            data: {
                                _token: '{{ csrf_token() }}'
                            },
                            success: function(response) {
                                if (response.success) {
                                    // Update the status cell directly
                                    rowElement.find('.status-cell-maintenance').html(
                                        '<span class="badge bg-danger">Non-Repairable</span>'
                                    );
                                    // Update the action cell directly
                                    rowElement.find('.action-cell-maintenance').html(
                                        '<span class="badge bg-secondary">No Action</span>');

                                    Swal.fire('Updated!', response.message, 'success');
                                } else {
                                    Swal.fire('Error!', response.message, 'error');
                                }
                            },
                            error: function() {
                                Swal.fire('Error!', 'Something went wrong.', 'error');
                            }
                        });
                    }
                });
            });



            $(document).on('click', '.mark-completed-btn', function() {
                let id = $(this).data('id');
                const rowElement = $(this).closest('tr'); // The clicked row

                Swal.fire({
                    title: "Mark as Completed?",
                    text: "This action cannot be undone!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "Yes, complete it!"
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: `/maintenance-assets/${id}/complete`,
                            method: 'POST',
                            data: {
                                _token: $('meta[name="csrf-token"]').attr('content')
                            },
                            success: function(response) {
                                if (response.success) {
                                    Swal.fire(
                                        'Completed!',
                                        'The maintenance has completed.',
                                        'success'
                                    );

                                    // Directly update the cells in the current row
                                    rowElement.find('.status-cell-maintenance').html(
                                        '<span class="badge bg-success">Completed</span>'
                                    );
                                    rowElement.find('.action-cell-maintenance').html(
                                        '<span class="badge bg-secondary">No Action</span>'
                                    );

                                } else {
                                    Swal.fire('Failed!', response.message || 'Failed to update status.',
                                        'error');
                                }
                            },
                            error: function(xhr) {
                                let errorMessage = 'Something went wrong. Please try again.';
                                if (xhr.responseJSON?.message) {
                                    errorMessage = xhr.responseJSON.message;
                                }
                                Swal.fire('Error!', errorMessage, 'error');
                            }
                        });
                    }
                });
            });


        });


        $(document).ready(function() {
            $('#addRepairFieldsBtn').on('click', function() {
                $('#repairFieldsContainer').slideDown();
                $(this).hide(); // optional: hide button after adding
            });
        });
    </script>
@endsection

@section('content')
    <div class="page-wrapper">
        <div class="content">
            <div class="my-auto mb-2">
                <h2 class="mb-1">Assets Return/Maintenance Request</h2>
                <nav>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item active" aria-current="page">Assets Return/Maintenance Request</li>
                    </ol>
                </nav>
            </div>
            <div class="d-flex justify-content-end mb-4 gap-2">
                <button class="btn btn-primary" id="showReturnAssetsBtn">Assets Return Requests</button>
                <button class="btn btn-info" id="showMaintenanceAssetsBtn">Assets Maintenance Requests</button>
            </div>

            <div class="card" id="returnAssetsSection">
                <div class="card-header">
                    <h5 class="mb-0">Assets Return Requests</h5>
                </div>
                <div class="card-body">
                    <table class="table table-striped table-bordered w-100" id="datatable">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Request Id</th>
                                <th>Employee</th>
                                <th>Asset Type</th>
                                <th>Asset ID</th>
                                <th>Status</th>
                                <th>Assigned Date</th>
                                <th>Return Reason</th>
                                <th>Returned Request Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>

            <div class="card d-none" id="maintenanceAssetsSection">
                <div class="card-header">
                    <h5 class="mb-0">Assets Maintenance Requests</h5>
                </div>
                <div class="card-body">
                    <table class="table table-striped table-bordered w-100" id="maintenanceTable">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Request ID</th>
                                <th>Asset Type</th>
                                <th>Asset ID</th>
                                <th>Requested By</th>
                                <th>Request Date</th>
                                <th>Issue Description</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="returnAssetModal" tabindex="-1" aria-labelledby="returnAssetModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="returnAssetForm">
                    @csrf
                    <input type="hidden" name="assign_id" id="assign_id">
                    <div class="modal-header">
                        <h5 class="modal-title" id="returnAssetModalLabel">Return Asset</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Asset Type</label>
                            <input type="text" id="modal_asset_type" class="form-control" disabled>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Asset ID</label>
                            <input type="text" id="modal_asset_id" class="form-control" disabled>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Condition</label>
                            <select class="form-select" name="condition" required>
                                <option value="">Select Reason</option>
                                <option value="Good">Good</option>
                                <option value="Damaged">Damaged</option>
                                <option value="Missing">Missing</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Comments</label>
                            <textarea id="comments" class="form-control" name="comments" rows="4"></textarea>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Submit Return</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="viewRequestModal" tabindex="-1" aria-labelledby="viewRequestModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form id="viewRequestForm">
                    @csrf
                    <input type="hidden" name="maintenance_db_id" id="maintenance_db_id">

                    <div class="modal-header">
                        <h5 class="modal-title" id="viewRequestModalLabel">Maintenance Request Details</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body row g-3 px-3">
                        <div class="col-md-6">
                            <label class="form-label">Request ID</label>
                            <input type="text" id="view_request_id" class="form-control" disabled>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Asset Type</label>
                            <input type="text" id="view_asset_type" class="form-control" disabled>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Asset ID</label>
                            <input type="text" id="view_asset_id" class="form-control" disabled>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Requested By</label>
                            <input type="text" id="view_requested_by" class="form-control" disabled>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Request Date</label>
                            <input type="text" id="view_request_date" class="form-control" disabled>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Issue Description</label>
                            <textarea id="view_issue_description" class="form-control" rows="3" disabled></textarea>
                        </div>
                        <div class="col-12">
                            <button type="button" class="btn btn-outline-primary" id="addRepairFieldsBtn">
                                Add Repair Details
                            </button>
                        </div>

                        <div id="repairFieldsContainer" class="row g-3 mt-2 px-2" style="display: none;">
                            <div class="col-md-6">
                                <label class="form-label">Project Name</label>
                                <input type="text" name="project_names" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Budget Items</label>
                                <input type="text" name="budget_items" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Assigned Technician</label>
                                <input type="text" name="assigned_technician" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Repair Cost (₹)</label>
                                <input type="number" name="repair_cost" step="0.01" class="form-control">
                            </div>
                            <div class="col-md-12">
                                <label class="form-label">Repair Description</label>
                                <textarea name="repair_description" class="form-control" rows="3"></textarea>
                            </div>
                            <div class="col-md-6">
                                <input type="hidden" name="status" id="view_status" value="Requested">


                            </div>

                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-success">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection