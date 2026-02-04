@extends('layout.admin')
@section('content')

@section('css')
    <link href="{{ url('') }}/datatable/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="{{ url('') }}/datatable/buttons.bootstrap5.min.css" rel="stylesheet">
    <style>
        .modal.fade .modal-dialog {
    transition: transform 0.3s ease-out;
    transform: translateY(-20px);
}
.modal.show .modal-dialog {
    transform: translateY(0);
}

    </style>
@endsection

@section('js')

<script src="{{ url('') }}/datatable/jquery-3.7.1.min.js"></script>
{{-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script> --}}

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

    let table = $('#datatable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('assets_requests') }}",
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
            { data: 'created_at', name: 'created_at' },
            { data: 'asset_types', name: 'asset_types' },
            { data: 'status', name: 'status', orderable: false, searchable: false },
            { data: 'quantity', name: 'quantity' },
            {
                data: 'remark',
                name: 'remark',
                render: function (data) {
                    if (data && data.toLowerCase().includes('procurement request')) {
                        return `<span class="badge bg-warning text-light">Procurement Request</span>`;
                    } else {
                        return data ?? '';
                    }
                }
            },
            { data: 'updated_at', name: 'updated_at' },
             {
        data: 'action',
        name: 'action',
        orderable: false,
        searchable: false,
        className: 'text-center'
    }
        ],
        rowCallback: function (row, data, index) {
            $('td:eq(0)', row).html(index + 1 + table.page.info().start);
        }
    });

    $('#filterForm').on('submit', function (e) {
        e.preventDefault();
        table.ajax.reload(null, false);
    });

    $('#asset_submit_form').on('submit', function (e) {
        e.preventDefault();

        let form = $(this);
        let formData = {
            asset: [],
            quantity: [],
            remark: $('textarea[name="remark"]').val()
        };

        $('.quantity_error').text('');
        let hasError = false;

        $('.singleAssetRequest').each(function () {
            let assetSelect = $(this).find('select[name="asset[]"]');
            let quantityInput = $(this).find('input[name="quantity[]"]');
            let quantityErrorSpan = $(this).find('.quantity_error');

            let assetVal = assetSelect.val();
            let quantityVal = quantityInput.val();

            if (assetVal && (quantityVal === '' || quantityVal <= 0)) {
                quantityErrorSpan.text('Please fill this quantity');
                hasError = true;
            } else if (assetVal && quantityVal > 0) {
                formData.asset.push(assetVal);
                formData.quantity.push(quantityVal);
            }
        });

        if (hasError) {
            Swal.fire({
                icon: 'error',
                title: 'Validation Error',
                text: 'Please ensure all selected assets have a valid quantity.',
            });
            return;
        }

        if (formData.asset.length === 0) {
            Swal.fire({
                icon: 'error',
                title: 'No Assets Selected',
                text: 'Please select at least one asset to request.',
            });
            return;
        }

        let saveBtn = $('#saveBtn');
        saveBtn.html('<i class="spinner-border spinner-border-sm"></i> Saving...').prop('disabled', true);

        $.ajax({
            url: "{{ route('store_asset_request') }}",
            method: "POST",
            data: {
                asset: formData.asset,
                quantity: formData.quantity,
                remark: formData.remark,
                _token: '{{ csrf_token() }}',
            },
            success: function (response) {
                if (response.status === 'unavailable') {
                    let message = '<ul style="text-align:left">';

                        response.all_assets.forEach(item => {
                            let status = '';
                            if (parseInt(item.available) === 0) {
                                status = '❌ Not Available';
                            } else if (parseInt(item.available) < parseInt(item.required)) {
                                status = '⚠️ Partially Available';
                            } else {
                                status = '✅ Available';
                            }
                        
                            message += `<li><strong>${item.asset_name}</strong> — <strong>Requested:</strong> ${item.required}, <strong>Available:</strong> ${item.available} <em>(${status})</em></li>`;
                        });
                        
                        message += '</ul>';



                    Swal.fire({
                        title: 'Some assets are out of stock!',
                        html: message + "<br>The requested asset is not available in stock. You can either request procurement or remove it from the request.",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Procure Request',
                        cancelButtonText: 'Edit'
                    }).then((result) => {
                       if (result.isConfirmed) {
    let remarkText = $('textarea[name="remark"]').val()?.trim() || 'Asset Request';

    let originalAssets = formData.asset;
    let originalQuantities = formData.quantity;

    let availableAssets = [];
    let procurementAssets = [];

    response.all_assets.forEach(item => {
        const available = parseInt(item.available);
        const required = parseInt(item.required);
        const asset_id = item.asset_id;

        // Available portion (either full or partial)
        if (available > 0) {
            const index = originalAssets.indexOf(asset_id.toString());
            if (index !== -1) {
                const usedQty = Math.min(available, parseInt(originalQuantities[index]));
                availableAssets.push({
                    asset_id: asset_id,
                    quantity: usedQty
                });
            }
        }

        // Procure remaining
        if (required > available) {
            procurementAssets.push({
                asset_id: asset_id,
                quantity: required - available
            });
        }
    });

    // ✅ Save Available Assets First
    if (availableAssets.length > 0) {
        $.ajax({
            url: "{{ route('store_asset_request') }}",
            method: "POST",
            data: {
                asset: availableAssets.map(a => a.asset_id),
                quantity: availableAssets.map(a => a.quantity),
                remark: remarkText,
                bypass_validation: true,
                _token: '{{ csrf_token() }}'
            },
            success: function (res) {
                if (res.status === 'success') {
                    Swal.fire('Available assets submitted.', '', 'success');
                    table.ajax.reload(null, false);
                }
            }
        });
    }

    // ✅ Save Procurement Request Assets
    if (procurementAssets.length > 0) {
        $.ajax({
            url: "{{ route('store_asset_request') }}",
            method: "POST",
            data: {
                asset: procurementAssets.map(a => a.asset_id),
                quantity: procurementAssets.map(a => a.quantity),
                remark: 'Procurement Request',
                bypass_validation: true,
                _token: '{{ csrf_token() }}'
            },
            success: function (res) {
                if (res.status === 'success') {
                    Swal.fire('Procurement request submitted.', '', 'success');
                    table.ajax.reload(null, false);
                    $('#addasset').modal('hide');
                    $('#asset_submit_form')[0].reset();
                    $('#assetRequestContainer').html('');
                    addAssetRow();
                }
            }
        });
    }
}

 else {
                            //response.unavailable_assets.forEach(item => {
                            //    $('select[name="asset[]"]').each(function () {
                            //        if ($(this).val() == item.asset_id) {
                            //            $(this).closest('.singleAssetRequest').remove();
                            //        }
                            //    });
                            //});
                        }
                    });
                }

                if (response.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: response.message,
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        table.ajax.reload(null, false);
                        $('#addasset').modal('hide');
                        form[0].reset();
                        $('#assetRequestContainer').html('');
                        addAssetRow();
                    });
                }
            },
            error: function (xhr) {
                let errors = xhr.responseJSON?.errors;
                if (errors) {
                    $.each(errors, function (key, value) {
                        if (key.startsWith('asset.') || key.startsWith('quantity.')) {
                            let index = key.split('.')[1];
                            $('input[name="quantity[]"]').eq(index).closest('.singleAssetRequest').find('.quantity_error').text(value[0]);
                        } else {
                            $('.' + key + '_error').text(value[0]);
                        }
                    });
                    Swal.fire("Error", "Please correct the errors in the form.", "error");
                } else {
                    Swal.fire("Error", "Something went wrong.", "error");
                }
            },
            complete: function () {
                saveBtn.html('Save').prop('disabled', false);
            }
        });
    });

});



$(document).on('click', '.acknowledge-btn', function () {
    const requestId = $(this).data('id');
    $('#acknowledgeAssetBody').html('<p class="text-muted">Loading assets...</p>');

    $.ajax({
        url: '/get-assigned-assets/' + requestId,
        method: 'GET',
        success: function (assets) {
            let html = '';
            if (assets.length === 0) {
                html = '<p class="text-danger">No unacknowledged assets found.</p>';
            } else {
                html = `<div class="table-responsive"><table class="table table-bordered">
                    <thead><tr>
                        <th>Select</th>
                        <th>Asset Type ID</th>
                        <th>Asset ID</th>
                        <th>Remarks</th>
                        <th>Assign Date</th>
                    </tr></thead><tbody>`;
                assets.forEach(asset => {
                    html += `<tr>
                        <td><input type="checkbox" name="acknowledged_assets[]" value="${asset.id}" checked></td>
                        <td>${asset.asset_type_name}</td>
                        <td>${asset.asset_id}</td>
                        <td>${asset.remarks ?? '-'}</td>
                        <td>${asset.assign_date}</td>
                    </tr>`;
                });
                html += '</tbody></table></div>';
            }

            $('#acknowledgeAssetBody').html(html);
            $('#acknowledgeModal').modal('show'); // ✅ Only call after content is fully loaded
        },
        error: function () {
            $('#acknowledgeAssetBody').html('<p class="text-danger">Failed to load assets.</p>');
            $('#acknowledgeModal').modal('show');
        }
    });
});

$('#acknowledgeForm').submit(function (e) {
    e.preventDefault();

    let form = $(this);
    let formData = form.serialize();

    $.post("{{ route('submit_acknowledgement') }}", formData, function (res) {
        if (res.status === 'success') {
            Swal.fire("Acknowledged!", "Assets have been marked as received.", "success");
            $('#acknowledgeModal').modal('hide');
            $('#datatable').DataTable().ajax.reload(null, false);
        } else {
            Swal.fire("Error", res.message, "error");
        }
    });
});

</script>


<script>
$(document).ready(function() {
    const assetRequestContainer = $('#assetRequestContainer');

    // Function to generate the HTML for a new asset row
function createAssetRowHtml() {
    let assetOptions = '';
    @foreach (App\Models\AssetType::where('status','Y')->latest()->get() as $value)
        assetOptions += `<option value="{{ $value->id }}">{{ $value->name }}</option>`;
    @endforeach

    return `
        <div class="singleAssetRequest border rounded p-3 mb-3 bg-light-subtle">
            <div class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label class="form-label mb-1">Select Asset</label>
                    <select name="asset[]" class="form-select asset-select" required>
                        <option value="">-- Select Asset --</option>
                        ${assetOptions}
                    </select>
                </div>
                <div class="col-md-5">
                    <label class="form-label mb-1">Quantity</label>
                    <input name="quantity[]" type="number" class="form-control" min="1" placeholder="Enter quantity" disabled>
                    <span class="text-danger small quantity_error mt-1 d-block"></span>
                </div>
                <div class="col-md-2 d-grid">
                    <button type="button" class="btn btn-outline-danger removeAssetRow">
                        <i class="bi bi-trash"></i> Remove
                    </button>
                </div>
            </div>
        </div>`;
}

// Disable already selected assets in all dropdowns
function updateDisabledAssets() {
    let selectedAssets = [];

    $('select[name="asset[]"]').each(function () {
        const val = $(this).val();
        if (val) selectedAssets.push(val);
    });

    $('select[name="asset[]"]').each(function () {
        const currentSelect = $(this);
        const currentValue = currentSelect.val();

        currentSelect.find('option').each(function () {
            const option = $(this);
            const val = option.val();

            if (val === "") return; // Skip placeholder

            // Disable if selected elsewhere
            if (val !== currentValue && selectedAssets.includes(val)) {
                option.prop('disabled', true).css('background-color', '#e0e0e0');
            } else {
                option.prop('disabled', false).css('background-color', '');
            }
        });
    });
}



    // Function to add a new asset row
    function addAssetRow() {
    assetRequestContainer.append(createAssetRowHtml());
    updateDisabledAssets(); // 👈 Add this line
}

    // Function to validate all existing asset rows
    function validateAssetRows() {
        let hasError = false;
        assetRequestContainer.find('.singleAssetRequest').each(function() {
            let assetSelect = $(this).find('select[name="asset[]"]');
            let quantityInput = $(this).find('input[name="quantity[]"]');
            let quantityErrorSpan = $(this).find('.quantity_error');

            // Clear previous error for this row
            quantityErrorSpan.text('');

            // Check if an asset is selected but quantity is empty or zero
            if (assetSelect.val() && (quantityInput.val() === '' || parseInt(quantityInput.val()) <= 0)) {
                quantityErrorSpan.text('Please fill this quantity');
                hasError = true;
            }
        });
        return !hasError; // Return true if no errors, false if errors exist
    }

    // --- Event Listeners ---

    // Initial call to add the first row when the document is ready
    // This ensures a row is present even if the modal isn't opened first.
    addAssetRow();

    // Event delegation for dynamically added "Remove" buttons
   $(document).on('click', '.removeAssetRow', function () {
    if (assetRequestContainer.find('.singleAssetRequest').length > 1) {
        $(this).closest('.singleAssetRequest').remove();
    } else {
        $(this).closest('.singleAssetRequest').find('select[name="asset[]"]').val('');
        $(this).closest('.singleAssetRequest').find('input[name="quantity[]"]').val('');
        $(this).closest('.singleAssetRequest').find('.quantity_error').text('');
    }
    updateDisabledAssets(); // 👈 Add this line at the end
});

    // Handle "Add Another" button click with validation
    $(document).on('click', 'button[onclick="addAssetRow()"]', function() {
        if (validateAssetRows()) {
            addAssetRow(); // If no errors, then add a new row
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Quantity Required',
                text: 'Please fill the quantity for the selected asset before adding another.',
            });
        }
    });
});





$(document).on('change', 'select[name="asset[]"]', function () {
    const row = $(this).closest('.singleAssetRequest');
    const quantityInput = row.find('input[name="quantity[]"]');

    if ($(this).val()) {
        quantityInput.prop('disabled', false);
    } else {
        quantityInput.val('').prop('disabled', true);
        row.find('.quantity_error').text('');
    }

    updateDisabledAssets(); // 👈 Add this line at the end
});




$(document).on('click', '.view-modified-btn', function () {
    const requestId = $(this).data('id');
    $('#modifiedAssetBody').html('<p class="text-muted">Loading modified data...</p>');
    $('#modifiedAssetModal').modal('show');

    $.ajax({
        url: '/get-modified-data/' + requestId, // ✅ Correct path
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



$(document).on('click', '.view-received-assets-btn', function () {
    const requestId = $(this).data('id');

    // Clear body and delay modal open until data is fetched
    $('#receivedAssetBody').html('<p class="text-muted">Loading assets...</p>');

    // Fetch received assets via AJAX
    $.ajax({
        url: '/get-received-assets/' + requestId,
        method: 'GET',
        success: function (assets) {
            let html = '';

            if (assets.length === 0) {
                html = '<p class="text-danger">No received assets found.</p>';
            } else {
                html = `
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover animate__animated animate__fadeIn">
                            <thead class="table-light">
                                <tr>
                                    <th>Asset Type</th>
                                    <th>Asset ID</th>
                                    <th>Remarks</th>
                                    <th>Assigned Date</th>
                                </tr>
                            </thead>
                            <tbody>
                `;

                assets.forEach(asset => {
                    html += `
                        <tr>
                            <td>${asset.asset_type_name}</td>
                            <td>${asset.asset_id}</td>
                            <td>${asset.remarks ?? '-'}</td>
                            <td>${asset.assign_date}</td>
                        </tr>
                    `;
                });

                html += '</tbody></table></div>';
            }

            // Set content then open modal to ensure smooth load
            $('#receivedAssetBody').html(html);
            $('#receivedAssetsModal').modal('show');
        },
        error: function () {
            $('#receivedAssetBody').html('<p class="text-danger">Failed to load assets.</p>');
            $('#receivedAssetsModal').modal('show');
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
    <div class="page-wrapper">
        <div class="content">
            <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
                <div class="my-auto mb-2">
                    <h2 class="mb-1">My Assets</h2>
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item active" aria-current="page">My Assets</li>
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
                    <h5>My Assets</h5>
                </div>
                <div class="card-body p-0">
                    <div class="custom-datatable-filter table-responsive">
                        <table class="table datatable table-responsive w-100 table-hover" id="datatable">
                            <thead class="thead-light">
                                <tr>
                                    <th>S/N</th>
                                    <th>Requested Id</th>
                                    <th>Requested date</th>
                                    <th>Assets</th>
                                    <th>Status</th>
                                    <th>Quantity</th>
                                    <th>Remark</th>
                                    <th>Approval  Date</th>
                                    <th>Action</th>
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
                <form id="asset_submit_form" action="{{ route('store_asset_request') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body pb-0">
                        <div id="assetRequestContainer">
                            {{-- Initial asset request row will be added by JavaScript --}}
                        </div>
                
                        <button type="button" onclick="addAssetRow()" class="btn btn-sm btn-secondary mb-2">+ Add Another</button>
                
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label class="form-label">Remark</label>
                                <textarea name="remark" class="form-control" rows="3"></textarea>
                                <span class="text-danger error-text remark_error"></span>
                            </div>
                        </div>
                    </div>
                
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-light border" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" id="saveBtn" class="btn btn-primary">Save</button>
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




<div class="modal fade" id="acknowledgeModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form id="acknowledgeForm">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title">Acknowledge Assets</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body" id="acknowledgeAssetBody">
          <!-- Table will be populated by JS -->
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Submit Acknowledgement</button>
        </div>
      </form>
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
      <div class="modal-body" id="receivedAssetBody">
        <p class="text-muted">Loading assets...</p>
      </div>
    </div>
  </div>
</div>


@endsection