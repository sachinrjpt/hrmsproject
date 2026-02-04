@extends('layout.admin')

@section('css')
<link href="{{ url('') }}/datatable/dataTables.bootstrap5.min.css" rel="stylesheet">
<link href="{{ url('') }}/datatable/buttons.bootstrap5.min.css" rel="stylesheet">
<style>
    /* General DataTable wrapper padding */
    .dataTables_wrapper {
        padding: 20px !important;
        padding-top: 0px !important;
    }

    /* Custom Toast Notification Styles */
    .custom-toast {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 1050;
        min-width: 250px;
    }
    .custom-toast .toast-header {
        justify-content: space-between;
    }

    /* Adjust tab content padding if needed */
    .tab-content {
        padding: 20px 0; /* Add some vertical padding to the content area */
    }

    /* Improve button group spacing */
    div.dt-buttons {
        margin-bottom: 10px;
    }

    /* Align search input */
    div.dataTables_filter {
        text-align: right;
    }
    div.dataTables_filter input {
        margin-left: 0.5em;
    }
    
</style>
@endsection

@section('js')

<script src="{{ url('') }}/datatable/jquery-3.7.1.min.js"></script>
<script src="{{ url('') }}/datatable/jquery.dataTables.min.js"></script>
<script src="{{ url('') }}/datatable/dataTables.bootstrap5.min.js"></script>
<script src="{{ url('') }}/datatable/dataTables.buttons.min.js"></script>
<script src="{{ url('') }}/datatable/buttons.bootstrap5.min.js"></script>
<script src="{{ url('') }}/datatable/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script src="{{ url('') }}/datatable/buttons.html5.min.js"></script>
<script src="{{ url('') }}/datatable/buttons.print.min.js"></script>

