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
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> {{-- SweetAlert2 for better UX --}}

<script>
$(document).ready(function () {
    let table = $('#datatable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('leave_type.index') }}",
        },
        responsive: true,
        ordering: false,
        dom: 'Bfrtip',
        pageLength: 10,
        scrollX: true,
        buttons: [
            { extend: 'copy', className: 'btn btn-primary' },
            { extend: 'csv', className: 'btn btn-success' },
            { extend: 'excel', className: 'btn btn-info' },
            { extend: 'pdf', className: 'btn btn-danger' }
        ],
        columns: [
            { data: null, name: 'sn', orderable: false, searchable: false },
            { data: 'leave_name', name: 'leave_name' },
            { data: 'short_code', name: 'short_code' },
            {
                data: 'expires_annually',
                name: 'expires_annually',
                render: function(data, type, row) {
                    return data
                        ? '<span class="badge bg-success"><i class="ti ti-check"></i></span>'
                        : '<span class="badge bg-danger"><i class="ti ti-x"></i></span>';
                }
            },
            {
                data: 'carry_forward_allowed',
                name: 'carry_forward_allowed',
                render: function(data, type, row) {
                    return data
                        ? '<span class="badge bg-success"><i class="ti ti-check"></i></span>'
                        : '<span class="badge bg-danger"><i class="ti ti-x"></i></span>';
                }
            },
            {
                data: 'applicable_categories',
                name: 'applicable_categories',
                render: function(data, type, row) {
                    return data ? data.split(',').join(', ') : '';
                }
            },
            { data: 'gender_applicability', name: 'gender_applicability' },
            {
                data: 'sandwich_rule_applicable',
                name: 'sandwich_rule_applicable',
                render: function(data, type, row) {
                    return data
                        ? '<span class="badge bg-success"><i class="ti ti-check"></i></span>'
                        : '<span class="badge bg-danger"><i class="ti ti-x"></i></span>';
                }
            },
            {
                data: 'usable_during_notice_period',
                name: 'usable_during_notice_period',
                render: function(data, type, row) {
                    return data
                        ? '<span class="badge bg-success"><i class="ti ti-check"></i></span>'
                        : '<span class="badge bg-danger"><i class="ti ti-x"></i></span>';
                }
            },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ],
        rowCallback: function (row, data, index) {
            $('td:eq(0)', row).html(index + 1 + table.page.info().start);
        }
    });

    // Add Leave Type Form Submission
    $('#addLeaveTypeForm').on('submit', function (e) {
        e.preventDefault();
        let form = $(this);
        let formData = new FormData(this);
        let saveBtn = $('#saveBtn');

        let selectedCategories = $('input[name="applicable_categories[]"]:checked').map(function() {
            return this.value;
        }).get().join(',');
        formData.set('applicable_categories', selectedCategories);

        saveBtn.html('<i class="spinner-border spinner-border-sm"></i> Saving...').prop('disabled', true);
        $('.error-text').text('');

        $.ajax({
            url: "{{ route('leave_type.store') }}",
            method: "POST",
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                if (response.status == 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: response.message,
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        table.ajax.reload(null, false);
                        $('#addLeaveType').modal('hide');
                        form[0].reset();
                        saveBtn.html('Save').prop('disabled', false);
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
                saveBtn.html('Save').prop('disabled', false);
            }
        });
    });

    // Edit Leave Type functionality
    $(document).on('click', '.edit-btn', function() {
        let id = $(this).data('id');
        $.ajax({
            url: "/leaves/leave_type/edit/" + id,
            method: "GET",
            success: function(data) {
                $('#editLeaveTypeForm #leave_type_id').val(data.id);
                $('#editLeaveTypeForm #edit_leave_name').val(data.leave_name);
                $('#editLeaveTypeForm #edit_short_code').val(data.short_code);
                $('#editLeaveTypeForm #edit_gender_applicability').val(data.gender_applicability);

                let expiresCheckbox = $('#edit_expires_annually');
                let carryForwardCheckbox = $('#edit_carry_forward_allowed');

                // पहले से मौजूद सभी 'change' इवेंट्स को हटा दें ताकि डुप्लीकेट न बने
                expiresCheckbox.off('change');
                carryForwardCheckbox.off('change');

                // डेटा के आधार पर चेकबॉक्स की स्थिति सेट करें
                expiresCheckbox.prop('checked', !!data.expires_annually);
                carryForwardCheckbox.prop('checked', !!data.carry_forward_allowed);
                
                // डेटा के आधार पर डिसेबल स्थिति सेट करें
                if (!!data.expires_annually) {
                    carryForwardCheckbox.prop('disabled', true);
                } else if (!!data.carry_forward_allowed) {
                    expiresCheckbox.prop('disabled', true);
                } else {
                    // अगर दोनों unchecked हैं, तो दोनों को enable करें
                    expiresCheckbox.prop('disabled', false);
                    carryForwardCheckbox.prop('disabled', false);
                }
                
                // अब, नए 'change' इवेंट्स को अटैच करें
                expiresCheckbox.on('change', function() {
                    if ($(this).is(':checked')) {
                        carryForwardCheckbox.prop('checked', false).prop('disabled', true);
                    } else {
                        carryForwardCheckbox.prop('disabled', false);
                    }
                });

                carryForwardCheckbox.on('change', function() {
                    if ($(this).is(':checked')) {
                        expiresCheckbox.prop('checked', false).prop('disabled', true);
                    } else {
                        expiresCheckbox.prop('disabled', false);
                    }
                });
                
                $('#editLeaveTypeForm #edit_sandwich_rule_applicable').prop('checked', !!data.sandwich_rule_applicable);
                $('#editLeaveTypeForm #edit_usable_during_notice_period').prop('checked', !!data.usable_during_notice_period);

                $('.edit-category-checkbox').prop('checked', false); // First, uncheck all
                let categories = data.applicable_categories ? data.applicable_categories.split(',') : [];
                categories.forEach(function(category) {
                    $(`#edit_applicable_categories_container input[value="${category.trim()}"]`).prop('checked', true);
                });
                
                $('#editLeaveType').modal('show');
            },
            error: function(xhr) {
                Swal.fire('Error', 'Could not fetch leave type data.', 'error');
            }
        });
    });

    // Update Leave Type Form Submission
    $('#editLeaveTypeForm').on('submit', function (e) {
        e.preventDefault();
        let form = $(this);
        let formData = new FormData(this);
        let updateBtn = $('#updateBtn');
        let id = $('#leave_type_id').val();

        let selectedCategories = $('#editLeaveTypeForm input[name="applicable_categories[]"]:checked').map(function() {
            return this.value;
        }).get().join(',');
        formData.set('applicable_categories', selectedCategories);
        
        formData.append('_token', '{{ csrf_token() }}');

        updateBtn.html('<i class="spinner-border spinner-border-sm"></i> Updating...').prop('disabled', true);
        $('.edit_leave_name_error').text('');
        $('.edit_short_code_error').text('');
        $('.edit_gender_applicability_error').text('');
        $('.edit_applicable_categories_error').text('');

        $.ajax({
            url: "/leaves/leave_type/update/" + id,
            method: "POST",
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                if (response.status == 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: response.message,
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        table.ajax.reload(null, false);
                        $('#editLeaveType').modal('hide');
                        form[0].reset();
                        updateBtn.html('Update').prop('disabled', false);
                    });
                }
            },
            error: function (xhr) {
                let errors = xhr.responseJSON.errors;
                if (errors) {
                    $.each(errors, function (key, value) {
                        $('.edit_' + key + '_error').text(value[0]);
                    });
                }
                updateBtn.html('Update').prop('disabled', false);
            }
        });
    });

    // Delete Leave Type
    $(document).on('click', '.delete-btn', function() {
        let id = $(this).data('id');
        Swal.fire({
            title: 'Are you sure?',
            text: "You want delete this Leave Type.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "/leaves/leave_type/delete/" + id,
                    method: "DELETE",
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function (response) {
                        if (response.status == 'success') {
                            Swal.fire(
                                'Deleted!',
                                response.message,
                                'success'
                            ).then(() => {
                                table.ajax.reload(null, false);
                            });
                        }
                    },
                    error: function (xhr) {
                        Swal.fire('Error', 'Could not delete leave type.', 'error');
                    }
                });
            }
        });
    });

    // --- CHECKBOX LOGIC FOR ADD MODAL ---
    $('#expires_annually').on('change', function() {
        if ($(this).is(':checked')) {
            $('#carry_forward_allowed').prop('disabled', true);
            $('#carry_forward_allowed').prop('checked', false);
        } else {
            $('#carry_forward_allowed').prop('disabled', false);
        }
    });

    $('#carry_forward_allowed').on('change', function() {
        if ($(this).is(':checked')) {
            $('#expires_annually').prop('disabled', true);
            $('#expires_annually').prop('checked', false);
        } else {
            $('#expires_annually').prop('disabled', false);
        }
    });

});
</script>
@endsection

<div class="page-wrapper">
    <div class="content">
        <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
            <div class="my-auto mb-2">
                <h2 class="mb-1">Leave Types</h2>
                <nav>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item active" aria-current="page">Leave Type List</li>
                    </ol>
                </nav>
            </div>
            <div class="d-flex my-xl-auto right-content align-items-center flex-wrap ">
                <div class="mb-2">
                    <a href="#" data-bs-toggle="modal" data-bs-target="#addLeaveType" class="btn btn-primary d-flex align-items-center"><i class="ti ti-circle-plus me-2"></i>Add Leave Type</a>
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
                                <th>Leave Name</th>
                                <th>Short Code</th>
                                <th>Expires Annually</th>
                                <th>Carry Forward</th>
                                <th>Applicable Categories</th>
                                <th>Gender Applicability</th>
                                <th>Sandwich Rule</th>
                                <th>Usable During Notice</th>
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

{{-- Add Leave Type Modal --}}
<div class="modal fade" id="addLeaveType">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Add Leave Type</h4>
                <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="addLeaveTypeForm">
                @csrf
                <div class="modal-body pb-0">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Leave Name</label>
                            <input type="text" name="leave_name" class="form-control" autocomplete="off">
                            <span class="text-danger error-text leave_name_error"></span>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Short Code</label>
                            <input type="text" name="short_code" class="form-control" autocomplete="off">
                            <span class="text-danger error-text short_code_error"></span>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Gender Applicability</label>
                            <select name="gender_applicability" class="form-control">
                                <option value="All">All</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                                <option value="Others">Others</option>
                            </select>
                            <span class="text-danger error-text gender_applicability_error"></span>
                        </div>

                        <div class="col-md-6 mb-3">
                            <div class="form-check mt-4">
                                <input class="form-check-input" type="checkbox" name="expires_annually" value="1" id="expires_annually">
                                <label class="form-check-label" for="expires_annually">Expires Annually</label>
                            </div>
                            <span class="text-danger error-text expires_annually_error"></span>
                        </div>

                        <div class="col-md-6 mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="carry_forward_allowed" value="1" id="carry_forward_allowed">
                                <label class="form-check-label" for="carry_forward_allowed">Carry Forward Allowed</label>
                            </div>
                            <span class="text-danger error-text carry_forward_allowed_error"></span>
                        </div>

                        <div class="col-md-6 mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="sandwich_rule_applicable" value="1" id="sandwich_rule_applicable">
                                <label class="form-check-label" for="sandwich_rule_applicable">Sandwich Rule Applicable</label>
                            </div>
                            <span class="text-danger error-text sandwich_rule_applicable_error"></span>
                        </div>

                        <div class="col-md-6 mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="usable_during_notice_period" value="1" id="usable_during_notice_period">
                                <label class="form-check-label" for="usable_during_notice_period">Usable During Notice Period</label>
                            </div>
                            <span class="text-danger error-text usable_during_notice_period_error"></span>
                        </div>

                        <div class="col-md-12 mb-3">
                            <label class="form-label">Applicable Categories</label>
                            <div class="form-control" style="height: auto; overflow-y: auto;">
                                @foreach($employeeTypes as $employeeType)
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="applicable_categories[]" value="{{ $employeeType->id }}" id="add_category_{{ $loop->index }}">
                                        <label class="form-check-label" for="add_category_{{ $loop->index }}">{{ $employeeType->name }}</label>
                                    </div>
                                @endforeach
                            </div>
                            <span class="text-danger error-text applicable_categories_error"></span>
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

{{-- Edit Leave Type Modal --}}
<div class="modal fade" id="editLeaveType">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Edit Leave Type</h4>
                <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editLeaveTypeForm">
                @csrf
                @method('POST')
                <input type="hidden" name="id" id="leave_type_id">
                <div class="modal-body pb-0">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Leave Name</label>
                            <input type="text" name="leave_name" id="edit_leave_name" class="form-control" autocomplete="off">
                            <span class="text-danger error-text edit_leave_name_error"></span>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Short Code</label>
                            <input type="text" name="short_code" id="edit_short_code" class="form-control" autocomplete="off">
                            <span class="text-danger error-text edit_short_code_error"></span>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Gender Applicability</label>
                            <select name="gender_applicability" id="edit_gender_applicability" class="form-control">
                                <option value="All">All</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                                <option value="Others">Others</option>
                            </select>
                            <span class="text-danger error-text edit_gender_applicability_error"></span>
                        </div>

                        <div class="col-md-6 mb-3">
                            <div class="form-check mt-4">
                                <input class="form-check-input" type="checkbox" name="expires_annually" value="1" id="edit_expires_annually">
                                <label class="form-check-label" for="edit_expires_annually">Expires Annually</label>
                            </div>
                            <span class="text-danger error-text edit_expires_annually_error"></span>
                        </div>

                        <div class="col-md-6 mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="carry_forward_allowed" value="1" id="edit_carry_forward_allowed">
                                <label class="form-check-label" for="edit_carry_forward_allowed">Carry Forward Allowed</label>
                            </div>
                            <span class="text-danger error-text edit_carry_forward_allowed_error"></span>
                        </div>

                        <div class="col-md-6 mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="sandwich_rule_applicable" value="1" id="edit_sandwich_rule_applicable">
                                <label class="form-check-label" for="edit_sandwich_rule_applicable">Sandwich Rule Applicable</label>
                            </div>
                            <span class="text-danger error-text edit_sandwich_rule_applicable_error"></span>
                        </div>

                        <div class="col-md-6 mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="usable_during_notice_period" value="1" id="edit_usable_during_notice_period">
                                <label class="form-check-label" for="edit_usable_during_notice_period">Usable During Notice Period</label>
                            </div>
                            <span class="text-danger error-text edit_usable_during_notice_period_error"></span>
                        </div>

                        <div class="col-md-12 mb-3">
                            <label class="form-label">Applicable Categories</label>
                            <div class="form-control" id="edit_applicable_categories_container" style="height: auto; overflow-y: auto;">
                                @foreach($employeeTypes as $employeeType)
                                    <div class="form-check">
                                        <input class="form-check-input edit-category-checkbox" type="checkbox" name="applicable_categories[]" value="{{ $employeeType->id }}" id="edit_category_{{ $loop->index }}">
                                        <label class="form-check-label" for="edit_category_{{ $loop->index }}">{{ $employeeType->name }}</label>
                                    </div>
                                @endforeach
                            </div>
                            <span class="text-danger error-text edit_applicable_categories_error"></span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-light border" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" id="updateBtn" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection