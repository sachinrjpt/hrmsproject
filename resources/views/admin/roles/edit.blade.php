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
        $('#datatable').DataTable({
            responsive: true,
            ordering: false, // Disable ordering
            dom: 'Bfrtip', // Buttons + Filter + Table
            buttons: [
                { extend: 'copy', className: 'btn btn-primary' },
                { extend: 'csv', className: 'btn btn-success' },
                { extend: 'excel', className: 'btn btn-info' },
                { extend: 'pdf', className: 'btn btn-danger' }
            ]
        });
    });
</script>

<script>
    function setDeleteId(id) {
        let deleteUrl = "/delete-row/department/" + id;
        document.getElementById("confirm_delete").setAttribute("href", deleteUrl);
    }
</script>

<style>
    .cernbjdbkf{
        display: flex;
    align-items: center;
    justify-content: space-between;
    }
</style>




<script>
    function openeditmodel(employeeId) {
        $.ajax({
            url: '/role/edit-employee/' + employeeId, // Adjust the URL to your route
            method: 'GET',
            success: function(response) {
                // On success, update the modal content
                $('#modalcontent').html(response);
                $('#editModal').modal('show'); // If you're using a Bootstrap modal
            },
            error: function() {
                alert('There was an error fetching the employee data.');
            }
        });
    }
</script>


@endsection


