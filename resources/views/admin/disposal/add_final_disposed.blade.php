@extends('layout.admin')

@section('content')
<div class="page-wrapper">
    <div class="content">
        <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
            <div class="my-auto mb-2">
                <h2 class="mb-1">Final Destroyed Information</h2>
                <nav>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item active" aria-current="page">Final Destroyed Information</li>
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

            <div class="card-header d-flex align-items-center justify-content-between flex-wrap">
                <h5>Final Destroyed Information</h5>
            </div>

            <div class="card-body">
                <form id="inventory_form" enctype="multipart/form-data" method="POST" action="{{ route('add_final_disposed', $row->id ?? '') }}">
                    @csrf
                    <div class="row">

                        {{-- Asset ID --}}
                        <div class="col-sm-6 col-md-4 mb-3">
                            <label class="form-label">Asset ID<span class="text-danger"> *</span></label>
                            <input type="text" class="form-control bg-light" name="asset_id" value="{{ old('asset_id', $row->asset_id ?? '') }}" readonly>
                            <span class="text-danger error-text asset_id_error"></span>
                        </div>

                        {{-- Asset Name --}}
                        {{-- Hidden field for actual ID to be submitted --}}
                        <input type="hidden" name="asset_name" value="{{ old('asset_name', $row->asset_name ?? '') }}">

                        {{-- Visible name (readonly) --}}
                        <div class="col-sm-6 col-md-4 mb-3">
                            <label class="form-label">Asset Name<span class="text-danger"> *</span></label>
                            <input type="text" class="form-control bg-light"
                                value="{{ $row->assetType->name ?? '' }}" readonly>
                            <span class="text-danger error-text asset_name_error"></span>
                        </div>


                        {{-- Disposal Date --}}
                        <div class="col-sm-6 col-md-4 mb-3">
                            <label class="form-label">Disposal Date<span class="text-danger"> *</span></label>
                            <input type="date" class="form-control" name="disposal_date" value="{{ old('disposal_date', $row->disposal_date ?? '') }}" required>
                            <span class="text-danger error-text disposal_date_error"></span>
                        </div>

                        {{-- Disposal Method --}}
                        <div class="col-sm-6 col-md-4 mb-3">
                            <label class="form-label">Disposal Method<span class="text-danger"> *</span></label>
                            <select class="form-control" name="disposal_method" required>
                                <option value="" disabled {{ empty($row->disposal_method) ? 'selected' : '' }}>--Selected--</option>
                                @foreach (['Sold', 'Donated', 'Scrapped', 'Recycled', 'Destroyed', 'Returned to Vendor'] as $method)
                                    <option value="{{ $method }}" {{ old('disposal_method', $row->disposal_method ?? '') == $method ? 'selected' : '' }}>{{ $method }}</option>
                                @endforeach
                            </select>
                            <span class="text-danger error-text disposal_method_error"></span>
                        </div>

                        {{-- Recipient Name --}}
                        <div class="col-sm-6 col-md-4 mb-3">
                            <label class="form-label">Recipient Name<span class="text-danger"> *</span></label>
                            <input type="text" class="form-control" name="recipient_name" value="{{ old('recipient_name', $row->recipient_name ?? '') }}" required>
                            <span class="text-danger error-text recipient_name_error"></span>
                        </div>

                        {{-- Recipient Contact --}}
                        <div class="col-sm-6 col-md-4 mb-3">
                            <label class="form-label">Recipient Contact<span class="text-danger"> *</span></label>
                            <input type="text" class="form-control" name="recipient_contact" value="{{ old('recipient_contact', $row->recipient_contact ?? '') }}" required>
                            <span class="text-danger error-text recipient_contact_error"></span>
                        </div>

                        {{-- Amount Received --}}
                        <div class="col-sm-6 col-md-4 mb-3">
                            <label class="form-label">Amount Received<span class="text-danger"> *</span></label>
                            <input type="number" class="form-control" name="amount_received" value="{{ old('amount_received', $row->amount_received ?? '') }}" required>
                            <span class="text-danger error-text amount_received_error"></span>
                        </div>

                        {{-- Mode Of Transfer --}}
                        <div class="col-sm-6 col-md-4 mb-3">
                            <label class="form-label">Mode Of Transfer</label>
                            <select class="form-control" name="mode_of_transfer" required>
                                <option value="" disabled {{ empty($row->mode_of_transfer) ? 'selected' : '' }}>--Selected--</option>
                                @foreach (['Physical', 'Courier', 'Bank', 'Cash', 'UPI', 'Internal Shift'] as $mode)
                                    <option value="{{ $mode }}" {{ old('mode_of_transfer', $row->mode_of_transfer ?? '') == $mode ? 'selected' : '' }}>{{ $mode }}</option>
                                @endforeach
                            </select>
                            <span class="text-danger error-text mode_of_transfer_error"></span>
                        </div>

                        {{-- Supporting Documents --}}
                        <div class="col-sm-6 col-md-4 mb-3">
                            <label class="form-label">Supporting Documents<span class="text-danger"> *</span></label>
                            <input type="file" class="form-control" name="supporting_documents">
                            <span class="text-danger error-text supporting_documents_error"></span>
                        </div>

                        {{-- Final Remarks --}}
                        <div class="col-sm-6 col-md-4 mb-3">
                            <label class="form-label">Final Remarks<span class="text-danger"> *</span></label>
                            <input type="text" class="form-control" name="final_remarks" value="{{ old('final_remarks', $row->final_remarks ?? '') }}" required>
                            <span class="text-danger error-text final_remarks_error"></span>
                        </div>


                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">Save</button>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
@section('js')
<script>
$(document).ready(function () {
    $('#inventory_form').submit(function (e) {
        e.preventDefault();
        var form = $(this);
        var formData = new FormData(this);
        var saveBtn = form.find('button[type="submit"]');

        saveBtn.html('<i class="spinner-border spinner-border-sm"></i> Saving...').prop('disabled', true);

        $.ajax({
            url: form.attr('action'),
            method: "POST",
            data: formData,
            processData: false,
            contentType: false,
            beforeSend: function () {
                $('.error-text').text('');
            },
            success: function (response) {
                if (response.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: response.message,
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.href = "/user/disposal/final_disposal"; 
                    });
                }
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    var errors = xhr.responseJSON.errors;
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
@endsection