<script>
    $(document).ready(function () {
        // Function to show custom toast message
        function showToast(title, message, type = 'success') {
            let toastClass = '';
            if (type === 'success') {
                toastClass = 'bg-success text-white';
            } else if (type === 'danger') {
                toastClass = 'bg-danger text-white';
            } else if (type === 'info') {
                toastClass = 'bg-info text-white';
            }

            let toastId = 'toast-' + Date.now();
            let toastHtml = `
                <div class="toast custom-toast align-items-center ${toastClass} border-0" role="alert" aria-live="assertive" aria-atomic="true" id="${toastId}">
                    <div class="d-flex">
                        <div class="toast-body">
                            <strong>${title}:</strong> ${message}
                        </div>
                        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                    </div>
                </div>
            `;
            $('body').append(toastHtml);
            let liveToast = new bootstrap.Toast(document.getElementById(toastId));
            liveToast.show();

            setTimeout(function() {
                liveToast.hide();
                $('#' + toastId).remove();
            }, 5000);
        }

        // Initialize DataTable for Pending Requests
        let pendingTable = $('#pendingDatatable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('compensatory_leave_requests.pending.get') }}",
                type: 'GET',
                dataType: 'json',
                error: function(xhr) {
                    showToast('Error', 'Error fetching pending data: ' + xhr.statusText, 'danger');
                    console.error(xhr.responseText);
                }
            },
            responsive: true,
            ordering: false,
            pageLength: 10,
            dom: 'Bfrtip',
            buttons: [
                { extend: 'copy', className: 'btn btn-primary' },
                { extend: 'csv', className: 'btn btn-success' },
                { extend: 'excel', className: 'btn btn-info' },
                { extend: 'pdf', className: 'btn btn-danger' }
            ],
            columns: [
                { data: null, name: 'sn', orderable: false, searchable: false },
                { data: 'employee_id', name: 'employee_id' },
                { data: 'date', name: 'date' },
                { data: 'check_in', name: 'check_in' },
                { data: 'check_out', name: 'check_out' },
                { data: 'duration', name: 'duration' },
                {
                    data: 'status',
                    name: 'status',
                    orderable: false,
                    searchable: false,
                    render: function(data, type, row) {
                        return '<span class="badge bg-warning text-white">Pending</span>'; // Always pending for this table
                    }
                },
                // { data: 'action', name: 'action', orderable: false, searchable: false }
            ],
            rowCallback: function (row, data, index) {
                $('td:eq(0)', row).html(index + 1 + pendingTable.page.info().start);
            },
            drawCallback: function () {
                $('#pendingDatatable_info').appendTo('#customInfoPending');
                $('#pendingDatatable_paginate').appendTo('#customPaginationPending');
            }
        });

        // Initialize DataTable for Approved/Rejected Requests
        let approvedRejectedTable = $('#approvedRejectedDatatable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('compensatory_leave_requests.approved_rejected.get') }}",
                type: 'GET',
                dataType: 'json',
                error: function(xhr) {
                    showToast('Error', 'Error fetching approved/rejected data: ' + xhr.statusText, 'danger');
                    console.error(xhr.responseText);
                }
            },
            responsive: true,
            ordering: false,
            pageLength: 10,
            dom: 'Bfrtip',
            buttons: [
                { extend: 'copy', className: 'btn btn-primary' },
                { extend: 'csv', className: 'btn btn-success' },
                { extend: 'excel', className: 'btn btn-info' },
                { extend: 'pdf', className: 'btn btn-danger' }
            ],
            columns: [
                { data: null, name: 'sn', orderable: false, searchable: false },
                { data: 'employee_id', name: 'employee_id' },
                { data: 'date', name: 'date' },
                { data: 'check_in', name: 'check_in' },
                { data: 'check_out', name: 'check_out' },
                { data: 'duration', name: 'duration' },
                { data: 'reporting_supervisor', name: 'reporting_supervisor' }, // Always visible for this table
                { data: 'status_date', name: 'status_date', orderable: true, searchable: false }, // Always visible for this table
                {
                    data: 'status',
                    name: 'status',
                    orderable: false,
                    searchable: false,
                    render: function(data, type, row) {
                        switch (data) {
                            case 'Approved':
                                return '<span class="badge bg-success">Approved</span>';
                            case 'Rejected':
                                return '<span class="badge bg-danger">Rejected</span>';
                            default:
                                return '<span class="badge bg-secondary">Unknown</span>';
                        }
                    }
                },
                // { data: 'action', name: 'action', orderable: false, searchable: false }
            ],
            rowCallback: function (row, data, index) {
                $('td:eq(0)', row).html(index + 1 + approvedRejectedTable.page.info().start);
            },
            drawCallback: function () {
                $('#approvedRejectedDatatable_info').appendTo('#customInfoApprovedRejected');
                $('#approvedRejectedDatatable_paginate').appendTo('#customPaginationApprovedRejected');
            }
        });

        // Event listener for tab clicks to re-draw tables (important for responsive issues)
        $('a[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
            $.fn.dataTable.tables( {visible: true, api: true} ).columns.adjust();
        });


        // Form submit for creating a new request
        $('#createForm').on('submit', function(e) {
            e.preventDefault();
            let form = $(this);
            $.ajax({
                url: "{{ route('compensatory_leave_request.store') }}",
                type: "POST",
                data: form.serialize(),
                success: function(response) {
                    if(response.success) {
                        $('#create_modal').modal('hide');
                        form[0].reset();
                        pendingTable.ajax.reload(null, false); // Reload pending table on new request
                        showToast('Success', response.message, 'success');
                    } else {
                        showToast('Error', 'Something went wrong.', 'danger');
                    }
                },
                error: function(xhr) {
                    if(xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
                        let errorMessages = '';
                        $.each(errors, function(key, value) {
                            errorMessages += value[0] + '<br>';
                        });
                        showToast('Validation Error', errorMessages, 'danger');
                    } else if (xhr.status === 409) { // Conflict status code for existing request
                        showToast('Error', xhr.responseJSON.message, xhr.responseJSON.type);
                    }
                    else {
                        showToast('Error', 'An error occurred: ' + xhr.statusText, 'danger');
                    }
                    console.error(xhr.responseText);
                }
            });
        });

        // Update status for a request (Approve/Reject)
        window.updateStatus = function(id, status) {
            if (!confirm(`Are you sure you want to ${status.toLowerCase()} this request?`)) return;

            $.ajax({
                url: "{{ route('compensatory_leave_request.status') }}",
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    id: id,
                    status: status
                },
                success: function (response) {
                    if(response.success) {
                        pendingTable.ajax.reload(null, false); // Reload pending table
                        approvedRejectedTable.ajax.reload(null, false); // Reload approved/rejected table
                        showToast('Status Update', response.message, response.type);
                    } else {
                        showToast('Error', 'Failed to update status.', 'danger');
                    }
                },
                error: function (xhr) {
                    showToast('Error', 'Failed to update status: ' + xhr.statusText, 'danger');
                    console.error(xhr.responseText);
                }
            });
        };

        // Fetch attendance on date change for the create modal
        $('input[name="date"]').on('change', function () {
            let selectedDate = $(this).val();

            if (selectedDate) {
                $.ajax({
                    url: "{{ route('compensatory_leave.attendance.fetch') }}",
                    type: "GET",
                    data: { date: selectedDate },
                    success: function (response) {
                        if (response.success) {
                            $('input[name="check_in"]').val(response.data.check_in);
                            $('input[name="check_out"]').val(response.data.check_out);
                            $('input[name="reporting_supervisor"]').val(response.data.reporting_supervisor || 'Not Assigned');
                            $('#durationDropdown').val(response.data.duration);
                        } else {
                            $('input[name="check_in"]').val('');
                            $('input[name="check_out"]').val('');
                            $('input[name="reporting_supervisor"]').val('');
                            $('#durationDropdown').val('');
                            showToast('Info', response.message, 'info');
                        }
                    },
                    error: function (xhr) {
                        showToast('Error', 'Error fetching attendance: ' + xhr.statusText, 'danger');
                        console.error(xhr.responseText);
                    }
                });
            }
        });
    });
</script>
@endsection

@section('content')
<div class="page-wrapper">
    <div class="content">
        <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
            <div class="my-auto mb-2">
                <h2 class="mb-1">Compensatory Leave</h2>
                <nav>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item active" aria-current="page">Compensatory Leave List</li>
                    </ol>
                </nav>
            </div>
            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#create_modal">
                <i class="fas fa-plus"></i> Add New Request
            </button>
        </div>

        <div class="card">
            <div class="card-body">
              <ul class="nav nav-pills custom-tabs-as-buttons" id="compensatoryLeaveTabs" role="tablist">
    <li class="nav-item me-2" role="presentation"> {{-- Added me-2 for spacing between buttons --}}
        <button class="nav-link active btn btn-primary d-flex align-items-center" id="pending-tab" data-bs-toggle="pill" data-bs-target="#pendingRequests" type="button" role="tab" aria-controls="pendingRequests" aria-selected="true">
            <i class="fas fa-hourglass-half me-2"></i> Compensatory Leave Requests
             </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link btn btn-info text-white d-flex align-items-center" id="approved-rejected-tab" data-bs-toggle="pill" data-bs-target="#approvedRejectedRequests" type="button" role="tab" aria-controls="approvedRejectedRequests" aria-selected="false">
            <i class="fas fa-clipboard-check me-2"></i> Approved / Rejected
            </button>
    </li>
</ul>

                <div class="tab-content" id="compensatoryLeaveTabsContent">
                    <div class="tab-pane fade show active" id="pendingRequests" role="tabpanel" aria-labelledby="pending-tab">
                        <div class="custom-datatable-filter table-responsive">
                            <div class="d-flex justify-content-between px-3 py-2">
                                <div id="customButtonsPending"></div>
                                <div id="customSearchPending"></div>
                            </div>
                            <table class="table table-hover table-striped table-bordered w-100" id="pendingDatatable">
                                <thead>
                                    <tr>
                                        <th>S/N</th>
                                        <th>Employee Name</th>
                                        <th>Date</th>
                                        <th>Check In</th>
                                        <th>Check Out</th>
                                        <th>Duration</th>
                                        <th>Status</th>
                                        <!--<th>Action</th>-->
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                            <div class="d-flex justify-content-between mx-3 my-2">
                                <div id="customInfoPending"></div>
                                <div id="customPaginationPending"></div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="approvedRejectedRequests" role="tabpanel" aria-labelledby="approved-rejected-tab">
                        <div class="custom-datatable-filter table-responsive">
                            <div class="d-flex justify-content-between px-3 py-2">
                                <div id="customButtonsApprovedRejected"></div>
                                <div id="customSearchApprovedRejected"></div>
                            </div>
                            <table class="table table-hover table-striped table-bordered w-100" id="approvedRejectedDatatable">
                                <thead>
                                    <tr>
                                        <th>S/N</th>
                                        <th>Employee Name</th>
                                        <th>Date</th>
                                        <th>Check In</th>
                                        <th>Check Out</th>
                                        <th>Duration</th>
                                        <th>Reporting Supervisor</th>
                                        <th>Status Date</th>
                                        <th>Status</th>
                                        <!--<th>Action</th>-->
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                            <div class="d-flex justify-content-between mx-3 my-2">
                                <div id="customInfoApprovedRejected"></div>
                                <div id="customPaginationApprovedRejected"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Create Modal (No changes needed for the modal itself, but its placement might feel better at the bottom) --}}
<div class="modal fade" id="create_modal" tabindex="-1" aria-labelledby="createModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <form id="createForm">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="createModalLabel">Add Compensatory Leave Request</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body row g-3 px-4">
                    <div class="col-md-6">
                        <label for="date" class="form-label">Date</label>
                        <input type="date" name="date" id="date" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label for="reporting_supervisor" class="form-label">Reporting Supervisor</label>
                        <input type="text" name="reporting_supervisor" id="reporting_supervisor" class="form-control" readonly>
                    </div>
                    <div class="col-md-6">
                        <label for="check_in" class="form-label">Check In</label>
                        <input type="text" name="check_in" id="check_in" class="form-control" readonly>
                    </div>
                    <div class="col-md-6">
                        <label for="check_out" class="form-label">Check Out</label>
                        <input type="text" name="check_out" id="check_out" class="form-control" readonly>
                    </div>
                    <div class="col-md-6">
                        <label for="durationDropdown" class="form-label">Duration</label>
                        <select id="durationDropdown" name="duration" class="form-control" readonly>
                            <option value="">Select Duration</option>
                            <option value="1.0">1.0 Day</option>
                            <option value="0.5">0.5 Day (Half Day)</option>
                        </select>
                    </div>
                    <div class="col-md-12">
                        <label for="reason" class="form-label">Reason (Optional)</label>
                        <textarea name="reason" id="reason" class="form-control" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Submit Request</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection