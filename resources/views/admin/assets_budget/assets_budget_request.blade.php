@extends('layout.admin')

@section('css')
{{-- DataTables CSS --}}
<link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<link href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css" rel="stylesheet">
{{-- DataTables FixedHeader CSS --}}
<link href="https://cdn.datatables.net/fixedheader/3.3.2/css/fixedHeader.bootstrap5.min.css" rel="stylesheet">

<style>
/* Custom CSS to remove any conflicting styles, especially on the scroll body */
.dataTables_wrapper .dataTables_scrollBody {
    overflow-x: auto !important; /* Ensure horizontal scroll is enabled on the body */
}
/* FixedHeader will handle the rest, so we can remove previous custom styles */
</style>
@endsection

@section('js')
{{-- jQuery --}}
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
{{-- DataTables Core JS --}}
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
{{-- DataTables Bootstrap 5 JS --}}
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
{{-- DataTables Buttons JS --}}
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
{{-- DataTables FixedHeader JS --}}
<script src="https://cdn.datatables.net/fixedheader/3.3.2/js/dataTables.fixedHeader.min.js"></script>

<script>
$(document).ready(function () {
    const assetsBudgetTable = $('#assetsBudgetTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('assets_budget_get_data') }}",
        scrollX: true, // Enable horizontal scrolling
        scrollCollapse: true,
        fixedHeader: true,
        dom: '<"row"<"col-md-6"B><"col-md-6"f>><"row"<"col-md-6"l><"col-md-6"r>>t<"row"<"col-md-6"i><"col-md-6"p>>',
        buttons: [
            { extend: 'copy', className: 'btn btn-primary btn-sm' },
            { extend: 'csv', className: 'btn btn-success btn-sm' },
            { extend: 'excel', className: 'btn btn-info btn-sm' },
            { extend: 'pdf', className: 'btn btn-danger btn-sm' }
        ],
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'request_id', name: 'request_id' },
            { data: 'asset_type', name: 'asset_type' },
            { data: 'asset_id', name: 'asset_id' },
            { data: 'budget_requested_by', name: 'budget_requested_by' },
            {
                data: 'status',
                name: 'status',
                render: function (data, type, row) {
                    if (type === 'display') {
                        let badgeClass = '';
                        switch (data) {
                            case 'Requested':
                                badgeClass = 'bg-primary';
                                break;
                            case 'Pending':
                                badgeClass = 'bg-warning text-dark';
                                break;
                            case 'Approved':
                                badgeClass = 'bg-info';
                                break;
                            case 'Completed':
                                badgeClass = 'bg-success';
                                break;
                            case 'Non-Repairable':
                                badgeClass = 'bg-danger';
                                break;
                            case 'Rejected': // Added Rejected status
                                badgeClass = 'bg-dark';
                                break;
                            default:
                                badgeClass = 'bg-secondary';
                                break;
                        }
                        return `<span class="badge ${badgeClass}">${data}</span>`;
                    }
                    return data;
                }
            },
            { data: 'project_names', name: 'project_names' },
            { data: 'budget_items', name: 'budget_items' },
            { data: 'assigned_technician', name: 'assigned_technician' },
            { data: 'repair_cost', name: 'repair_cost' },
            { data: 'repair_description', name: 'repair_description' },
            {
                data: null, // Custom column for action buttons
                name: 'action',
                orderable: false,
                searchable: false,
                render: function (data, type, row) {
                    // Only show buttons if the status is 'Requested'
                    if (row.status === 'Requested') {
                        return `
                            <div class="d-flex gap-1">
                                <button class="btn btn-success btn-sm approve-budget-btn" data-id="${row.id}">Approved</button>
                                <button class="btn btn-danger btn-sm reject-budget-btn" data-id="${row.id}">Reject</button>
                            </div>
                        `;
                    } else {
                        // If status is not 'Requested', show 'No Action'
                        return '<span class="badge bg-secondary">No Action</span>';
                    }
                }
            }
        ]
    });

    // Handle Approved button click
    $(document).on('click', '.approve-budget-btn', function () {
        const requestId = $(this).data('id');
        const rowElement = $(this).closest('tr'); // Get the current row element

        Swal.fire({
            title: "Approve this request?",
            text: "You won't be able to revert this!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, approve it!"
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/assets_budget/update-status/${requestId}`, // New route for status update
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        status: 'Approved' // Send 'Approved' status
                    },
                    success: function (response) {
                        if (response.success) {
                            Swal.fire('Approved!', response.message, 'success');
                            // Update the row directly in the DataTable
                            // Find the row by its ID and update its data
                            const rowNode = assetsBudgetTable.row(`#row-maintenance-${response.id}`).node();
                            if (rowNode) {
                                // Update status cell
                                $(rowNode).find('.badge').remove(); // Remove old badge
                                $(rowNode).find('td:eq(5)').html(`<span class="badge bg-info">${response.new_status}</span>`); // Update with new status badge (index 5 for Status column)
                                
                                // Update action cell to 'No Action'
                                $(rowNode).find('td:eq(12)').html('<span class="badge bg-secondary">No Action</span>'); // Index 12 for Action column
                            } else {
                                // Fallback: Reload table if row not found (less efficient)
                                assetsBudgetTable.ajax.reload(null, false);
                            }
                        } else {
                            Swal.fire('Error', response.message, 'error');
                        }
                    },
                    error: function (xhr) {
                        let errorMessage = 'Could not approve request.';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        }
                        Swal.fire('Error', errorMessage, 'error');
                        console.error('AJAX Error:', xhr.responseText);
                    }
                });
            }
        });
    });

    // Handle Reject button click
    $(document).on('click', '.reject-budget-btn', function () {
        const requestId = $(this).data('id');
        const rowElement = $(this).closest('tr'); // Get the current row element

        Swal.fire({
            title: "Reject this request?",
            text: "You won't be able to revert this!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#d33",
            cancelButtonColor: "#3085d6",
            confirmButtonText: "Yes, reject it!"
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/assets_budget/update-status/${requestId}`, // New route for status update
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        status: 'Rejected' // Send 'Rejected' status
                    },
                    success: function (response) {
                        if (response.success) {
                            Swal.fire('Rejected!', response.message, 'success');
                            // Update the row directly in the DataTable
                            const rowNode = assetsBudgetTable.row(`#row-maintenance-${response.id}`).node();
                            if (rowNode) {
                                // Update status cell
                                $(rowNode).find('.badge').remove(); // Remove old badge
                                $(rowNode).find('td:eq(5)').html(`<span class="badge bg-dark">${response.new_status}</span>`); // Update with new status badge (index 5 for Status column)
                                
                                // Update action cell to 'No Action'
                                $(rowNode).find('td:eq(12)').html('<span class="badge bg-secondary">No Action</span>'); // Index 12 for Action column
                            } else {
                                // Fallback: Reload table if row not found
                                assetsBudgetTable.ajax.reload(null, false);
                            }
                        } else {
                            Swal.fire('Error', response.message, 'error');
                        }
                    },
                    error: function (xhr) {
                        let errorMessage = 'Could not reject request.';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        }
                        Swal.fire('Error', errorMessage, 'error');
                        console.error('AJAX Error:', xhr.responseText);
                    }
                });
            }
        });
    });
});
</script>
@endsection

@section('content')
<div class="page-wrapper">
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>Assets Budget Requests</h4>
                <h6>View all assets budget requests</h6>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <table class="table table-striped table-bordered w-100" id="assetsBudgetTable">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Request ID</th>
                            <th>Asset Type</th>
                            <th>Asset ID</th>
                            <th>Budget Requested By</th>
                            <th>Status</th>
                            <th>Project Names</th>
                            <th>Budget Items</th>
                            <th>Assigned Technician</th>
                            <th>Repair Cost</th>
                            <th>Repair Description</th>
                            <th>Action</th> {{-- New Action column header --}}
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection