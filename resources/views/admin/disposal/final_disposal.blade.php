@extends('layout.admin')
@section('content')


@section('css')
    <!-- DataTables CSS -->
    <link href="{{ url('') }}/datatable/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="{{ url('') }}/datatable/buttons.bootstrap5.min.css" rel="stylesheet">
@endsection

@section('js')


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


<script src="{{ url('') }}/datatable/jquery-3.7.1.min.js"></script>
<!-- Bootstrap 5 JS -->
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

<script>
$(document).ready(function () {
    console.log('Reload');

    let table = $('#datatable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('final_disposal') }}",
            dataSrc: function (json) {
                console.log("Ajax JSON Response:", json);
                return json.data;
            },
            error: function (xhr, error, thrown) {
                console.error("Ajax Load Error:", xhr.responseText);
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
            { data: 'id', name: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'disposal_date', name: 'disposal_date' },
            { data: 'disposal_method', name: 'disposal_method' },
            { data: 'recipient_name', name: 'recipient_name' },
            { data: 'recipient_contact', name: 'recipient_contact' },
            { data: 'amount_received', name: 'amount_received' },
            { data: 'mode_of_transfer', name: 'mode_of_transfer' },
            {
                data: 'supporting_documents',
                name: 'supporting_documents',
                orderable: false,
                searchable: false,
                render: function (data, type, row) {
                    if (data) {
                        return '<a href="' + data + '" download class="btn btn-sm btn-info">Download</a>';
                    } else {
                        return '<span class="text-muted">No file</span>';
                    }
                }
            },
            { data: 'final_remarks', name: 'final_remarks' },
            { data: 'status', name: 'status' },
            { data: 'action', name: 'action' }
        ],
        rowCallback: function (row, data, index) {
            $('td:eq(0)', row).html(index + 1 + table.page.info().start);
        }
    });
});

 
  
   

    $('#final_disposal_submit_form').on('submit', function (e) {
    console.log('final_disposal_submit_form');  
    e.preventDefault();
    
    let form = $(this);
    let formData = new FormData(this);
    let saveBtn = $('#saveBtn');

    saveBtn.html('<i class="spinner-border spinner-border-sm"></i> Saving...').prop('disabled', true);

    $.ajax({
        url: "{{ route('final_disposal_store') }}",
        method: "POST",
        data: formData,
        processData: false,
        contentType: false,
        
        beforeSend: function () {
            form.find('.error-text').text('');
        },
        success: function (response) {
            if (response.status === 'success') {
                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: response.message,
                    timer: 2000,
                    showConfirmButton: false
                }).then(() => {
                    table.ajax.reload(null, false); // Reload DataTable
                    $('#addasset').modal('hide');   // Close modal
                    form[0].reset();                // Reset form
                });
            }
        },
        error: function (xhr) {
            let errors = xhr.responseJSON.errors;
            if (errors) {
                $.each(errors, function (key, value) {
                    $('.' + key + '_error').text(value[0]);
                });
            }
        },
        complete: function () {
            saveBtn.html('Save').prop('disabled', false);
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
	<!-- Page Wrapper -->
    <div class="page-wrapper">
        <div class="content">
            <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
                <div class="my-auto mb-2">
                    <h2 class="mb-1">Finalized by Admin</h2>
                    <nav>
                        <ol class="breadcrumb mb-0">
                            {{-- <li class="breadcrumb-item">
                                Finalized by Admin
                            </li> --}}
                            <li class="breadcrumb-item active" aria-current="page">Finalized by Admin</li>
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
                
                @endif

                
                <div class="card-header d-flex align-items-center justify-content-between flex-wrap row-gap-3">
                    <h5>Finalized by Admin</h5>
                </div>
                <div class="card-body p-0">
                    <div class="custom-datatable-filter table-responsive">
                        <table class="table datatable table-responsive w-100 table-hover" id="datatable">
                            <thead class="thead-light">
                                <tr>
                                    <th>S/N</th>
                                    {{-- <th>Name</th> --}}
                                    <th>Disposal Date</th>
                                    <th>Disposal Method</th>
                                    <th>Recipient / Buyer Name</th>
                                    <th>Recipient Contact Info</th>
                                    <th>Amount Received (₹)</th>
                                    <th>Mode of Transfer</th>
                                    <th>Receipt / Letter</th>
                                    <th>Final Remarks</th>
                                    <th>Status</th>
                                    <th>Your Action</th>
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
    <!-- /Page Wrapper -->

    <!-- Add Employee -->
   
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
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    function confirmAction(status, requestId) {
        let actionText = status === 'approved' ? 'approve and forward' : 'decline';
        let redirectUrl = `/user/disposal/final_dispossal_assets_requests_action/${status}/${requestId}`;

        Swal.fire({
            title: `Are you sure?`,
            text: `Do you really want to ${actionText} this asset request?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: status === 'approved' ? '#28a745' : '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: status === 'approved' ? 'Yes, Approve' : 'Yes, Decline',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = redirectUrl;
            }
        });
    }
</script>


@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const methodSelect = document.getElementById('disposal_method');
        const recipientInput = document.getElementById('recipient_name');

        function toggleRecipientRequired() {
            const value = methodSelect.value;
            if (value === 'Sold' || value === 'Donated') {
                recipientInput.setAttribute('required', 'required');
            } else {
                recipientInput.removeAttribute('required');
            }
        }

        methodSelect.addEventListener('change', toggleRecipientRequired);
        toggleRecipientRequired(); // On page load
    });
</script>
@endpush
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const disposalSelect = document.getElementById('disposal_method');
        const amountField = document.getElementById('amount_received');

        function toggleAmountRequired() {
            const method = disposalSelect.value;
            if (method === 'Sold') {
                amountField.setAttribute('required', 'required');
                amountField.placeholder = 'Enter amount (₹)';
            } else {
                amountField.removeAttribute('required');
                amountField.placeholder = 'Enter 0 or N/A';
            }
        }

        disposalSelect.addEventListener('change', toggleAmountRequired);
        toggleAmountRequired(); // Run on page load
    });
</script>
@endpush