<div class="page-wrapper">
    <div class="content">
        <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
            <div class="my-auto mb-2">
                <h2 class="mb-1">Edit Team & Permission</h2>
                <nav>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="/dashboard"><i class="ti ti-smart-home"></i></a>
                        </li>
                        <li class="breadcrumb-item">
                            Team
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Team List</li>
                    </ol>
                </nav>
            </div>
            <div class="d-flex my-xl-auto right-content align-items-center flex-wrap ">
                {{-- <div class="me-2 mb-2">
                    <div class="dropdown">
                        <a href="javascript:void(0);" class="dropdown-toggle btn btn-white d-inline-flex align-items-center" data-bs-toggle="dropdown">
                            <i class="ti ti-file-export me-1"></i>Export
                        </a>
                        <ul class="dropdown-menu  dropdown-menu-end p-3">
                            <li>
                                <a href="javascript:void(0);" class="dropdown-item rounded-1"><i class="ti ti-file-type-pdf me-1"></i>Export as PDF</a>
                            </li>
                            <li>
                                <a href="javascript:void(0);" class="dropdown-item rounded-1"><i class="ti ti-file-type-xls me-1"></i>Export as Excel </a>
                            </li>
                        </ul>
                    </div>
                </div> --}}
              
            
            </div>
        </div>
        <!-- /Breadcrumb -->

        <!-- Performance Indicator list -->
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between flex-wrap row-gap-3">
                <h5>Edit Team & Permission</h5>
                <div class="d-flex my-xl-auto right-content align-items-center flex-wrap row-gap-3">
                </div>
            </div>
            <div class="card-body p-3">
                @if(session()->has('success'))
                <div class="alert alert-solid-success alert-dismissible fade show">
                        {{ session()->get('success') }}    
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"><i class="fas fa-xmark"></i></button>
                </div>
                @endif

                <div class="custom-datatable-filter ">
                   
                    <form action="{{ route('assignPermissions') }}" method="post" autocomplete="off">
                        @csrf
                        <div class="modal-body pb-0">
                            <div class="row">
                                <div class="col-sm-6 col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Employees Name <span class="text-danger"> *</span></label>
                                        <select name="employee_name" class="js-example-basic-single select2">
                                            @foreach(App\Models\Employees::where('status','Y')->get() as $key => $value)
                                            <option value="{{ $value->id }}" {{ $employee->id == $value->id ? "selected" : "" }}>
                                                {{ $value->first_name }} {{ $value->last_name }} {{ $value->middle_name }}
                                            </option>
                                            @endforeach
                                        </select>
                                        
                                        <span class="text-danger employee_name_error texterror"></span>
                                    </div>									
                                </div>


                                {{-- <div class="col-sm-6 col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Login Status</label>
                                        <select class="select" name="status" required>
                                            <option value="Y"  {{ $employee->status == "Y" ? "selected" : "" }}>Active</option>
                                            <option value="N"  {{ $employee->status == "N" ? "selected" : "" }}>Inactive</option>
                                        </select>
                                    </div>
                                </div> --}}

                                <div class="col-sm-6 col-md-6 mb-3">
                                    <div class="">
                                        <label class="form-label">Allow Permission</label>
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" value="Y" name="is_team" {{ $employee->is_team == "Y" ? "checked" : "" }} role="switch">
                                        </div>
                                    </div>
                                </div>

                            </div>
                    
                            <h5 class="mb-3">Manage Permissions</h5>
                            <div id="permissions" class="row mb-4">
                                <div class="col-12">
                                 <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Permission Name</th>
                                                <th>Read</th>
                                                <th>Write</th>
                                                <th>Update</th>
                                                <th>Delete</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>Employees</td>
                                                <td>
                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input" type="checkbox" value="1" name="permissions[employees][read]" role="switch"
                                                            {{ isset($permissions['employees_read']) ? 'checked' : '' }}>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input" type="checkbox" value="1" name="permissions[employees][write]" role="switch"
                                                            {{ isset($permissions['employees_write']) ? 'checked' : '' }}>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input" type="checkbox" value="1" name="permissions[employees][update]" role="switch"
                                                            {{ isset($permissions['employees_update']) ? 'checked' : '' }}>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input" type="checkbox" value="1" name="permissions[employees][delete]" role="switch"
                                                            {{ isset($permissions['employees_delete']) ? 'checked' : '' }}>
                                                    </div>
                                                </td>
                                            </tr>
                            
                                            <tr>
                                                <td>Attendence</td>
                                                <td>
                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input" type="checkbox" value="1" name="permissions[attendence][read]" role="switch"
                                                            {{ isset($permissions['attendence_read']) ? 'checked' : '' }}>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input" type="checkbox" value="1" name="permissions[attendence][write]" role="switch"
                                                            {{ isset($permissions['attendence_write']) ? 'checked' : '' }}>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input" type="checkbox" value="1" name="permissions[attendence][update]" role="switch"
                                                            {{ isset($permissions['attendence_update']) ? 'checked' : '' }}>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input" type="checkbox" value="1" name="permissions[attendence][delete]" role="switch"
                                                            {{ isset($permissions['attendence_delete']) ? 'checked' : '' }}>
                                                    </div>
                                                </td>
                                            </tr>
                            
                                            <tr>
                                                <td>Department</td>
                                                <td>
                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input" type="checkbox" value="1" name="permissions[department][read]" role="switch"
                                                            {{ isset($permissions['department_read']) ? 'checked' : '' }}>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input" type="checkbox" value="1" name="permissions[department][write]" role="switch"
                                                            {{ isset($permissions['department_write']) ? 'checked' : '' }}>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input" type="checkbox" value="1" name="permissions[department][update]" role="switch"
                                                            {{ isset($permissions['department_update']) ? 'checked' : '' }}>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input" type="checkbox" value="1" name="permissions[department][delete]" role="switch"
                                                            {{ isset($permissions['department_delete']) ? 'checked' : '' }}>
                                                    </div>
                                                </td>
                                            </tr>
                            
                                            <tr>
                                                <td>Assets & Request</td>
                                                <td>
                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input" type="checkbox" value="1" name="permissions[assets][read]" role="switch"
                                                            {{ isset($permissions['assets_read']) ? 'checked' : '' }}>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input" type="checkbox" value="1" name="permissions[assets][write]" role="switch"
                                                            {{ isset($permissions['assets_write']) ? 'checked' : '' }}>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input" type="checkbox" value="1" name="permissions[assets][update]" role="switch"
                                                            {{ isset($permissions['assets_update']) ? 'checked' : '' }}>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input" type="checkbox" value="1" name="permissions[assets][delete]" role="switch"
                                                            {{ isset($permissions['assets_delete']) ? 'checked' : '' }}>
                                                    </div>
                                                </td>
                                            </tr>

                                            <tr>
                                                <td>Assets Disposal</td>
                                                <td>
                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input" type="checkbox" value="1" name="permissions[disposal][read]" role="switch"
                                                            {{ isset($permissions['disposal_read']) ? 'checked' : '' }}>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input" type="checkbox" value="1" name="permissions[disposal][write]" role="switch"
                                                            {{ isset($permissions['disposal_write']) ? 'checked' : '' }}>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input" type="checkbox" value="1" name="permissions[disposal][update]" role="switch"
                                                            {{ isset($permissions['disposal_update']) ? 'checked' : '' }}>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input" type="checkbox" value="1" name="permissions[disposal][delete]" role="switch"
                                                            {{ isset($permissions['disposal_delete']) ? 'checked' : '' }}>
                                                    </div>
                                                </td>
                                            </tr>
                                            
                                            
                                             <tr>
                                                <td>Assets Budget</td>
                                                <td>
                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input" type="checkbox" value="1" name="permissions[assets_budget][read]" role="switch"
                                                            {{ isset($permissions['assets_budget_read']) ? 'checked' : '' }}>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input" type="checkbox" value="1" name="permissions[assets_budget][write]" role="switch"
                                                            {{ isset($permissions['assets_budget_write']) ? 'checked' : '' }}>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input" type="checkbox" value="1" name="permissions[assets_budget][update]" role="switch"
                                                            {{ isset($permissions['assets_budget_update']) ? 'checked' : '' }}>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input" type="checkbox" value="1" name="permissions[assets_budget][delete]" role="switch"
                                                            {{ isset($permissions['assets_budget_delete']) ? 'checked' : '' }}>
                                                    </div>
                                                </td>
                                              
                                            </tr>
                                            

                                            <!-- <tr>
                                            <td>Holidays</td>
                                            @foreach (['read', 'write', 'update', 'delete'] as $perm)
                                                <td>
                                                    <div class="form-check form-switch">
                                                        <input 
                                                            class="form-check-input" 
                                                            type="checkbox" 
                                                            value="1" 
                                                            name="permissions[holidays][{{ $perm }}]" 
                                                            role="switch"
                                                            {{ isset($permissions["holidays_{$perm}"]) ? 'checked' : '' }}>
                                                    </div>
                                                </td>
                                            @endforeach
                                        </tr> -->

                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light me-2" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">Save</button>
                        </div>
                    </form>

      
                </div>



                
            </div>
        </div>

    </div>

</div>

@endsection