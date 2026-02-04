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
    .action-buttons button,
    .manual-time-input button {
        margin-right: 5px;
        margin-bottom: 5px;
        white-space: nowrap;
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
    $('#dateRange').daterangepicker({
        autoUpdateInput: false,
        locale: {
            format: 'DD/MM/YYYY',
            cancelLabel: 'Clear'
        }
    });

    $('#dateRange').on('apply.daterangepicker', function (ev, picker) {
        $(this).val(picker.startDate.format('DD/MM/YYYY') + ' - ' + picker.endDate.format('DD/MM/YYYY'));
    });

    $('#dateRange').on('cancel.daterangepicker', function () {
        $(this).val('');
    });

    let table = $('#datatable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('attendance_varify') }}",
            data: function (d) {
                d.employee = $('select[name="employee"]').val();
                d.status = $('select[name="status"]').val();
                d.date_range = $('input[name="date_range"]').val();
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
            { data: 'user_id', name: 'user_id' },
            { data: 'from_check_in', name: 'from_check_in' },
            { data: 'check_in', name: 'check_in' },
            { data: 'check_out', name: 'check_out' },
            { data: 'from_check_out', name: 'from_check_out' },
            { data: 'time', name: 'time' },
            { data: 'remark', name: 'remark' },
            { data: 'status', name: 'status' },
            { data: 'action', name: 'action', orderable: false, searchable: false },
            { data: 'id', name: 'id', visible: false }
        ],
        rowCallback: function (row, data, index) {
            $('td:eq(0)', row).html(index + 1 + table.page.info().start);
        },
        drawCallback: function () {
            $('#datatable tbody tr').each(function () {
                const rowData = table.row(this).data();
                if (!rowData) return;

                const attendanceId = rowData.id;
                const checkIn = rowData.check_in;
                const checkOut = rowData.check_out;
                const $actionCell = $(this).find('td:eq(9)');
                $actionCell.empty();

                if (!checkIn && !checkOut) {
                    $actionCell.html(`
                        <div class="manual-time-input d-flex flex-column">
                            <input type="time" class="form-control form-control-sm check-in-time mb-1" data-id="${attendanceId}" placeholder="Check In">
                            <input type="time" class="form-control form-control-sm check-out-time mb-1" data-id="${attendanceId}" placeholder="Check Out">
                            <button class="btn btn-sm btn-primary submit-checkin-checkout" data-id="${attendanceId}">Submit</button>
                        </div>
                    `);
                } else if (checkIn && !checkOut) {
                    $actionCell.html(`
                        <div class="manual-time-input d-flex flex-column">
                            <input type="time" class="form-control form-control-sm check-out-time mb-1" data-id="${attendanceId}" placeholder="Check Out">
                            <button class="btn btn-sm btn-success submit-checkin-checkout" data-id="${attendanceId}">Submit</button>
                        </div>
                    `);
                } else if (checkIn && checkOut) {
                    $actionCell.html(`
                        <div class="manual-time-input d-flex flex-column">
                            <button class="btn btn-sm btn-primary edit-checkin-checkout" data-id="${attendanceId}" data-checkin="${checkIn}" data-checkout="${checkOut}"><i class="fas fa-edit"></i>
</button>
                        </div>
                    `);
                } else {
                    $actionCell.html('<span class="badge bg-secondary">No Action</span>');
                }
            });
        }
    });

    table.buttons().container().appendTo('#customButtons');
    $('#datatable_filter').appendTo('#customSearch');

    $('#filterForm').on('submit', function (e) {
        e.preventDefault();
        table.ajax.reload();
    });

    $(document).on('click', '.submit-checkin-checkout', function () {
        let attendanceId = $(this).data('id');
        let checkIn = $(`.check-in-time[data-id="${attendanceId}"]`).val();
        let checkOut = $(`.check-out-time[data-id="${attendanceId}"]`).val();
        let csrfToken = $('meta[name="csrf-token"]').attr('content');

        if (!checkIn && !checkOut) {
            alert("Please enter at least one time.");
            return;
        }

        $.ajax({
            url: "{{ route('attendence.manual_time.submit') }}",
            method: 'POST',
            data: {
                _token: csrfToken,
                attendance_id: attendanceId,
                check_in: checkIn,
                check_out: checkOut
            },
            success: function (response) {
                alert(response.message || "Time updated successfully.");
                table.ajax.reload(null, false);
            },
            error: function () {
                alert("Something went wrong while updating times.");
            }
        });
    });

    $(document).on('click', '.edit-checkin-checkout', function () {
        const attendanceId = $(this).data('id');
        const checkIn = $(this).data('checkin')?.split(' ')[1] || '';
        const checkOut = $(this).data('checkout')?.split(' ')[1] || '';

        const $cell = $(this).closest('td');
    $cell.html(`
    <div class="manual-time-input p-2 border rounded shadow-sm bg-light">
        <div class="row g-2 align-items-center mb-2">
            <div class="col-auto">
                <label class="form-label mb-0">In:</label>
                <input type="text" class="form-control form-control-sm check-in-time" 
                       data-id="${attendanceId}" value="${checkIn}" placeholder="HH:MM:SS">
            </div>
            <div class="col-auto">
                <label class="form-label mb-0">Out:</label>
                <input type="text" class="form-control form-control-sm check-out-time" 
                       data-id="${attendanceId}" value="${checkOut}" placeholder="HH:MM:SS">
            </div>
        </div>
        <div class="text-end">
            <button class="btn btn-sm btn-success submit-checkin-checkout" data-id="${attendanceId}">
                <i class="ti ti-check me-1"></i>Update
            </button>
        </div>
    </div>
`);

    });

    $(document).on('click', '.update-status-btn', function (e) {
        e.preventDefault();
        const attendanceId = $(this).data('id');
        const newStatus = $(this).data('status');
        const csrfToken = $('meta[name="csrf-token"]').attr('content');

        if (confirm(`Are you sure you want to change the status to "${$(this).text()}"?`)) {
            $.ajax({
                url: "{{ route('updateStatus') }}",
                method: 'POST',
                data: {
                    _token: csrfToken,
                    id: attendanceId,
                    status: newStatus
                },
                success: function (response) {
                    alert(response.message);
                    table.ajax.reload(null, false);
                },
                error: function () {
                    alert("Error while updating status.");
                }
            });
        }
    });
});



// Submit Manual Time
$(document).on('click', '.submit-checkin-checkout', function () {
    let attendanceId = $(this).data('id');
    let checkIn = $(`.check-in-time[data-id="${attendanceId}"]`).val();
    let checkOut = $(`.check-out-time[data-id="${attendanceId}"]`).val();
    let csrfToken = $('meta[name="csrf-token"]').attr('content');

    // ✅ Auto-convert to HH:mm:ss if HH:mm is given
    if (checkIn && checkIn.length === 5) checkIn += ':00';
    if (checkOut && checkOut.length === 5) checkOut += ':00';

    if (!checkIn || !checkOut) {
        alert("Please enter both Check-In and Check-Out times.");
        return;
    }

    $.ajax({
        url: "{{ route('attendence.manual_time.submit') }}",
        method: 'POST',
        data: {
            _token: csrfToken,
            attendance_id: attendanceId,
            check_in: checkIn,
            check_out: checkOut
        },
        success: function (response) {
            alert(response.message || "Updated.");
            $('#datatable').DataTable().ajax.reload(null, false);
        },
        error: function (xhr) {
            // ✅ Show full message in alert for debugging
            let msg = "Something went wrong.";
            if (xhr.responseJSON?.message) msg = xhr.responseJSON.message;
            alert(msg);
            console.log("Error Details:", xhr.responseJSON);
        }
    });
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
                        <div id="customButtons"></div>
                        <div id="customSearch"></div>
                    </div>

                    <table class="table datatable w-100 table-hover" id="datatable">
                        <thead class="thead-light">
                            <tr>
                                <th>S/N</th>
                                <th>Employee</th>
                                <th>From Check In</th>
                                <th>Check In</th>
                                <th>From Check Out</th>
                                <th>Check In</th>
                                <th>Elapsed Time</th>
                                <th>Remark</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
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

{{-- Delete Modal --}}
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
