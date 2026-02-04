@extends('layout.admin')
@section('content')

    <div class="page-wrapper">
        <div class="content">
            <div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
                <div class="my-auto mb-2">
                    <h2 class="mb-1">Asset Type</h2>
                    <nav>
                        <ol class="breadcrumb mb-0">
                            {{-- <li class="breadcrumb-item">
                                Asset Type
                            </li> --}}
                            <li class="breadcrumb-item active" aria-current="page">Asset Type List</li>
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
                    <h5>Asset</h5>
                </div>
                <div class="card-body">
                    <div class="custom-datatable-filter">
                        <form method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="modal-body pb-0">
                                <div class="row">

                                    <div class="col-12 mb-3">
                                        <h4>Depreciation Rate : {{ $row->depreciation_rate ?? ""  }}%</h4>
                                    </div>

                                    <div class="col-sm-6 col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Select Category <span class="text-danger"> *</span></label>
                                            <select class="select form-control" name="category" required>
                                                 @foreach(App\Models\Asset_category::where('status','Y')->latest()->get() as $key => $value)
                                                <option value="{{ $value->id }}" <?= $row->category == $value->id ? "selected" : "" ?> >{{ $value->name ?? "" }}</option>
                                                @endforeach
                                            </select>
                                            <span class="text-danger error-text mt-1 d-block category_error"></span>
                                        </div>
                                    </div>
        
{{--         
                                    <div class="col-sm-6 col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Depreciation Rate ( % ) <span class="text-danger"> *</span></label>
                                            <input type="number" class="form-control" value="{{ old('name', $row->depreciation_rate ?? '') }}"  name="concession">
                                            <span class="text-danger error-text mt-1 d-block concession_error"></span>
                                        </div>
                                    </div> --}}

                                    <div class="col-sm-6 col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Asset Name <span class="text-danger"> *</span></label>
                                            <input type="text" class="form-control" name="name" value="{{ old('name', $row->name ?? '') }}">
                                            @error('name')
                                                <span class="text-danger mt-1 d-block">{{ $message }}</span>
                                            @enderror
                                        </div>									
                                    </div>

                                    <div class="col-sm-6 col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Prefix <span class="text-danger"> * </span></label>
                                            <input type="text" class="form-control" value="{{ old('prefix', $row->prefix ?? '') }}"  name="prefix">
                                    
                                            @error('prefix')
                                            <span class="text-danger mt-1 d-block">{{ $message }}</span>
                                        @enderror
                                        </div>									
                                    </div>

                                    
                                    <div class="col-sm-6 col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Status</label>
                                            <select class="select form-control" name="status">
                                                <option value="Y" {{ old('status', $row->status ?? '') == "Y" ? "selected" : "" }}>Active</option>
                                                <option value="N" {{ old('status', $row->status ?? '') == "N" ? "selected" : "" }}>Inactive</option>
                                            </select>
                                            @error('status')
                                                <span class="text-danger mt-1 d-block">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        
                            <div class="modal-footer">
                                <button type="button" class="btn btn-outline-light border me-2" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" id="saveBtn" class="btn btn-primary">Save</button>
                            </div>
                        </form>
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endsection