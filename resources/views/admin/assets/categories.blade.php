@extends('layout.admin')
@section('content')


@section('css')
    <!-- DataTables CSS -->
    <link href="{{ url('') }}/datatable/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="{{ url('') }}/datatable/buttons.bootstrap5.min.css" rel="stylesheet">
@endsection

@section('js')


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
    let table = $('#datatable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('asset.categories') }}",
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
            { data: 'name', name: 'name' },
            { data: 'depreciation_rate', name: 'depreciation_rate' },
            { data: 'status', name: 'status', orderable: false, searchable: false },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ],
        rowCallback: function (row, data, index) {
            $('td:eq(0)', row).html(index + 1 + table.page.info().start);
        }
    });

    // Filter Form Submission
    $('#filterForm').on('submit', function (e) {
        e.preventDefault();
        table.ajax.reload(null, false); // Prevent full page refresh
    });

    // Add Asset Form Submission
    $('#addEmployeeForm').on('submit', function (e) {
        e.preventDefault();
        let form = $(this);
        let formData = new FormData(this);
        let saveBtn = $('#saveBtn');

        saveBtn.html('<i class="spinner-border spinner-border-sm"></i> Saving...').prop('disabled', true);

        $.ajax({
            url: "{{ route('category_store') }}",
            method: "POST",
            data: formData,
            processData: false,
            contentType: false,
            beforeSend: function () {
                form.find('.error-text').text('');
            },
            success: function (response) {
                if (response.status == 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: response.message,
                        timer: 2000, // Auto close after 2 seconds
                        showConfirmButton: false
                    }).then(() => {
                        table.ajax.reload(null, false); // Reload DataTable
                        $('#addasset').modal('hide'); // Close Bootstrap modal
                        form[0].reset(); // Reset the form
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
});



</script>

<script>
    function setDeleteId(id) {
        let deleteUrl = "/delete-row/asset_category/" + id;
        document.getElementById("confirm_delete").setAttribute("href", deleteUrl);
    }
</script>
@endsection

	<!-- Page Wrapper -->
    <div class="page-wrapper">
        <div class="content">
            <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
                <div class="my-auto mb-2">
                    <h2 class="mb-1">Asset Type Categories</h2>
                    <nav>
                        <ol class="breadcrumb mb-0">
                            {{-- <li class="breadcrumb-item">
                                Asset Type
                            </li> --}}
                            <li class="breadcrumb-item active" aria-current="page">Asset Type Categories List</li>
                        </ol>
                    </nav>
                </div>
                <div class="d-flex my-xl-auto right-content align-items-center flex-wrap ">
                    <div class="mb-2">
                        <a href="#" data-bs-toggle="modal" data-bs-target="#addasset" class="btn btn-primary d-flex align-items-center"><i class="ti ti-circle-plus me-2"></i>New Category</a>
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
                    <h5>Categories</h5>
                </div>
                <div class="card-body p-0">
                    <div class="custom-datatable-filter table-responsive">
                        <table class="table datatable table-responsive w-100 table-hover" id="datatable">
                            <thead class="thead-light">
                                <tr>
                                    <th>S/N</th>
                                    <th>Name</th>
                                    <th>Depreciation rate ( % )</th>
                                    <th>Status</th>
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
    <!-- /Page Wrapper -->

    <!-- Add Employee -->
    <div class="modal fade" id="addasset">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="d-flex align-items-center">
                        <h4 class="modal-title me-2">Add Category</h4>
                        {{-- <span>Employee  ID : EMP -0024</span> --}}
                    </div>
                    <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal" aria-label="Close">
                        <i class="ti ti-x"></i>
                    </button>
                </div>
                <form id="addEmployeeForm" enctype="multipart/form-data">
                    @csrf
                
                    <div class="modal-body pb-0">
                        <div class="row">
                            <div class="col-sm-6 col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Category Name <span class="text-danger"> *</span></label>
                                    <input type="text" class="form-control"  name="name">
                                    <span class="text-danger error-text mt-1 d-block name_error"></span>
                                </div>									
                            </div>
                         
                            <div class="col-sm-6 col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Depreciation Rate (%)<span class="text-danger"> *</span></label>
                                    <input type="text" class="form-control"  name="depreciation_rate">
                                    <span class="text-danger error-text mt-1 d-block depreciation_rate_error"></span>
                                </div>									
                            </div>

                            <div class="col-sm-6 col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Status</label>
                                    <select class="select form-control" name="status" required>
                                        <option value="Y">Active</option>
                                        <option value="N">Inactive</option>
                                    </select>
                                    <span class="text-danger error-text mt-1 d-block status_error"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-light border me-2" data-bs-dismiss="modal">Cancel</button>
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


    @endsection