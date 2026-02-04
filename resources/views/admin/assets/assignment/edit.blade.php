@extends('layout.admin')
@section('content')
	<!-- Page Wrapper -->
    <div class="page-wrapper">
        <div class="content">
            <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
                <div class="my-auto mb-2">
                    <h2 class="mb-1">Edit Asset Assignment</h2>
                    <nav>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item active" aria-current="page">Edit Asset Assignment</li>
                        </ol>
                    </nav>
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
                    <h5>Assignment Information</h5>
                </div>
                <div class="card-body">
                    <form method="post" id="invetory_form">
                        @csrf 
                        <div class="row">

                            <div class="col-sm-6 col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Asset Name<span class="text-danger"> *</span></label>
                                    <select name="asset_name" class="js-example-basic-single select2">
                                        @foreach(App\Models\AssetType::where('status','Y')->get() as $key => $value)
                                        <option <?= $row->asset_name == $value->id ? "selected" : "" ?> value="{{ $value->id }}">
                                            {{ $value->name }}
                                        </option>
                                        @endforeach
                                    </select>
                                    
                                    <span class="text-danger asset_name_error texterror"></span>
                                </div>									
                            </div>


                            
                            <div class="col-sm-6 col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Employees Name<span class="text-danger"> *</span></label>
                                    <select name="employee_name" class="js-example-basic-single select2">
                                        @foreach(App\Models\Employees::where('status','Y')->get() as $key => $value)
                                        <option <?= $row->employee_name == $value->id ? "selected" : "" ?> value="{{ $value->id }}">
                                            {{ $value->first_name }} {{ $value->last_name }} {{ $value->middle_name }}
                                        </option>
                                        @endforeach
                                    </select>
                                    
                                    <span class="text-danger employee_name_error texterror"></span>
                                </div>									
                            </div>

                            <div class="col-sm-6 col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Location<span class="text-danger"> *</span></label>
                                    <input type="text" class="form-control" value="{{ $row->location }}" name="location">
                                    <span class="text-danger location_error texterror"></span>
                                </div>									
                            </div>

                            <div class="col-sm-6 col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Department<span class="text-danger"> *</span></label>
                                    <select name="department" class="js-example-basic-single select2">
                                        @foreach(App\Models\Department::where('status','Y')->get() as $key => $value)
                                        <option <?= $row->department == $value->id ? "selected" : "" ?> value="{{ $value->id }}">
                                            {{ $value->name }}
                                        </option>
                                        @endforeach
                                    </select>
                                    
                                    <span class="text-danger department_error texterror"></span>
                                </div>									
                            </div>

                            <div class="col-sm-6 col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Status</label>
                                    <select class="select form-control" name="status" required>
                                        <option value="Y" {{ old('status', $row->status ?? '') == 'Y' ? 'selected' : '' }}>Active</option>
                                        <option value="N" {{ old('status', $row->status ?? '') == 'N' ? 'selected' : '' }}>Inactive</option>
                                    
                                    </select>
                                    <span class="text-danger error-text mt-1 d-block status_error texterror"></span>
                                </div>
                            </div>

                            <div class="row w-100 m-auto my-3" id="appendrow">

                                @php
                                    $rand = rand();
                                @endphp

                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Inventory Name</th>
                                            <th>Date of Issue</th>
                                            <th>Quantity</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="inventoryTable">
                                        @if(isset($row) && $row->inventory)
                                            @foreach(json_decode($row->inventory, true) as $key => $inv)
                                                <tr>
                                                    <td><input type="text" placeholder="Inventory Name" class="form-control" name="inventory[{{ $key }}][name]" value="{{ $inv['name'] }}"></td>
                                                    <td><input type="date" class="form-control" name="inventory[{{ $key }}][date]" value="{{ $inv['date'] }}"></td>
                                                    <td><input type="number" placeholder="Quantity" class="form-control" name="inventory[{{ $key }}][quantity]" value="{{ $inv['quantity'] }}"></td>
                                                    <td>
                                                        <input type="text" name="inventory[{{ $key }}][status]" value="{{ $inv['status'] ?? "" }}" hidden>
                                                        @if ($key == 0) 
                                                        <button type="button" class="btn btn-success btn-sm addRow">
                                                            <svg width="20" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                                                                <path d="M11 11V5H13V11H19V13H13V19H11V13H5V11H11Z"></path>
                                                            </svg>
                                                        </button>
                                                        @else
                                                        <button type="button" class="btn btn-danger btn-sm removeRow">
                                                            <svg width="20" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                                                                <path d="M11.9997 10.5865L16.9495 5.63672L18.3637 7.05093L13.4139 12.0007L18.3637 16.9504L16.9495 18.3646L11.9997 13.4149L7.04996 18.3646L5.63574 16.9504L10.5855 12.0007L5.63574 7.05093L7.04996 5.63672L11.9997 10.5865Z"></path>
                                                            </svg>
                                                        </button>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @else
                                            {{-- If no existing inventory, show a single row with "Add" button --}}
                                            <tr>
                                                <td><input type="text" placeholder="Inventory Name" class="form-control" name="inventory[{{ rand() }}][name]"></td>
                                                <td><input type="date" class="form-control" name="inventory[{{ rand() }}][date]"></td>
                                                <td><input type="number" placeholder="Quantity" class="form-control" name="inventory[{{ rand() }}][quantity]"></td>
                                                <td>
                                                    <button type="button" class="btn btn-success btn-sm addRow">
                                                        <svg width="20" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                                                            <path d="M11 11V5H13V11H19V13H13V19H11V13H5V11H11Z"></path>
                                                        </svg>
                                                    </button>
                                                </td>
                                            </tr>
                                        @endif
                                    </tbody>
                                    
                                </table>
                            </div>


                            <div class="col-sm-6 col-md-4">
                                <div class="mb-3">
                                    <button type="submit" class="btn btn-primary">Save</button>
                                </div>									
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- /Page Wrapper -->


    @section('js')
    <script>
        $(document).ready(function () {
            $('#invetory_form').on('submit', function (e) {
                e.preventDefault(); // Prevent default form submission
                let form = $(this);
                let formData = new FormData(this);
                let saveBtn = form.find('button[type="submit"]'); // Select submit button
                saveBtn.html('<i class="spinner-border spinner-border-sm"></i> Saving...').prop('disabled', true);
                
                $.ajax({
                    url: "/asset/edit-assignment/{{ $row->id }}", // Replace with your actual route
                    method: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    beforeSend: function () {
                        $('.text-danger').text(''); // Clear previous errors
                    },
                    success: function (response) {
                        if (response.status === 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Success',
                                text: response.message,
                                timer: 2000,
                                showConfirmButton: true
                            }).then(() => {
                                window.location.href = "/asset/asset-assignment"; // Redirect after success
                            });
                        }
                    },
                    error: function (xhr) {
                        let errors = xhr.responseJSON.errors;
                        if (errors) {
                            $.each(errors, function (key, value) {
                                $('.' + key + '_error').text(value[0]); // Show validation error under each field
                            });
                        }
                    },
                    complete: function () {
                        // Restore button text and enable it after completion
                        saveBtn.html('Save').prop('disabled', false);
                    }
                });
            });
        });
        
    </script>


<script>
    $(document).ready(function(){
        // Add new row
        $(document).on("click", ".addRow", function(){
            var rand = Math.floor(100000 + Math.random() * 900000); // Generate a random number
            var newRow = `<tr>
                <td><input type="text" placeholder="Inventory Name" class="form-control" name="inventory[${rand}][name]"></td>
                <td><input type="date" class="form-control" name="inventory[${rand}][date]"></td>
                <td><input type="number" placeholder="Quantity" class="form-control" name="inventory[${rand}][quantity]"></td>
                <td>
                    <button type="button" class="btn btn-danger btn-sm removeRow">
                        <svg  width="20" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M11.9997 10.5865L16.9495 5.63672L18.3637 7.05093L13.4139 12.0007L18.3637 16.9504L16.9495 18.3646L11.9997 13.4149L7.04996 18.3646L5.63574 16.9504L10.5855 12.0007L5.63574 7.05093L7.04996 5.63672L11.9997 10.5865Z"></path></svg>
                    </button>
                </td>
            </tr>`;
    
            $("#inventoryTable").append(newRow);
        });
    
        // Remove row
        $(document).on("click", ".removeRow", function(){
            $(this).closest("tr").remove();
        });
    });
    </script>
    
    @endsection

    @endsection