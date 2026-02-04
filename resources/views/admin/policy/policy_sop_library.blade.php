@extends('layout.admin')
@section('content')

@section('css')
    <link href="{{ url('') }}/datatable/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="{{ url('') }}/datatable/buttons.bootstrap5.min.css" rel="stylesheet">
    <style>
        .dataTables_wrapper .dataTables_scrollBody {
            max-height: 400px;
        }
        .dataTables_wrapper {
            overflow-x: auto;
        }
    </style>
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

<script>
    $(document).ready(function () {
        $('#datatable').DataTable({
            responsive: false,
            ordering: false,
            dom: 'Bfrtip',
            buttons: [
                { extend: 'copy', className: 'btn btn-primary' },
                { extend: 'csv', className: 'btn btn-success' },
                { extend: 'excel', className: 'btn btn-info' },
                { extend: 'pdf', className: 'btn btn-danger' }
            ],
            scrollY: '400px',
            scrollX: true,
            scrollCollapse: true
        });
    });
</script>

<script>
    function setDeleteId(id) {
        let deleteUrl = "/policy/policy_sop_library/" + id;
        document.getElementById("confirm_delete_form").action = deleteUrl;
    }

    // Function to populate edit modal
    function populateEditModal(id) {
        // Check user designation on the client-side as well for a better user experience
        const userDesignation = {{ $userDesignation ?? 'null' }};
        if (userDesignation != 2) {
            alert('You do not have permission to edit documents.');
            return;
        }

        $.ajax({
            url: `/policy/policy_sop_library/${id}/edit`,
            method: 'GET',
            success: function(data) {
                $('#edit_policy_sop_id').val(data.id);
                $('#edit_document_title').val(data.document_title);
                $('#edit_description').val(data.description);
                $('#edit_document_language').val(data.document_language);
                $('#edit_category').val(data.category_id);
                $('#edit_version').val(data.version);
                
                if (data.status == "Published") {
                    $('#edit_status_published').prop('checked', true);
                } else {
                    $('#edit_status_draft').prop('checked', true);
                }

                $('#editPolicySopForm').attr('action', `/policy/policy_sop_library/${data.id}`);
            },
            error: function(error) {
                console.log(error);
                alert('Error fetching data for edit or you do not have permission.');
            }
        });
    }
</script>
@endsection

<div class="page-wrapper">
    <div class="content">
        <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
            <div class="my-auto mb-2">
                <h2 class="mb-1">Policy & SOP Library</h2>
                <nav>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="/dashboard"><i class="ti ti-smart-home"></i></a>
                        </li>
                        <li class="breadcrumb-item">
                            Policy
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Policy & SOP Library</li>
                    </ol>
                </nav>
            </div>
            <div class="d-flex my-xl-auto right-content align-items-items flex-wrap ">
                <div class="mb-2 d-flex align-items-center">
                    {{-- Check user designation to show the appropriate button --}}
                    @if ($userDesignation == 2)
                    <a href="https://civilstudyiq.shop/policy/policies_categories" class="btn btn-info d-flex align-items-center me-2"><i class="ti ti-circle-plus me-2"></i>Add Category</a> 
                    <a href="#" data-bs-toggle="modal" data-bs-target="#add_policy_sop" class="btn btn-primary d-flex align-items-center">
                        <i class="ti ti-circle-plus me-2"></i>Add Policy/SOP
                    </a>
                    @else
                   <a href="#" class="btn btn-warning d-flex align-items-center"
                       data-bs-toggle="modal" data-bs-target="#suggestion_edit_modal">
                        <i class="ti ti-edit me-2"></i>Suggestion Edit
                    </a>
                    @endif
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
                <h5>Policy & SOP List</h5>
            </div>
            <div class="card-body p-0">
                <div class="custom-datatable-filter ">
                    @if(session()->has('success'))
                    <div class="alert alert-solid-success alert-dismissible fade show m-3">
                        {{ session()->get('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"><i class="fas fa-xmark"></i></button>
                    </div>
                    @endif
                    @if(session()->has('error'))
                    <div class="alert alert-solid-danger alert-dismissible fade show m-3">
                        {{ session()->get('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"><i class="fas fa-xmark"></i></button>
                    </div>
                    @endif
                    @if ($errors->any())
                    <div class="alert alert-solid-danger alert-dismissible fade show m-3">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"><i class="fas fa-xmark"></i></button>
                    </div>
                    @endif

                    <table class="table datatable table-responsive" id="datatable">
                        <thead class="thead-light">
                            <tr>
                                <th>S/N</th>
                                <th>Document Title</th>
                                <th>Description</th>
                                <th>Language</th>
                                <th>Category</th>
                                <th>Version</th>
                                <th>Upload Date</th>
                                <th>Status</th>
                                <th>Uploaded By</th>
                                <th>File</th>
                                {{-- Conditionally hide the Action column --}}
                                @if ($userDesignation == 2)
                                <th>Action</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data as $value)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <h6 class="fw-medium fs-14 text-dark">{{ $value->document_title }}</h6>
                                </td>
                                <td>{{ Str::limit($value->description, 50) }}</td>
                                <td>{{ $value->document_language }}</td>
                                <td>{{ $value->category->name ?? 'N/A' }}</td>
                                <td>{{ $value->version }}</td>
                                <td>{{ $value->upload_date->format('d M Y H:i') }}</td>
                                <td>
                                    @if($value->status == "Published")
                                    <span class="badge badge-success d-inline-flex align-items-center badge-xs">
                                        <i class="ti ti-point-filled me-1"></i>Published
                                    </span>
                                    @else
                                    <span class="badge badge-warning d-inline-flex align-items-center badge-xs">
                                        <i class="ti ti-point-filled me-1"></i>Draft
                                    </span>
                                    @endif
                                </td>
                                <td>
                                    {{ $value->uploader ?
                                        $value->uploader->first_name .
                                        ($value->uploader->middle_name ? ' ' . $value->uploader->middle_name : '') .
                                        ' ' . $value->uploader->last_name
                                        : 'N/A'
                                    }}
                                </td>
                                <td>
                                    @if($value->file_path)
                                        <a href="{{ Storage::url($value->file_path) }}" target="_blank" class="btn btn-sm btn-outline-primary">View File</a>
                                    @else
                                        No File
                                    @endif
                                </td>
                                {{-- Conditionally hide the Action column cells --}}
                                @if ($userDesignation == 2)
                                <td>
                                    <div class="action-icon d-inline-flex">
                                        <a href="#" class="me-2" data-bs-toggle="modal" data-bs-target="#edit_policy_sop" onclick="populateEditModal({{ $value->id }})">
                                            <i class="ti ti-edit"></i>
                                        </a>
                                        <a href="javascript:void(0);" onclick="setDeleteId({{ $value->id }})" data-bs-toggle="modal" data-bs-target="#delete_modal">
                                            <i class="ti ti-trash"></i>
                                        </a>
                                    </div>
                                </td>
                                @endif
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Add Policy/SOP Modal (Only for designation 2) --}}
@if ($userDesignation == 2)
<div class="modal fade" id="add_policy_sop">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Add Policy/SOP Document</h4>
                <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal" aria-label="Close">
                    <i class="ti ti-x"></i>
                </button>
            </div>
            <form action="{{ route('policy_sop_library.store') }}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="modal-body pb-0">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label class="form-label">Document Title <span class="text-danger">*</span></label>
                                <input type="text" name="document_title" class="form-control" required value="{{ old('document_title') }}">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label class="form-label">Description (max 500 chars)</label>
                                <textarea name="description" class="form-control" rows="3" maxlength="500">{{ old('description') }}</textarea>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Upload File (.pdf, .docx, .xls — max 10 MB) <span class="text-danger">*</span></label>
                                <input type="file" name="upload_file" class="form-control" accept=".pdf,.docx,.xls,.xlsx" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Document Language <span class="text-danger">*</span></label>
                                <select class="form-select" name="document_language" required>
                                    <option value="">Select Language</option>
                                    <option value="English" {{ old('document_language') == 'English' ? 'selected' : '' }}>English</option>
                                    <option value="Gujarati" {{ old('document_language') == 'Gujarati' ? 'selected' : '' }}>Gujarati</option>
                                    <option value="Hindi" {{ old('document_language') == 'Hindi' ? 'selected' : '' }}>Hindi</option>
                                    <option value="Other" {{ old('document_language') == 'Other' ? 'selected' : '' }}>Other</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Category <span class="text-danger">*</span></label>
                                <select class="form-select" name="category_id" required>
                                    <option value="">Select Category</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Version</label>
                                <input type="text" name="version" class="form-control" placeholder="e.g. v1.0" value="{{ old('version') }}">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label class="form-label">Status <span class="text-danger">*</span></label>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="status" id="status_draft" value="Draft" {{ old('status', 'Draft') == 'Draft' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="status_draft">Draft</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="status" id="status_published" value="Published" {{ old('status') == 'Published' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="status_published">Published</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light me-2" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Document</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

{{-- Edit Policy/SOP Modal (Only for designation 2) --}}
@if ($userDesignation == 2)
<div class="modal fade" id="edit_policy_sop">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content" id="edit_designationcontent">
            <div class="modal-header">
                <h4 class="modal-title">Edit Policy/SOP Document</h4>
                <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal" aria-label="Close">
                    <i class="ti ti-x"></i>
                </button>
            </div>
            <form id="editPolicySopForm" action="" method="post" enctype="multipart/form-data">
                @csrf
                @method('put')
                <input type="hidden" name="id" id="edit_policy_sop_id">
                <div class="modal-body pb-0">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label class="form-label">Document Title <span class="text-danger">*</span></label>
                                <input type="text" name="document_title" id="edit_document_title" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label class="form-label">Description (max 500 chars)</label>
                                <textarea name="description" id="edit_description" class="form-control" rows="3" maxlength="500"></textarea>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Upload File (.pdf, .docx, .xls — max 10 MB)</label>
                                <input type="file" name="upload_file" class="form-control" accept=".pdf,.docx,.xls,.xlsx">
                                <small class="form-text text-muted">Leave blank to keep the current file.</small>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Document Language <span class="text-danger">*</span></label>
                                <select class="form-select" name="document_language" id="edit_document_language" required>
                                    <option value="">Select Language</option>
                                    <option value="English">English</option>
                                    <option value="Gujarati">Gujarati</option>
                                    <option value="Hindi">Hindi</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Category <span class="text-danger">*</span></label>
                                <select class="form-select" name="category_id" id="edit_category" required>
                                    <option value="">Select Category</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Version</label>
                                <input type="text" name="version" id="edit_version" class="form-control" placeholder="e.g. v1.0">
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label class="form-label">Status <span class="text-danger">*</span></label>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="status" id="edit_status_draft" value="Draft">
                                    <label class="form-check-label" for="edit_status_draft">Draft</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="status" id="edit_status_published" value="Published">
                                    <label class="form-check-label" for="edit_status_published">Published</label>
                                </div>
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
@endif

{{-- Delete Confirmation Modal (Only for designation 2) --}}
@if ($userDesignation == 2)
<div class="modal fade" id="delete_modal">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body text-center">
                <span class="avatar avatar-xl bg-transparent-danger text-danger mb-3">
                    <i class="ti ti-trash-x fs-36"></i>
                </span>
                <h4 class="mb-1">Confirm Delete</h4>
                <p class="mb-3">Are you sure! You want to delete this item.</p>
                <div class="d-flex justify-content-center">
                    <a href="javascript:void(0);" class="btn btn-light me-3" data-bs-dismiss="modal">Cancel</a>
                    <form id="confirm_delete_form" method="POST" action="">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Yes, Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endif




{{-- Suggestion Edit Modal (For non-designation=2 users) --}}
@if ($userDesignation != 2)
<div class="modal fade" id="suggestion_edit_modal">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Suggest an Edit</h4>
                <button type="button" class="btn-close custom-btn-close" data-bs-dismiss="modal" aria-label="Close">
                    <i class="ti ti-x"></i>
                </button>
            </div>
            <form action="{{ route('policy.suggestions.store') }}" method="POST" enctype="multipart/form-data">
                   @csrf
                <div class="modal-body pb-0">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label class="form-label">Select Document <span class="text-danger">*</span></label>
                                <select class="form-select" name="document_id" required>
                                    <option value="">-- Select Document --</option>
                                    @foreach($data as $doc)
                                        <option value="{{ $doc->id }}">{{ $doc->document_title }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label class="form-label">Describe Suggestion <span class="text-danger">*</span></label>
                                <textarea name="suggestion" class="form-control" maxlength="300" rows="3" required></textarea>
                                <small class="form-text text-muted">Max 300 characters</small>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="mb-3">
                                <label class="form-label">Attach Supporting File (Optional, .pdf/.doc, max 5MB)</label>
                                <input type="file" name="supporting_file" class="form-control" accept=".pdf,.doc,.docx">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light me-2" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Submit Suggestion</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

@endsection