@extends('layout.admin')

@section('content')

@section('css')
<link href="{{ url('') }}/datatable/dataTables.bootstrap5.min.css" rel="stylesheet">
<link href="{{ url('') }}/datatable/buttons.bootstrap5.min.css" rel="stylesheet">
@endsection

@section('js')
<script src="{{ url('') }}/datatable/jquery-3.7.1.min.js"></script>
<script src="{{ url('') }}/datatable/jquery.dataTables.min.js"></script>
<script src="{{ url('') }}/datatable/dataTables.bootstrap5.min.js"></script>
<script src="{{ url('') }}/datatable/dataTables.buttons.min.js"></script>
<script src="{{ url('') }}/datatable/buttons.bootstrap5.min.js"></script>
<script src="{{ url('') }}/datatable/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script src="{{ url('') }}/datatable/buttons.html5.min.js"></script>
<script src="{{ url('') }}/datatable/buttons.print.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // Laravel से पास किए गए डेटा को JavaScript variables में स्टोर करें
    const allLeaveTypes = @json($leaveTypes);
    const allEmployeeTypes = @json($employeeTypes);

    // यह फंक्शन Employee Category dropdown को पॉपुलेट करेगा
    function populateEmployeeCategories(leaveTypeId, targetDropdownId, selectedCategoryId = null) {
        const leaveType = allLeaveTypes.find(lt => lt.id == leaveTypeId);
        const dropdown = $(targetDropdownId);

        dropdown.empty();
        dropdown.append('<option value="">-- Select Category --</option>');
        
        if (leaveType && leaveType.applicable_categories) {
            const applicableIds = leaveType.applicable_categories.split(',').map(id => id.trim());
            
            allEmployeeTypes.forEach(empType => {
                if (applicableIds.includes(String(empType.id))) {
                    dropdown.append(
                        `<option value="${empType.id}">${empType.name}</option>`
                    );
                }
            });
            
            // अगर कोई category पहले से select करनी हो (जैसे edit modal में)
            if (selectedCategoryId) {
                dropdown.val(selectedCategoryId);
            }
        }
    }

    // यह फंक्शन carry forward field को show/hide करेगा
    function checkCarryForwardStatus(leaveTypeId, carryForwardFieldId, maxDaysInputId) {
        const leaveType = allLeaveTypes.find(lt => lt.id == leaveTypeId);
        if (leaveType && leaveType.carry_forward_allowed == 1) {
            $(carryForwardFieldId).show();
        } else {
            $(carryForwardFieldId).hide();
            $(maxDaysInputId).val(''); // Value clear करें
        }
    }


    $(document).ready(function () {
        let table = $('#datatable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('leave_entitlement') }}",
            responsive: true,
            dom: 'Bfrtip',
            buttons: [
                { extend: 'copy', className: 'btn btn-primary' },
                { extend: 'csv', className: 'btn btn-success' },
                { extend: 'excel', className: 'btn btn-info' },
                { extend: 'pdf', className: 'btn btn-danger' }
            ],
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'leave_type.leave_name', name: 'leave_type.leave_name' },
                { 
                    data: 'employee_category', 
                    name: 'employee_category',
                    render: function(data, type, row) {
                        const employeeType = allEmployeeTypes.find(et => et.id == data);
                        return employeeType ? employeeType.name : data;
                    }
                },
                { data: 'tenure_band', name: 'tenure_band' },
                { data: 'annual_entitlement', name: 'annual_entitlement' },
                { data: 'max_carry_forward_days', name: 'max_carry_forward_days' },
                { data: 'action', name: 'action', orderable: false, searchable: false }
            ]
        });

        // Add Modal: Leave Type dropdown change event
        $('#leave_type_select').on('change', function () {
            var leaveTypeId = $(this).val();
            populateEmployeeCategories(leaveTypeId, '#add_employee_category');
            checkCarryForwardStatus(leaveTypeId, '#carryForwardField', 'input[name="max_carry_forward_days"]');
        });

        $('#addEntitlementForm').submit(function(e) {
            e.preventDefault();

            let form = $(this);
            let formData = new FormData(this);
            let saveBtn = $('#saveEntitlementBtn');

            saveBtn.html('<i class="spinner-border spinner-border-sm"></i> Saving...').prop('disabled', true);
            $('.error-text').text('');

            $.ajax({
                url: "{{ route('leave_entitlement.store') }}",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if(response.status === 'success') {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: response.message,
                            timer: 2000,
                            showConfirmButton: false
                        }).then(() => {
                            $('#addEntitlement').modal('hide');
                            form[0].reset();
                            table.ajax.reload(null, false);
                            populateEmployeeCategories('', '#add_employee_category'); // Reset dropdown
                            checkCarryForwardStatus('', '#carryForwardField', 'input[name="max_carry_forward_days"]'); // Hide field
                        });
                    }
                },
                error: function(xhr) {
                    let errors = xhr.responseJSON.errors;
                    $.each(errors, function(field, messages) {
                        $('.' + field + '_error').text(messages[0]);
                    });
                },
                complete: function() {
                    saveBtn.html('Save').prop('disabled', false);
                }
            });
        });

        // Edit Leave Entitlement
        $(document).on('click', '.edit-btn', function() {
            let id = $(this).data('id');

            $.ajax({
                url: "{{ route('leave_entitlement.edit', '') }}/" + id,
                type: "GET",
                success: function(response) {
                    // Populate main form fields
                    $('#editEntitlementForm #entitlement_id').val(response.id);
                    $('#editEntitlementForm #edit_leave_type_id').val(response.leave_type_id);
                    $('#editEntitlementForm #edit_tenure_band').val(response.tenure_band);
                    $('#editEntitlementForm #edit_annual_entitlement').val(response.annual_entitlement);
                    $('#editEntitlementForm #edit_max_carry_forward_days').val(response.max_carry_forward_days);
                    
                    // Employee Category को dynamically पॉपुलेट करें
                    populateEmployeeCategories(response.leave_type_id, '#edit_employee_category', response.employee_category);
                    
                    // Carry Forward field को show/hide करें
                    checkCarryForwardStatus(response.leave_type_id, '#editCarryForwardField', '#edit_max_carry_forward_days');

                    // Show the modal
                    $('#editEntitlement').modal('show');
                },
                error: function(xhr) {
                    Swal.fire('Error', 'Could not fetch leave entitlement data.', 'error');
                }
            });
        });

        // Edit Modal: Leave Type dropdown change event
        $('#edit_leave_type_id').on('change', function () {
            var leaveTypeId = $(this).val();
            populateEmployeeCategories(leaveTypeId, '#edit_employee_category');
            checkCarryForwardStatus(leaveTypeId, '#editCarryForwardField', '#edit_max_carry_forward_days');
        });

        // Update Leave Entitlement
        $('#editEntitlementForm').submit(function(e) {
            e.preventDefault();
            let form = $(this);
            let id = $('#entitlement_id').val();
            let formData = new FormData(this);
            let updateBtn = $('#updateEntitlementBtn');

            updateBtn.html('<i class="spinner-border spinner-border-sm"></i> Updating...').prop('disabled', true);
            $('.error-text').text('');

            formData.append('_method', 'POST');

            $.ajax({
                url: "{{ route('leave_entitlement.update', '') }}/" + id,
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    if(response.status == 'success') {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: response.message,
                            timer: 2000,
                            showConfirmButton: false
                        }).then(() => {
                            table.ajax.reload(null, false);
                            $('#editEntitlement').modal('hide');
                        });
                    }
                },
                error: function(xhr) {
                    let errors = xhr.responseJSON.errors;
                    $.each(errors, function(key, value) {
                        $('.edit_'+key+'_error').text(value[0]);
                    });
                },
                complete: function() {
                    updateBtn.html('Update').prop('disabled', false);
                }
            });
        });

        // Delete Leave Entitlement
        $(document).on('click', '.delete-btn', function() {
            let id = $(this).data('id');
            Swal.fire({
                title: 'Are you sure?',
                text: "You want delete this Leave Entitlement.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "{{ route('leave_entitlement.delete', '') }}/" + id,
                        type: "DELETE",
                        data: {
                            _token: "{{ csrf_token() }}"
                        },
                        success: function(response) {
                            if(response.status == 'success') {
                                Swal.fire(
                                    'Deleted!',
                                    response.message,
                                    'success'
                                ).then(() => {
                                    table.ajax.reload(null, false);
                                });
                            }
                        },
                        error: function(xhr) {
                            Swal.fire('Error', 'Could not delete leave entitlement.', 'error');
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
                <h2 class="mb-1">Leave Entitlements</h2>
                <nav>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item active" aria-current="page">Leave Entitlement List</li>
                    </ol>
                </nav>
            </div>
            <div class="d-flex my-xl-auto right-content align-items-center flex-wrap ">
                <div class="mb-2">
                    <a href="#" data-bs-toggle="modal" data-bs-target="#addEntitlement" class="btn btn-primary d-flex align-items-center"><i class="ti ti-circle-plus me-2"></i>Add Leave Entitlement</a>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body p-0">
                <div class="custom-datatable-filter table-responsive">
                    <table class="table datatable table-responsive w-100 table-hover" id="datatable">
                        <thead class="thead-light">
                            <tr>
                                <th>S/N</th>
                                <th>Leave Type</th>
                                <th>Employee Category</th>
                                <th>Tenure Band</th>
                                <th>Annual Entitlement</th>
                                <th>Max CF Days</th>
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

{{-- Add Leave Entitlement Modal --}}
<div class="modal fade" id="addEntitlement">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Add Leave Entitlement</h4>
                <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="addEntitlementForm">
                @csrf
                <div class="modal-body pb-0">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Leave Type</label>
                            <select class="form-control" name="leave_type_id" id="leave_type_select">
                                <option value="">-- Select Leave Type --</option>
                                @foreach($leaveTypes as $type)
                                    <option value="{{ $type->id }}">{{ $type->leave_name }}</option>
                                @endforeach
                            </select>
                            <span class="text-danger error-text leave_type_id_error"></span>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Employee Category</label>
                            <select class="form-control" name="employee_category" id="add_employee_category">
                                <option value="">-- Select Category --</option>
                            </select>
                            <span class="text-danger error-text employee_category_error"></span>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tenure Band</label>
                            <select class="form-control" name="tenure_band">
                                <option value="">-- Select Tenure Band --</option>
                                <option value="<3 years">&lt;3 years</option>
                                <option value="≥3 years">≥3 years</option>
                            </select>
                            <span class="text-danger error-text tenure_band_error"></span>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Annual Entitlement</label>
                            <input type="number" name="annual_entitlement" class="form-control" autocomplete="off">
                            <span class="text-danger error-text annual_entitlement_error"></span>
                        </div>
                        <div class="col-md-6 mb-3" id="carryForwardField" style="display: none;">
                            <label class="form-label">Max Carry Forward Days</label>
                            <input type="number" name="max_carry_forward_days" class="form-control" autocomplete="off">
                            <span class="text-danger error-text max_carry_forward_days_error"></span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-light border" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" id="saveEntitlementBtn" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Edit Leave Entitlement Modal --}}
<div class="modal fade" id="editEntitlement">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Edit Leave Entitlement</h4>
                <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editEntitlementForm">
                @csrf
                @method('POST')
                <input type="hidden" name="id" id="entitlement_id">
                <div class="modal-body pb-0">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Leave Type</label>
                            <select class="form-control" name="leave_type_id" id="edit_leave_type_id">
                                <option value="">-- Select Leave Type --</option>
                                @foreach($leaveTypes as $type)
                                    <option value="{{ $type->id }}">{{ $type->leave_name }}</option>
                                @endforeach
                            </select>
                            <span class="text-danger error-text edit_leave_type_id_error"></span>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Employee Category</label>
                            <select class="form-control" name="employee_category" id="edit_employee_category">
                                <option value="">-- Select Category --</option>
                            </select>
                            <span class="text-danger error-text edit_employee_category_error"></span>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tenure Band</label>
                            <select class="form-control" name="tenure_band" id="edit_tenure_band">
                                <option value="">-- Select Tenure Band --</option>
                                <option value="<3 years">&lt;3 years</option>
                                <option value="≥3 years">≥3 years</option>
                            </select>
                            <span class="text-danger error-text edit_tenure_band_error"></span>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Annual Entitlement</label>
                            <input type="number" name="annual_entitlement" id="edit_annual_entitlement" class="form-control" autocomplete="off">
                            <span class="text-danger error-text edit_annual_entitlement_error"></span>
                        </div>
                        <div class="col-md-6 mb-3" id="editCarryForwardField" style="display: none;">
                            <label class="form-label">Max Carry Forward Days</label>
                            <input type="number" name="max_carry_forward_days" id="edit_max_carry_forward_days" class="form-control" autocomplete="off">
                            <span class="text-danger error-text edit_max_carry_forward_days_error"></span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-light border" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" id="updateEntitlementBtn" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection