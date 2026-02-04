@extends('layout.admin')
@section('content')

@section('css')
    <link href="{{ url('') }}/datatable/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="{{ url('') }}/datatable/buttons.bootstrap5.min.css" rel="stylesheet">
@endsection

@section('js')
<script src="{{ url('') }}/datatable/jquery-3.7.1.min.js"></script>
{{-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script> --}}

<script src="{{ url('') }}/datatable/jquery.dataTables.min.js"></script>
<script src="{{ url('') }}/datatable/dataTables.bootstrap5.min.js"></script>

<script src="{{ url('') }}/datatable/dataTables.buttons.min.js"></script>
<script src="{{ url('') }}/datatable/buttons.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script> {{-- Updated JSZip path --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script src="{{ url('') }}/datatable/buttons.html5.min.js"></script>
<script src="{{ url('') }}/datatable/buttons.print.min.js"></script>

<script>
    $(document).ready(function () {
        var table = $('#datatable').DataTable({
            responsive: true,
            ordering: false, // Disable ordering for all columns by default
            dom: 'Bfrtip', // Buttons + Filter + Table
            buttons: [
                { extend: 'copy', className: 'btn btn-primary' },
                { extend: 'csv', className: 'btn btn-success' },
                { extend: 'excel', className: 'btn btn-info' },
                { extend: 'pdf', className: 'btn btn-danger' },
            ],
            "columnDefs": [ {
                "searchable": false,
                "orderable": false,
                "targets": 0 // Target the first column (S/N) to make it non-searchable and non-orderable
            } ],
            "order": [[ 1, 'asc' ]] // Example: Order by the second column (Name) ascending by default. Remove this line if you truly want no initial ordering.
        });

        // This function updates the S/N column on every draw (pagination, search, sort)
        table.on( 'order.dt search.dt draw.dt', function () {
            table.column(0, {search:'applied', order:'applied'}).nodes().each( function (cell, i) {
                cell.innerHTML = i + 1;
            } );
        } ).draw();
    });
</script>

<script>
    function setDeleteId(id) {
        let deleteUrl = "/delete-row/employee_branch/" + id;
        document.getElementById("confirm_delete").setAttribute("href", deleteUrl);
    }
</script>

@endsection

<div class="page-wrapper">
    <div class="content">
        <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
            <div class="my-auto mb-2">
                <h2 class="mb-1">Branch</h2>
                <nav>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="/dashboard"><i class="ti ti-smart-home"></i></a>
                        </li>
                        <li class="breadcrumb-item">
                            Branch
                        </li>
                       <!--<li class="breadcrumb-item active" aria-current="page">Branch</li>-->
                    </ol>
                </nav>
            </div>
            <div class="d-flex my-xl-auto right-content align-items-center flex-wrap ">
                <div class="mb-2">
                    <a href="#" data-bs-toggle="modal" data-bs-target="#add_designation" class="btn btn-primary d-flex align-items-center"><i class="ti ti-circle-plus me-2"></i>Add New Branch</a>
                </div>
                <div class="head-icons ms-2">
                    <a href="javascript:void(0);" class="" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="Collapse" id="collapse-header">
                        <i class="ti ti-chevrons-up"></i>
                    </a>
                </div>
            </div>
        </div>
     
        <div class="card">
              <div class="card-header d-flex align-items-center justify-content-between flex-wrap row-gap-3">
                <h5>Branch List</h5>
                </div>
            <div class="card-body p-0">
                
                <div class="custom-datatable-filter ">
                    @if(session()->has('success'))
                    <div class="alert alert-solid-success alert-dismissible fade show m-3">
                            {{ session()->get('success') }}    
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"><i class="fas fa-xmark"></i></button>
                    </div>
                    @endif
        
                    <table class="table datatable table-responsive" id="datatable">
                        <thead class="thead-light">
                            <tr>
                                <th>S/N</th> {{-- Added S/N column header --}}
                                <th>Branch</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data as $key => $value )
                            <tr>
                                <td></td> {{-- Leave this cell empty; DataTables will fill it --}}
                                <td>
                                        <h6 class="fw-medium fs-14 text-dark">{{ $value->branch }}</h6>
                                </td>
                                <td>
                                    <div class="action-icon d-inline-flex">
                                        <a href="#" class="me-2" data-bs-toggle="modal" data-bs-target="#edit_designation{{ $key }}">
                                            <i class="ti ti-edit"></i>
                                           </a>
                                           <a href="javascript:void(0);" onclick="setDeleteId({{ $value->id }})" data-bs-toggle="modal" data-bs-target="#delete_modal">
                                                <i class="ti ti-trash"></i>
                                            </a>
                                    </div>
                                </td>
                            </tr>

                            <div class="modal fade" id="edit_designation{{ $key }}">
                                    <div class="modal-dialog modal-dialog-centered modal-md">
                                        <div class="modal-content" id="edit_designationcontent">
                                            <div class="modal-header">
                                                <h4 class="modal-title">Edit Branch</h4>
                                                <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal" aria-label="Close">
                                                    <i class="ti ti-x"></i>
                                                </button>
                                            </div>
                                            <form action="{{ route('branch.update',$value->id) }}" method="post" >
                                                @csrf
                                                @method('put')
                                                <input type="hidden" name="id" id="edit_id">
                                                <div class="modal-body pb-0">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="mb-3">
                                                                <label class="form-label">Branch</label>
                                                                <input type="text" name="branch" required value="{{ $value->branch }}" class="form-control">
                                                            </div>    
                                                        </div>
                                                        </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-light me-2" data-bs-dismiss="modal">Cancel</button>
                                                    <button type="submit" class="btn btn-primary">Save Changes</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        </div>
</div>
---
<div class="modal fade" id="add_designation">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Add Branch</h4>
                <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal" aria-label="Close">
                    <i class="ti ti-x"></i>
                </button>
            </div>
            <form action="{{ route('branch.store') }}" method="post">
                    @csrf
                <div class="modal-body pb-0">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label class="form-label">Branch</label>
                                <input type="text" name="branch" required class="form-control">
                            </div>    
                        </div>
                        </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light me-2" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Branch</button>
                </div>
            </form>
        </div>
    </div>
</div>
---
<div class="modal fade" id="delete_modal">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body text-center">
                <span class="avatar avatar-xl bg-transparent-danger text-danger mb-3">
                    <i class="ti ti-trash-x fs-36"></i>
                </span>
                <h4 class="mb-1">Confirm Delete</h4>
                <p class="mb-3">You want to delete this item.</p>
                <div class="d-flex justify-content-center">
                    <a href="javascript:void(0);" class="btn btn-light me-3" data-bs-dismiss="modal">Cancel</a>
                    <a href="javascript:void(0);" id="confirm_delete" class="btn btn-danger">Yes, Delete</a>
                </div>
            </div>
        </div>
    </div>
</div>
    
@endsection