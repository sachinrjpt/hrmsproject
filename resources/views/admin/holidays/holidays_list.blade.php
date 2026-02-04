@extends('layout.admin')

@section('css')

<link href="{{ url('') }}/datatable/dataTables.bootstrap5.min.css" rel="stylesheet">
<link href="{{ url('') }}/datatable/buttons.bootstrap5.min.css" rel="stylesheet">
<style>
    div#datatable_wrapper {
        padding: 20px !important;
        padding-top: 0px !important;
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
        let table = $('#datatable').DataTable({
            responsive: true,
            ordering: false,
            dom: 'Bfrtip',
            buttons: [
                { extend: 'copy', className: 'btn btn-primary' },
                { extend: 'csv', className: 'btn btn-success' },
                { extend: 'excel', className: 'btn btn-info' },
                { extend: 'pdf', className: 'btn btn-danger' }
            ],
            drawCallback: function () {
                $('#datatable_info').appendTo('#customInfo');
                $('#datatable_paginate').appendTo('#customPagination');
            }
        });

        table.buttons().container().appendTo('#customButtons');
        $('#datatable_filter').appendTo('#customSearch');
        $('#customSearch input').addClass('form-control').attr('placeholder', 'Search...');

        // Auto-fill year on date change
        $('#holiday_date').on('change', function () {
            const year = new Date($(this).val()).getFullYear();
            $('#holiday_year').val(year);
        });

        // Auto-fill year in edit modals
        @foreach($holidays as $holiday)
        $('#edit_date_{{ $holiday->id }}').on('change', function () {
            const year = new Date($(this).val()).getFullYear();
            $('#edit_year_{{ $holiday->id }}').val(year);
        });
        @endforeach
    });

    function setDeleteId(id) {
        document.getElementById("confirm_delete").setAttribute("href", "/delete-row/holidays/" + id);
    }
</script>

@endsection

@section('content')

<div class="page-wrapper">
    <div class="content">
        <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
            <div class="my-auto mb-2">
                <h2 class="mb-1">Holidays</h2>
                <nav>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="/dashboard"><i class="ti ti-smart-home"></i></a></li>
                        <li class="breadcrumb-item active">Holiday List</li>
                    </ol>
                </nav>
            </div>
            <div class="d-flex my-xl-auto right-content align-items-center flex-wrap">
                <div class="mb-2">
                    <a href="#" data-bs-toggle="modal" data-bs-target="#add_holiday" class="btn btn-primary d-flex align-items-center">
                        <i class="ti ti-circle-plus me-2"></i>Add Holiday
                    </a>
                </div>
            </div>
        </div>

    <div class="card">
        <div class="card-header d-flex align-items-center justify-content-between">
            <h5>Holiday List</h5>
        </div>

        <div class="card-body p-0">
            @if(session()->has('success'))
                <div class="alert alert-success m-3">{{ session()->get('success') }}</div>
            @elseif(session()->has('error'))
                <div class="alert alert-danger m-3">{{ session()->get('error') }}</div>
            @endif

            <!-- CSV Upload Form -->
                <div class="mt-4 ms-3">
                <!-- Button to trigger the modal -->
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#uploadCSVModal">
                        Upload CSV
                    </button>
                    <a href="{{ route('holidays.export') }}" class="btn btn-success">
                        <i class="fas fa-download"></i> Example CSV
                    </a>

                </div>
                
                        
                        
                        <!-- Modal -->
                        <div class="modal fade" id="uploadCSVModal" tabindex="-1" aria-labelledby="uploadCSVModalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="uploadCSVModalLabel">Upload Holidays CSV</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <form action="{{ route('holidays.import') }}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            <div class="mb-3">
                                                <label for="csv_file" class="form-label">Choose CSV File</label>
                                                <input class="form-control" type="file" id="csv_file" name="csv_file" required>
                                            </div>
                                            <button type="submit" class="btn btn-primary">Import</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!--end Modal -->

    

            <div class="custom-datatable-filter table-responsive">
                <div class="d-flex justify-content-between align-items-center px-3">
                    <div id="customButtons"></div>
                    <div id="customSearch"></div>
                </div>

                <table class="table datatable w-100 table-hover" id="datatable">
                    <thead>
                        <tr>
                            <th>SL</th>
                            <th>Holiday Name</th>
                            <th>Date</th>
                            <th>Type</th>
                            <th>Year</th>
                            <th>Description</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($holidays as $holiday)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $holiday->name }}</td>
                            <td>{{ \Carbon\Carbon::parse($holiday->date)->format('d-m-Y') }}</td>
                            <td>{{ ucfirst($holiday->type) }}</td>
                            <td>{{ $holiday->year }}</td>
                            <td>{{ $holiday->description }}</td>
                            <td>
                                <a href="#" data-bs-toggle="modal" data-bs-target="#edit_holiday{{ $holiday->id }}" class="me-2"><i class="ti ti-edit"></i></a>
                                <a href="javascript:void(0);" onclick="setDeleteId({{ $holiday->id }})" data-bs-toggle="modal" data-bs-target="#delete_modal"><i class="ti ti-trash"></i></a>
                            </td>
                        </tr>

                        <!-- Edit Modal -->
                        <div class="modal fade" id="edit_holiday{{ $holiday->id }}">
                            <div class="modal-dialog modal-dialog-centered modal-md">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h4 class="modal-title">Edit Holiday</h4>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form action="{{ route('holidays.update', $holiday->id) }}" method="post">
                                        @csrf
                                        @method('put')
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label">Holiday Name</label>
                                                <input type="text" name="name" class="form-control" value="{{ $holiday->name }}" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Date</label>
                                                <input type="date" name="date" id="edit_date_{{ $holiday->id }}" class="form-control" value="{{ $holiday->date }}" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Type</label>
                                                <select name="type" class="form-select" required>
                                                    <option value="public" {{ $holiday->type == 'public' ? 'selected' : '' }}>Public</option>
                                                    <option value="optional" {{ $holiday->type == 'optional' ? 'selected' : '' }}>Optional</option>
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Description</label>
                                                <textarea name="description" class="form-control">{{ $holiday->description }}</textarea>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Year</label>
                                                <input type="text" name="year" id="edit_year_{{ $holiday->id }}" class="form-control" value="{{ $holiday->year }}" readonly>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn btn-primary">Save Changes</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </tbody>
                </table>

                <div class="d-flex justify-content-between align-items-center mx-3">
                    <div id="customInfo"></div>
                    <div id="customPagination"></div>
                </div>
            </div>
        </div>
    </div>
    <!-- Add Holiday Modal -->
    <div class="modal fade" id="add_holiday">
        <div class="modal-dialog modal-dialog-centered modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Add Holiday</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('holidays.store') }}" method="post">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Holiday Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Date</label>
                            <input type="date" name="date" id="holiday_date" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Type</label>
                            <select name="type" class="form-select" required>
                                <option value="public">Public</option>
                                <option value="optional">Optional</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control"></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Year</label>
                            <input type="text" name="year" id="holiday_year" class="form-control" readonly>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Add Holiday</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="delete_modal">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirm Delete</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete this holiday?</p>
                </div>
                <div class="modal-footer">
                    <a href="#" id="confirm_delete" class="btn btn-danger">Delete</a>
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                </div>
            </div>
        </div>
    </div>

</div>

@endsection   

