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
@endsection

<div class="page-wrapper">
    <div class="content">
        <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
            <div class="my-auto mb-2">
                <h2 class="mb-1">Policy / SOP Suggestions</h2>
                <nav>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="/dashboard"><i class="ti ti-smart-home"></i></a>
                        </li>
                        <li class="breadcrumb-item">
                            Policy
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Suggestions</li>
                    </ol>
                </nav>
            </div>
        </div>

        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between flex-wrap row-gap-3">
                <h5>Suggestions List</h5>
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

                    <table class="table datatable table-responsive w-100" id="datatable">
                       <thead class="thead-light">
                            <tr>
                                <th>S/N</th>
                                <th>Document Title</th>
                                <th>Employee Name</th>
                                <th>Suggestion</th>
                                <th>File</th>
                                <th>Uploaded Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($suggestions as $value)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $value->document_title }}</td>
                                <td>{{ $value->employee_name }}</td>
                                <td>{{ $value->suggestion }}</td>
                                <td>
                                    @if($value->file_path)
                                        <a href="{{ Storage::url($value->file_path) }}" target="_blank" class="btn btn-sm btn-outline-primary">View File</a>
                                    @else
                                        No File
                                    @endif
                                </td>
                                <td>{{ \Carbon\Carbon::parse($value->created_at)->format('d M Y H:i') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
