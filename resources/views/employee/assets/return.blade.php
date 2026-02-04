@extends('layout.admin')
@section('content')

@section('css')
<link href="{{ url('datatable/dataTables.bootstrap5.min.css') }}" rel="stylesheet">
@endsection

@section('js')
<script src="{{ url('datatable/jquery-3.7.1.min.js') }}"></script>
<script src="{{ url('datatable/jquery.dataTables.min.js') }}"></script>
<script src="{{ url('datatable/dataTables.bootstrap5.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script> {{-- Ensure Bootstrap JS is loaded for modals --}}


<script>
$(document).ready(function () {
    // Initialize DataTable
    const table = $('#datatable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('assets_return') }}",
        rowId: row => 'row-' + row.id, // Sets the ID for each table row
        columns: [
            { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'request_id', name: 'request_id' },
            { data: 'asset_type', name: 'asset_type' },
            { data: 'asset_id', name: 'asset_id' },
            { data: 'status', name: 'status', className: 'status-cell' }, // Add class for easy targeting
            { data: 'assign_date', name: 'assign_date' },
            { data: 'return_reason', name: 'return_reason', className: 'reason-cell' }, // Add class
            { data: 'returned_at', name: 'returned_at', className: 'returned-cell' }, // Add class
            { data: 'condition', name: 'condition' },
            { data: 'final_returned_at', name: 'final_returned_at' },
            { data: 'action', name: 'action', orderable: false, searchable: false, className: 'action-cell' }, // Add class
        ]
    });

    // --- Return Asset Logic ---
    $(document).on('click', '.return-asset', function () {
        $('#assign_id').val($(this).data('id'));
        $('#modal_asset_type').val($(this).data('asset-type'));
        $('#modal_asset_id').val($(this).data('asset-id'));

        const returnModal = new bootstrap.Modal(document.getElementById('returnAssetModal'));
        returnModal.show();
    });

    $('#returnAssetForm').submit(function (e) {
        e.preventDefault();
        const formData = $(this).serialize();

        $.ajax({
            url: "{{ route('submit_asset_return') }}",
            method: "POST",
            data: formData,
            success: function (response) {
                if (response.status === 'success') {
                    Swal.fire('Returned!', response.message, 'success');
                    $('#returnAssetModal').modal('hide');
               
                    // Update specific row cells instantly
                    const row = $('#row-' + response.data.id);
                    if (row.length > 0) {
                        row.find('.status-cell').text(response.data.status);
                        row.find('.reason-cell').text(response.data.return_reason);
                        row.find('.returned-cell').text(response.data.returned_at);
                        row.find('.action-cell').html(response.data.action_html); // Assuming backend sends updated HTML for action
                    } else {
                        // Fallback: Reload DataTable if row not found (e.g., on different page)
                        table.ajax.reload(null, false);
                    }
                } else {
                    Swal.fire('Error', response.message, 'error');
                }
            },
            error: function () {
                Swal.fire('Error', 'Something went wrong!', 'error');
            }
        });
    });

    // --- Asset Maintenance Logic ---
    $(document).on('click', '.asset-maintenance', function () {
        $('#maintenance_assign_id').val($(this).data('id'));
        $('#maintenance_asset_type').val($(this).data('asset-type'));
        $('#maintenance_asset_id').val($(this).data('asset-id'));

        // Set hidden fields for form submission
        $('#maintenance_asset_type_hidden').val($(this).data('asset-type'));
        $('#maintenance_asset_id_hidden').val($(this).data('asset-id'));

        const maintenanceModal = new bootstrap.Modal(document.getElementById('maintenanceAssetModal'));
        maintenanceModal.show();
    });

    $('#maintenanceAssetForm').submit(function (e) {
        e.preventDefault();
        const formData = $(this).serialize();

        $.ajax({
            url: "{{ route('submit_asset_maintenance') }}",
            method: "POST",
            data: formData,
            success: function (response) {
                if (response.success) {
                    Swal.fire({
                        title: 'Submitted!',
                        text: response.message,
                        icon: 'success',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        $('#maintenanceAssetModal').modal('hide'); // Close modal
                        $('#maintenanceAssetForm')[0].reset(); // Reset form

                        // Update the row in the DataTable if present
                        const row = $('#row-' + response.data.assign_id); // Use assign_id for consistency
                        if (row.length > 0) {
                            row.find('.status-cell').text('Maintenance Pending'); // Update status cell text
                            row.find('.action-cell').html( // Update action cell HTML
                                '<span class="action-cell">' +
                                    '<button class="btn btn-sm btn-danger return-btn" disabled>Return</button> ' + // Disable return during maintenance
                                    '<span class="badge bg-warning text-dark">Maintenance Pending</span>' +
                                '</span>'
                            );
                        } else {
                            // Fallback: Reload DataTable if row not found
                            table.ajax.reload(null, false);
                        }
                    });
                } else {
                    Swal.fire('Error', response.message, 'error');
                }
            },
            error: function () {
                Swal.fire('Error', 'Something went wrong!', 'error');
            }
        });
    });
});
</script>
@endsection

@section('content')
<div class="page-wrapper">
    <div class="content">
        <div class="card">
            <div class="card-header">
                <h4>My Assigned Assets</h4>
            </div>
            <div class="card-body">
                <table class="table table-bordered" id="datatable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Request Id</th>
                            <th>Asset Type</th>
                            <th>Asset ID</th>
                            <th>Status</th>
                            <th>Assigned Date</th>
                            <th>Return Reason</th>
                            <th>Returned Request Date</th>
                            <th>Condition</th>
                            <th>Final Returned Date</th>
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
                        <label class="form-label">Return Reason</label>
                        <select class="form-select" name="return_reason" required>
                            <option value="">Select Reason</option>
                            <option value="Exit/Resignation">Exit/Resignation</option>
                            <option value="Asset Replacement">Asset Replacement</option>
                            <option value="Other">Other</option>
                        </select>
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

<div class="modal fade" id="maintenanceAssetModal" tabindex="-1" aria-labelledby="maintenanceAssetModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="maintenanceAssetForm">
                @csrf

                <input type="hidden" name="assign_id" id="maintenance_assign_id">
                <input type="hidden" name="asset_id" id="maintenance_asset_id_hidden">
                <input type="hidden" name="asset_type" id="maintenance_asset_type_hidden">

                <div class="modal-header">
                    <h5 class="modal-title" id="maintenanceAssetModalLabel">Asset Maintenance Request</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Asset Type</label>
                        <input type="text" id="maintenance_asset_type" class="form-control" disabled>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Asset ID</label>
                        <input type="text" id="maintenance_asset_id" class="form-control" disabled>
                    </div>

                    <div class="mb-3">
                        @php
                            $employee = Auth::guard('employee')->user();
                        @endphp
                        <label class="form-label">Requested By</label>
                        <input type="text" class="form-control"
                            value="{{ $employee ? $employee->first_name . ' ' . $employee->last_name : 'N/A' }}"
                            disabled>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Request Date</label>
                        <input type="text" class="form-control" value="{{ now()->format('Y-m-d') }}" disabled>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Issue Description</label>
                        <textarea class="form-control" name="issue_description" rows="3" required></textarea>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Submit Maintenance</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection