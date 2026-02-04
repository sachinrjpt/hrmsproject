@extends('layout.admin')
@section('content')


@section('css')
    <link href="{{ url('') }}/datatable/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="{{ url('') }}/datatable/buttons.bootstrap5.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css">

    <style>
        div#datatable_wrapper {
            padding: 20px !important;
            padding-top: 0px !important;
        }
        /* Adjusted button spacing */
        .action-buttons button {
            margin-right: 5px; /* Add some space between buttons */
            margin-bottom: 5px; /* For responsiveness on smaller screens */
            white-space: nowrap; /* Prevent buttons from wrapping mid-text */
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

<script src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.js"></script>


<script>
    $(document).ready(function () {
    // Initialize Date Range Picker
    $('#dateRange').daterangepicker({
        autoUpdateInput: false,
        locale: {
            format: 'DD/MM/YYYY',
            cancelLabel: 'Clear'
        }
    });

    // Update input value on date selection
    $('#dateRange').on('apply.daterangepicker', function (ev, picker) {
        $(this).val(picker.startDate.format('DD/MM/YYYY') + ' - ' + picker.endDate.format('DD/MM/YYYY'));
    });

    // Clear input value on cancel
    $('#dateRange').on('cancel.daterangepicker', function () {
        $(this).val('');
    });

});

</script>



<script>
    $(document).ready(function () {
    if ($('#datatable').length) {
        // Determine if action column should be visible
        const showActionColumn = {{ $isSecondarySupervisor ? 'true' : 'false' }};
        let columnsConfig = [
            { data: null, name: 'sn', orderable: false, searchable: false },
            { data: 'user_id', name: 'user_id' },
             { data: 'from_check_in', name: 'from_check_in' },
            { data: 'check_in', name: 'check_in' },
            { data: 'check_out', name: 'check_out' },
            { data: 'from_check_out', name: 'from_check_out' },
            { data: 'time', name: 'time' },
            { data: 'remark', name: 'remark' },
            { data: 'status', name: 'status' },
        ];

        if (showActionColumn) {
            columnsConfig.push({ data: 'action', name: 'action', orderable: false, searchable: false });
        }

        // Initialize DataTable
        let table = $('#datatable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('attendencelist') }}",
                data: function (d) {
                    d.employee = $('select[name="employee"]').val();
                    d.status = $('select[name="status"]').val();
                    d.date_range = $('input[name="date_range"]').val();
                     // Pass the secondary supervisor status to the server-side
                    d.is_secondary_supervisor = showActionColumn;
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
            columns: columnsConfig, // Use the dynamically built columns config
            rowCallback: function (row, data, index) {
                $('td:eq(0)', row).html(index + 1 + table.page.info().start);
            },
            drawCallback: function () {
                if ($('#customInfo').length) $('#datatable_info').appendTo('#customInfo');
                if ($('#customPagination').length) $('#datatable_paginate').appendTo('#customPagination');
            }
        });

        // Move DataTables buttons to custom container
        table.buttons().container().appendTo('#customButtons');

        // Move search box to custom container
        $('#datatable_filter').appendTo('#customSearch');

        // Handle form submission for filtering
        $('#filterForm').on('submit', function (e) {
            e.preventDefault();
            table.ajax.reload(); // Reload table with filters
        });

        // --- JavaScript for updating attendance status ---
        $(document).on('click', '.update-status-btn', function(e) {
            e.preventDefault();
            const attendanceId = $(this).data('id');
            const newStatus = $(this).data('status');
            const csrfToken = $('meta[name="csrf-token"]').attr('content'); // Get CSRF token from meta tag

            if (!csrfToken) {
                console.error("CSRF token not found. Please add <meta name='csrf-token' content='{{ csrf_token() }}'> to your <head> section.");
                alert("CSRF token missing. Cannot update status.");
                return;
            }

            if (confirm(`Are you sure you want to change the status to "${$(this).text()}"?`)) {
                $.ajax({
                    url: "{{ route('attendance.updateStatus') }}",
                    method: 'POST',
                    data: {
                        _token: csrfToken, // Pass the CSRF token
                        id: attendanceId,
                        status: newStatus
                    },
                    success: function(response) {
                        if (response.success) {
                            alert(response.message);
                            table.ajax.reload(null, false); // Reload DataTables without resetting pagination
                        } else {
                            alert('Error: ' + response.message);
                        }
                    },
                    error: function(xhr) {
                        console.error("AJAX Error:", xhr.responseText);
                        let errorMessage = 'An error occurred while updating status.';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = 'Error: ' + xhr.responseJSON.message;
                        }
                        alert(errorMessage);
                    }
                });
            }
        });
        // --- End of JavaScript ---

    } else {
        console.error("#datatable not found!");
    }
});

</script>

<script>
    function setDeleteId(id) {
        let deleteUrl = "/delete-row/inventory/" + id;
        document.getElementById("confirm_delete").setAttribute("href", deleteUrl);
    }
</script>


@endsection

    <div class="page-wrapper">
        <div class="content">

            <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
                <div class="my-auto mb-2">
                    <h2 class="mb-1">Attendance Records</h2>
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item">
                                Attendence
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">Today Attendence Records</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between flex-wrap row-gap-3">
                    <h5>Attendance Records</h5>
                    <form id="filterForm">
                        <div class="d-flex my-xl-auto right-content align-items-center flex-wrap row-gap-3">
                            <div class="me-3">
                                        <div class="input-icon-end position-relative">
                                            <div class="date-picker-container">
                                                    <input type="text" name="date_range" id="dateRange" class="form-control" placeholder="Select date range">
                                                </div>
                                        </div>
                                </div>
                            <div class="dropdown me-3">
                                        <select name="employee" class="js-example-basic-single select2">
                                        <option selected disabled>Select Employee</option>
                                        @foreach (App\Models\Employees::where('status', 'Y')->latest()->get() as $value)
                                            <option value="{{ $value->id }}">{{ $value->first_name }} {{ $value->middle_name }} {{ $value->last_name }}</option>
                                        @endforeach
                                        </select>
                                </div>
                            <div class="dropdown me-3">
                                <select name="status" class="form-select" id="status">
                                        <option selected disabled>Select Status</option>
                                        <option value="full_day">Full Day</option>
                                        <option value="half_day">Half-Day</option>
                                        <option value="short_attendance">Short Attendance</option>
                                        <option value="absent">Absent</option>
                                </select>

                            </div>
                            <button type="submit" class="btn btn-primary">Filter</button>
                        </div>
                    </form>


                </div>
                <div class="card-body p-0">
                    <div class="custom-datatable-filter table-responsive">

                        <div class="d-flex justify-content-between align-items-center px-3">
                            <div id="customButtons"></div> <div id="customSearch"></div> </div>

                        <table class="table datatable table-responsive w-100 table-hover" id="datatable">
                            <thead class="thead-light">
                                <tr>
                                    <th>S/N</th>
                                    <th>Employee</th>
                                    <th>From Check In</th>
                                    <th>Check In</th>
                                    <th>From Check Out</th>
                                    <th>Check Out</th>
                                    <th>Elapsed Time</th>
                                    <th>Remark</th>
                                    <th>Status</th>
                                    @if ($isSecondarySupervisor)
                                        <th>Action</th> {{-- Conditionally render Action Column Header --}}
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>

                                        <div class="d-flex justify-content-between align-items-center mx-3">
                                            <div id="customInfo"></div>
                                            <div id="customPagination"></div>
                                        </div>

                    </div>
                </div>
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