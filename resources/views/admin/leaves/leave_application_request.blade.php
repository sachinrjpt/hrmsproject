@extends('layout.admin')
@section('content')

@section('css')
<link href="{{ url('') }}/datatable/dataTables.bootstrap5.min.css" rel="stylesheet">
<link href="{{ url('') }}/datatable/buttons.bootstrap5.min.css" rel="stylesheet">
<link rel="stylesheet" href="[https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css](https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css)">
@endsection

@section('js')
<script src="{{ url('') }}/datatable/jquery-3.7.1.min.js"></script>
<script src="{{ url('') }}/datatable/jquery.dataTables.min.js"></script>
<script src="{{ url('') }}/datatable/dataTables.bootstrap5.min.js"></script>
<script src="{{ url('') }}/datatable/dataTables.buttons.min.js"></script>
<script src="{{ url('') }}/datatable/buttons.bootstrap5.min.js"></script>
<script src="{{ url('') }}/datatable/jszip.min.js"></script>
<script src="[https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js](https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js)"></script>
<script src="[https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js](https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js)"></script>
<script src="{{ url('') }}/datatable/buttons.html5.min.js"></script>
<script src="{{ url('') }}/datatable/buttons.print.min.js"></script>
<script src="[https://cdn.jsdelivr.net/npm/sweetalert2@11](https://cdn.jsdelivr.net/npm/sweetalert2@11)"></script> {{-- SweetAlert2 for better UX --}}

<script>
    $(document).ready(function () {
        let table = $('#datatable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('leave_application_request') }}",
            },
            responsive: true,
            ordering: false,
            dom: 'Bfrtip',
            pageLength: 10,
            scrollX: true,
            buttons: [
                { extend: 'copy', className: 'btn btn-primary' },
                { extend: 'csv', className: 'btn btn-success' },
                { extend: 'excel', className: 'btn btn-info' },
                { extend: 'pdf', className: 'btn btn-danger' }
            ],
            columns: [
                { data: null, name: 'sn', orderable: false, searchable: false },
                { data: 'employee_name', name: 'employee_name' },
                { data: 'leave_type_name', name: 'leave_type_name' },
                { data: 'start_date', name: 'start_date' },
                { data: 'end_date', name: 'end_date' },
                { data: 'days_requested', name: 'days_requested' },
                { data: 'reason', name: 'reason' },
                { data: 'status_badge', name: 'status', orderable: false, searchable: false },
                { data: 'action', name: 'action', orderable: false, searchable: false }
            ],
            rowCallback: function (row, data, index) {
                $('td:eq(0)', row).html(index + 1 + table.page.info().start);
            }
        });

        // Approve Leave Application
        $(document).on('click', '.approve-btn', function() {
            let id = $(this).data('id');
            Swal.fire({
                title: 'Are you sure?',
                text: "You want to approve this leave application.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, approve it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "/leaves/approve/" + id,
                        method: "POST",
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function (response) {
                            if (response.status == 'success') {
                                Swal.fire(
                                    'Approved!',
                                    response.message,
                                    'success'
                                ).then(() => {
                                    table.ajax.reload(null, false);
                                });
                            } else {
                                Swal.fire('Error', response.message, 'error');
                            }
                        },
                        error: function (xhr) {
                            Swal.fire('Error', 'Could not approve leave application.', 'error');
                        }
                    });
                }
            });
        });

        // Reject Leave Application
        $(document).on('click', '.reject-btn', function() {
            let id = $(this).data('id');
            Swal.fire({
                title: 'Are you sure?',
                text: "You want to reject this leave application.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, reject it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "/leaves/reject/" + id,
                        method: "POST",
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function (response) {
                            if (response.status == 'success') {
                                Swal.fire(
                                    'Rejected!',
                                    response.message,
                                    'success'
                                ).then(() => {
                                    table.ajax.reload(null, false);
                                });
                            } else {
                                Swal.fire('Error', response.message, 'error');
                            }
                        },
                        error: function (xhr) {
                            Swal.fire('Error', 'Could not reject leave application.', 'error');
                        }
                    });
                }
            });
        });
    });
</script>
@endsection

<div class="page-wrapper">
    <div class="content">
        <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
            <div class="my-auto mb-2">
                <h2 class="mb-1">Leave Application Requests</h2>
                <nav>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item active" aria-current="page">Leave Application List</li>
                    </ol>
                </nav>
            </div>
        </div>

        <div class="card">
            <div class="card-body p-0">
                <div class="custom-datatable-filter table-responsive">
                    <table class="table datatable table-responsive w-100 table-hover" id="datatable">
                        <thead class="thead-light">
                            <tr>
                                <th>S/N</th>
                                <th>Employee Name</th>
                                <th>Leave Type</th>
                                <th>Start Date</th>
                                <th>End Date</th>
                                <th>Days Requested</th>
                                <th>Reason</th>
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
</div>

@endsection