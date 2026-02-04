{{-- resources/views/admin/assets/edit_request_modal.blade.php --}}
    <form id="updateAssetForm" method="POST" action="{{ url('/edit-employee-asset-request/'.$data->id) }}">

    @csrf
    <input type="hidden" name="id" value="{{ $data->id }}">

    <div class="modal-header">
        <h5 class="modal-title">Modify Asset Request</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
    </div>

    <div class="modal-body">
        <div class="mb-3">
            <label>Employee Name</label>
            <input type="text" name="employee_id" class="form-control"
                value="{{ $data->employee ? $data->employee->first_name . ' ' . $data->employee->last_name : 'N/A' }}" readonly>
        </div>

        <div id="asset-fields-container">
        @php
    use App\Models\AssetType;
    $selectedTypes = is_array($data->asset_type_ids) ? $data->asset_type_ids : json_decode($data->asset_type_ids, true) ?? [];
    $allTypes = AssetType::all();
@endphp

@php
    $requestedAssets = [
        [
            'asset_type_ids' => $selectedType,
            'quantity' => $data->quantity
        ]
    ];
@endphp

@foreach($requestedAssets as $index => $asset)

    <div class="row mb-3 asset-row">
        <div class="col-md-6">
            <label>Select Asset</label>
            <select name="assets[{{ $index }}][asset_type_ids]" class="form-control select2" required>
                <option value="">-- Select Asset --</option>
                @foreach($allTypes as $type)
                    <option value="{{ $type->id }}"
                        {{ (in_array($type->id, $selectedTypes) || ($asset['asset_type_ids'] ?? '') == $type->id) ? 'selected' : '' }}>
                        {{ ucfirst($type->name) }}
                    </option>
                @endforeach
            </select>
        </div>

       <div class="col-md-4">
            <label>Quantity</label>
            <input type="number" name="assets[{{ $index }}][quantity]" class="form-control"
                   value="{{ $asset['quantity'] ?? '' }}" placeholder="Enter quantity" required>
        </div>

        <div class="col-md-2 d-flex align-items-end">
            <button type="button" class="btn btn-danger remove-asset-row">Remove</button>
        </div>
    </div>
@endforeach

        </div>

        <button type="button" class="btn btn-success mt-3" id="add-another-asset">+ Add Another</button>

        <div class="mb-3 mt-3">
            <label>Remark</label>
            <textarea name="remark" class="form-control" rows="3">{{ $data->remark }}</textarea>
        </div>
    </div>

    <div class="modal-footer">
        <button type="submit" class="btn btn-primary" id="updateAssetBtn">Update</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
    </div>
</form>

<script>
    $(document).ready(function() {
        // Initialize Select2 for existing elements
        $('.select2').select2({
            dropdownParent: $('#editModal') // Ensure dropdown appears correctly in modal
        });

        // Initialize assetIndex based on the number of rows currently rendered
        // This ensures new rows added start with the correct index
        let assetIndex = $('.asset-row').length;

        $('#add-another-asset').on('click', function() {
            const newRow = `
                <div class="row mb-3 asset-row">
                    <div class="col-md-6">
                        <label>Select Asset</label>
                        <select name="assets[${assetIndex}][asset_type_ids]" class="form-control select2-new" required>
                            <option value="">-- Select Asset --</option>
                            @foreach($allTypes as $type)
                                <option value="{{ $type->id }}">
                                    {{ ucfirst($type->name) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label>Quantity</label>
                        <input type="number" name="assets[${assetIndex}][quantity]" class="form-control" placeholder="Enter quantity" required>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="button" class="btn btn-danger remove-asset-row">Remove</button>
                    </div>
                </div>
            `;
            $('#asset-fields-container').append(newRow);
            // Initialize Select2 for the newly added element
            $('.select2-new').last().select2({
                dropdownParent: $('#editModal') // Ensure dropdown appears correctly in modal
            });
            $('.select2-new').removeClass('select2-new'); // Remove the temporary class

            assetIndex++;
            // Update remove button visibility after adding a new row
            updateRemoveButtonVisibility();
        });

        // Remove asset row
        $(document).on('click', '.remove-asset-row', function() {
            $(this).closest('.asset-row').remove();
            // Update remove button visibility after removing a row
            updateRemoveButtonVisibility();
        });

        // Function to control remove button visibility
        function updateRemoveButtonVisibility() {
                    // Function to disable already selected assets in other dropdowns
        function updateAssetDropdowns() {
            let selectedValues = [];

            // Gather selected asset values
            $('.asset-row select').each(function () {
                const val = $(this).val();
                if (val) selectedValues.push(val);
            });

            // Disable selected options in all dropdowns
            $('.asset-row select').each(function () {
                const currentSelect = $(this);
                const currentValue = currentSelect.val();

                currentSelect.find('option').each(function () {
                    const option = $(this);
                    const optionVal = option.val();

                    // Skip placeholder and the currently selected value
                    if (!optionVal || optionVal === currentValue) {
                        option.prop('disabled', false);
                        return;
                    }

                    // Disable if selected in another dropdown
                    if (selectedValues.includes(optionVal)) {
                        option.prop('disabled', true);
                    } else {
                        option.prop('disabled', false);
                    }
                });
            });
        }

        // Call on page load
        updateAssetDropdowns();

        // Call on change of any select dropdown
        $(document).on('change', '.asset-row select', function () {
            updateAssetDropdowns();
        });

        // Also call after adding a new row
        $('#add-another-asset').on('click', function () {
            // existing code...
            updateAssetDropdowns(); // ← Call here too
        });

        // And after removing a row
        $(document).on('click', '.remove-asset-row', function () {
            // existing code...
            updateAssetDropdowns(); // ← Call here too
        });

            const assetRows = $('.asset-row');
            if (assetRows.length === 1) {
                // If only one row remains, hide its remove button
                assetRows.find('.remove-asset-row').hide();
            } else {
                // Otherwise, show all remove buttons
                assetRows.find('.remove-asset-row').show();
            }
        }

        // Initial call to set correct remove button visibility on load
        updateRemoveButtonVisibility();

        // Form submission
        $(document).on('submit', '#updateAssetForm', function (e) {
            e.preventDefault();
            let form = $(this);
            let submitBtn = $('#updateAssetBtn');

            submitBtn.html('<i class="spinner-border spinner-border-sm"></i> Updating...').prop('disabled', true);

            $.ajax({
                // url: '/edit-employee-asset-request/' + form.find('input[name="id"]').val(),
                url: "{{ url('/asset/edit-employee-asset-request') }}/" + form.find('input[name="id"]').val(),

                type: 'POST',
                data: form.serialize(),
               success: function (response) {
                    if (response.status === 'success') {
                        Swal.fire({
                            icon: 'success',
                            title: 'Updated',
                            text: response.message,
                            timer: 1500,
                            showConfirmButton: false
                        });
                        $('#editModal').modal('hide');
                        $('#datatable').DataTable().ajax.reload(null, false);
                    }
                },
                error: function (xhr) {
                    let errorMessage = 'Update failed. Try again.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    }
                    Swal.fire({
                        icon: 'error',
                        title: 'Failed',
                        text: errorMessage
                    });
                },
                complete: function () {
                    submitBtn.html('Update').prop('disabled', false);
                }
            });
        });
    });
</script>