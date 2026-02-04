@extends('layout.admin')
@section('content')


@section('css')
    <!-- DataTables CSS -->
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
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('inventory') }}",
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
            { data: 'asset_id', name: 'asset_id' },
            { data: 'asset_name', name: 'asset_name' },
            // Column for QR Code and Download Button
            {
                data: 'id', 
                name: 'id',
                orderable: false,
                searchable: false,
                render: function(data, type, row) {
                    // Generate the URL for the QR code image (assumed it’s stored in 'qrcodes')
                    let qrCodeImageUrl = "{{ asset('/storage/qrcodes/inventory_') }}" + data + ".svg";
                    
                    // Generate the download URL for the QR code
                    let downloadUrl = "{{ route('download_qr_code', ':id') }}".replace(':id', data);
                    
                    // Return HTML for the QR Code image and download button
                    return `
                        <div class="text-center">
                            <!-- Display the QR code image -->
                            <img src="${qrCodeImageUrl}" alt="QR Code" width="50" height="50"><br>
                            <!-- Download button for the QR code -->
                             <a href="${downloadUrl}" class="btn btn-sm btn-outline-primary mt-1">
                                <i class="fas fa-download"></i> QR
                            </a>
                        </div>
                    `;
                }
            },
            { data: 'depreciation_rate', name: 'depreciation_rate' },
            { data: 'purchase_date', name: 'purchase_date' },
            { data: 'puchase_cost', name: 'puchase_cost' },
            { data: 'vendor', name: 'vendor' },
            { data: 'project_name', name: 'project_name' },
            { data: 'project_code', name: 'project_code' },
            { data: 'project_activity', name: 'project_activity' },
            { data: 'voucher_number', name: 'voucher_number' },
            { data: 'voucher_date', name: 'voucher_date' },
            { data: 'status', name: 'status', orderable: false, searchable: false },
            { data: 'action', name: 'action', orderable: false, searchable: false }
        ],
        rowCallback: function (row, data, index) {
            $('td:eq(0)', row).html(index + 1 + table.page.info().start);
        },
        drawCallback: function () {
            // Move pagination and info to custom divs
            $('#datatable_info').appendTo('#customInfo');
            $('#datatable_paginate').appendTo('#customPagination');
        }
    });

    // Move buttons to custom div
    table.buttons().container().appendTo('#customButtons');

    // Move search input to custom div
    $('#datatable_filter').appendTo('#customSearch');

    // Optional: Add some styling for alignment
    $('#customSearch input').addClass('form-control').attr('placeholder', 'Search...');
});

</script>

<script>
    function setDeleteId(id) {
        let deleteUrl = "/delete-row/inventory/" + id;
        document.getElementById("confirm_delete").setAttribute("href", deleteUrl);
    }
</script>


@endsection

	<!-- Page Wrapper -->
    <div class="page-wrapper">
        <div class="content">
            <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
                <div class="my-auto mb-2">
                    <h2 class="mb-1">Inventory</h2>
                    <nav>
                        <ol class="breadcrumb mb-0">
                            {{-- <li class="breadcrumb-item">
                                Inventory
                            </li> --}}
                            <li class="breadcrumb-item active" aria-current="page">Inventory List</li>
                        </ol>
                    </nav>
                </div>
                <div class="d-flex my-xl-auto right-content align-items-center flex-wrap ">
                    <div class="mb-2">
                        <a href="/asset/add-inventory"  class="btn btn-primary d-flex align-items-center"><i class="ti ti-circle-plus me-2"></i>Add Inventory</a>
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
                    <h5>Inventory</h5>
                </div>
                <div class="card-body p-0">
                    <div class="custom-datatable-filter table-responsive">

                        <div class="d-flex justify-content-between align-items-center px-3">
                            <div id="customButtons"></div> <!-- Buttons will be placed here -->
                            <div id="customSearch"></div>  <!-- Search box will be placed here -->
                        </div>

                        <table class="table datatable table-responsive w-100 table-hover" id="datatable">
                            <thead class="thead-light">
                                <tr>
                                    <th>S/N</th>
                                    <th>Asset Id</th>
                                    <th>Asset Name</th>
                                    <th>QR Code</th>
                                    <th>Description Rate(%)</th>
                                    <th>Purchase Date</th>
                                    <th>Purchase Cost</th>
                                    <th>Vendor</th>
                                    <th>Project Name</th>
                                    <th>Project Code</th>
                                    <th>Project Activity</th>
                                    <th>Voucher Number</th>
                                    <th>Voucher Date</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                        </tbody>
                        </table>

                            <div class="d-flex justify-content-between align-items-center mx-3">
                                <div id="customInfo"></div>
                                <div id="customPagination"></div>
                            </div>

                    </div>
                </div>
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