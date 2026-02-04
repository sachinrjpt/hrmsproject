@extends('layout.admin')
@section('content')


		<!-- Page Wrapper -->
		<div class="page-wrapper">
			<div class="content">

				<!-- Breadcrumb -->
				<div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
					<div class="my-auto mb-2">
						<h6 class="fw-medium d-inline-flex align-items-center mb-3 mb-sm-0"><a href="javascript:void(0)" onclick="history.back()">
							<i class="ti ti-arrow-left me-2"></i>Your Information</a>
						</h6>
					</div>
				</div>
				<!-- /Breadcrumb -->

				<div class="row">
					<div class="col-xl-4 theiaStickySidebar stickytop">
						<div class="card card-bg-1 stickychild">
							<div class="card-body p-0">
								<span class="avatar avatar-xl avatar-rounded border border-2 border-white m-auto d-flex mb-2">
                                    @php
                                    $profileImage = isset($row->profile_image) ? url($row->profile_image) : url('images/employees.png');
                                @endphp
                                <img src="{{ $profileImage }}" class="w-auto h-auto bg-white" alt="Img">
								</span>
								<div class="text-center px-3 pb-3 border-bottom">
									<div class="mb-3">
										<h5 class="d-flex align-items-center justify-content-center mb-1">{{ $row->first_name ?? "" }} {{ $row->middle_name ?? "" }} {{ $row->last_name ?? "" }} <i class="ti ti-discount-check-filled text-success ms-1"></i></h5>
                                        <span class="badge badge-soft-dark fw-medium me-2">
                                            <i class="ti ti-point-filled me-1"></i>{{ $row->designations->designation ?? "" }}
                                        </span>
										{{-- <span class="badge badge-soft-secondary fw-medium">10+ years of Experience</span> --}}
									</div>
									<div>
										<div class="d-flex align-items-center justify-content-between mb-2">
											<span class="d-inline-flex align-items-center">
												<i class="ti ti-id me-2"></i>
												Employee ID
											</span>
											<p class="text-dark">{{ $row->employee_id }}</p>
										</div>
										
										<div class="d-flex align-items-center justify-content-between mb-2">
											<span class="d-inline-flex align-items-center">
												<i class="ti ti-calendar-check me-2"></i>
												Date Of Join
											</span>
											<p class="text-dark">{{ \Carbon\Carbon::parse($row->created_at)->format('d-m-Y') }}
                                            </p>
										</div>
										
										{{-- <div class="row gx-2 mt-3">
											<div class="col-6">
												<div>
													<a href="/employees/updateemployee/{{ $row->id }}" class="btn btn-dark w-100" data-bs-toggle="modal" data-bs-target="#edit_employee"><i class="ti ti-edit me-1"></i>Edit Info</a>
												</div>
											</div>
											
										</div> --}}
									</div>
								</div>
								<div class="p-3 border-bottom">
									<div class="d-flex align-items-center justify-content-between mb-2">
										<h6>Basic information</h6>
									</div>
								
									<div class="d-flex align-items-center justify-content-between mb-2">
										<span class="d-inline-flex align-items-center">
											<i class="ti ti-mail-check me-2"></i>
											Email
										</span>
										<a href="mailto::{{ $row->email ?? "" }}" class="text-primary">{{ $row->email ?? "" }}</a>
									</div>

                                    <div class="d-flex align-items-center justify-content-between mb-2">
										<span class="d-inline-flex align-items-center">
											<i class="ti ti-phone me-2"></i>
											Phone
										</span>
										<p class="text-dark">{{ $row->phone ?? "" }}</p>
									</div>
                                   
                                    <div class="d-flex align-items-center justify-content-between mb-2">
										<span class="d-inline-flex align-items-center">
											<i class="ti ti-phone me-2"></i>
											Emergency Contact
										</span>
										<p class="text-dark">{{ $row->emergency_contact ?? "" }}</p>
									</div>

                                    <div class="d-flex align-items-center justify-content-between mb-2">
										<span class="d-inline-flex align-items-center">
											<svg width="15" class="me-1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M19.1642 12L12.9571 5.79291L11.5429 7.20712L16.3358 12L11.5429 16.7929L12.9571 18.2071L19.1642 12ZM13.5143 12L7.30722 5.79291L5.89301 7.20712L10.6859 12L5.89301 16.7929L7.30722 18.2071L13.5143 12Z"></path></svg>
											Country
										</span>
										<p class="text-dark">{{ $row->country ?? "" }}</p>
									</div>


                                    <div class="d-flex align-items-center justify-content-between mb-2">
										<span class="d-inline-flex align-items-center">
											<svg width="15" class="me-1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M19.1642 12L12.9571 5.79291L11.5429 7.20712L16.3358 12L11.5429 16.7929L12.9571 18.2071L19.1642 12ZM13.5143 12L7.30722 5.79291L5.89301 7.20712L10.6859 12L5.89301 16.7929L7.30722 18.2071L13.5143 12Z"></path></svg>
											State
										</span>
										<p class="text-dark">{{ $row->state ?? "" }}</p>
									</div>


                                    <div class="d-flex align-items-center justify-content-between mb-2">
										<span class="d-inline-flex align-items-center">
											<svg width="15" class="me-1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M19.1642 12L12.9571 5.79291L11.5429 7.20712L16.3358 12L11.5429 16.7929L12.9571 18.2071L19.1642 12ZM13.5143 12L7.30722 5.79291L5.89301 7.20712L10.6859 12L5.89301 16.7929L7.30722 18.2071L13.5143 12Z"></path></svg>
											District
										</span>
										<p class="text-dark">{{ $row->district ?? "" }}</p>
									</div>


                                    <div class="d-flex align-items-center justify-content-between mb-2">
										<span class="d-inline-flex align-items-center">
											<svg width="15" class="me-1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M19.1642 12L12.9571 5.79291L11.5429 7.20712L16.3358 12L11.5429 16.7929L12.9571 18.2071L19.1642 12ZM13.5143 12L7.30722 5.79291L5.89301 7.20712L10.6859 12L5.89301 16.7929L7.30722 18.2071L13.5143 12Z"></path></svg>
											Zip Code
										</span>
										<p class="text-dark">{{ $row->zip_code ?? "" }}</p>
									</div>


                                    <div class="d-flex align-items-center justify-content-between mb-2">
										<span class="d-inline-flex align-items-center">
											<svg width="15" class="me-1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M19.1642 12L12.9571 5.79291L11.5429 7.20712L16.3358 12L11.5429 16.7929L12.9571 18.2071L19.1642 12ZM13.5143 12L7.30722 5.79291L5.89301 7.20712L10.6859 12L5.89301 16.7929L7.30722 18.2071L13.5143 12Z"></path></svg>
											Attendance Time
										</span>
										<p class="text-dark">{{ $row->attendance_time ?? "" }}</p>
									</div>
                                
                                
                                    <div class="d-flex align-items-center justify-content-between mb-2">
										<span class="d-inline-flex align-items-center">
											<svg width="15" class="me-1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><path d="M19.1642 12L12.9571 5.79291L11.5429 7.20712L16.3358 12L11.5429 16.7929L12.9571 18.2071L19.1642 12ZM13.5143 12L7.30722 5.79291L5.89301 7.20712L10.6859 12L5.89301 16.7929L7.30722 18.2071L13.5143 12Z"></path></svg>
											Employee Type
										</span>
										<p class="text-dark">{{ $row->emp_type->name ?? "" }}</p>
									</div>
								</div>
								
							</div>
						</div>
					</div>
					<div class="col-xl-8">
						<div>
                            <div class="card">
                                <div class="card-body">


                                    @if(session()->has('success'))
                                    <div class="alert alert-solid-success alert-dismissible fade show">
                                            {{ session()->get('success') }}    
                                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"><i class="fas fa-xmark"></i></button>
                                    </div>
                                    @endif

                                    <form class="row" method="post">
                                        @csrf
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Current Password</label>
                                                <input name="current_password" type="password" class="form-control @error('current_password') is-invalid @enderror">
                                                @error('current_password')
                                                    <span class="text-danger error-text mt-1 d-block">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                    
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">New Password</label>
                                                <input name="new_password" type="password" class="form-control @error('new_password') is-invalid @enderror">
                                                @error('new_password')
                                                    <span class="text-danger error-text mt-1 d-block">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                    
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label">Confirm Password</label>
                                                <input name="new_password_confirmation" type="password" class="form-control @error('new_password_confirmation') is-invalid @enderror">
                                                @error('new_password_confirmation')
                                                    <span class="text-danger error-text mt-1 d-block">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                    
                                        <div class="col-md-12">
                                            <button type="submit" class="btn btn-primary">Update Password</button>
                                        </div>
                                    </form>
                                    
                                </div>
                                    </div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			{{-- <div class="footer d-sm-flex align-items-center justify-content-between border-top bg-white p-3">
				<p class="mb-0">2014 - 2025 &copy; SmartHR.</p>
				<p>Designed &amp; Developed By <a href="#" class="text-primary">Dreams</a></p>
			</div> --}}
		</div>
		<!-- /Page Wrapper -->

   
@endsection