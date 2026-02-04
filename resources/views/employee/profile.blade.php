@extends('layout.admin')
@section('content')


@section('js')

<script>
document.addEventListener('DOMContentLoaded', function() {
    // tenure-display क्लास वाले सभी एलिमेंट्स को चुनें
    const tenureElements = document.querySelectorAll('.tenure-display');

    tenureElements.forEach(tenureElement => {
        // data-joining-date एट्रीब्यूट से Joining Date निकालें
        const joiningDateString = tenureElement.getAttribute('data-joining-date');

        if (joiningDateString) {
            // JavaScript Date ऑब्जेक्ट बनाएँ
            const joiningDate = new Date(joiningDateString);
            const now = new Date();

            const diffTime = Math.abs(now - joiningDate);
            const totalDays = Math.floor(diffTime / (1000 * 60 * 60 * 24));

            // year, month और दिनों की गणना करें (लगभग)
            const years = Math.floor(totalDays / 365);
            const remainingDaysAfterYears = totalDays % 365;
            const months = Math.floor(remainingDaysAfterYears / 30);
            const days = remainingDaysAfterYears % 30;

            let result = [];
            if (years > 0) {
                result.push(`${years} year`);
            }
            if (months > 0) {
                result.push(`${months} month`);
            }
            if (days > 0) {
                result.push(`${days} days`);
            }

            // अगर कोई वैल्यू नहीं है तो '0 दिन' दिखाएं
            if (result.length === 0) {
                tenureElement.textContent = "0 दिन";
            } else {
                tenureElement.textContent = result.join(' ');
            }
        } else {
            tenureElement.textContent = "N/A";
        }
    });
});
</script>
@endsection
		<!-- Page Wrapper -->
		<div class="page-wrapper">
			<div class="content">

				<!-- Breadcrumb -->
				<div class="d-md-flex d-block align-items-center justify-content-between page-breadcrumb mb-3">
					<div class="my-auto mb-2">
						<h6 class="fw-medium d-inline-flex align-items-center mb-3 mb-sm-0"><a href="/employees/list">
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
												<i class="ti ti-id me-2"></i>
												Date of joining
											</span>
											<!--<p class="text-dark">-->
           <!--                     {{ $row->joining_date ?? null }}-->
           <!--                 </p>-->
           <p class="text-dark"> 
  {{ $row->joining_date ?? 'DD-MM-YYYY' }}
</p>
										</div>
										
									<div class="d-flex align-items-center justify-content-between mb-2">
                                        <span class="d-inline-flex align-items-center">
                                            <i class="ti ti-calendar-stats me-2"></i>
                                            Tenure of Work
                                        </span>
                                        <p class="text-dark tenure-display" data-joining-date="{{ $row->joining_date ?? null }}">
                                        </p>
                                    </div>
										
										
										<div class="row gx-2 mt-3">
											<div class="col-6">
												<div>
													<a href="/employees/updateemployee/{{ $row->id }}" class="btn btn-dark w-100" data-bs-toggle="modal" data-bs-target="#edit_employee"><i class="ti ti-edit me-1"></i>Edit Info</a>
												</div>
											</div>
											
										</div>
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
							<div class="tab-content custom-accordion-items">
								<div class="tab-pane active show" id="bottom-justified-tab1" role="tabpanel">
									<div class="accordion accordions-items-seperate" id="accordionExample">
								
										<div class="accordion-item">
                                            <div class="accordion-header" id="headingTwo">
                                                <div class="accordion-button">
                                                    <div class="d-flex align-items-center flex-fill">
                                                        <h5>Bank Information</h5>
														<a href="#" class="d-flex align-items-center ms-auto collapsed collapse-arrow"  data-bs-toggle="collapse" data-bs-target="#primaryBorderTwo" aria-expanded="false" aria-controls="primaryBorderTwo">
															<i class="ti ti-chevron-down fs-18"></i>
														</a>
                                                    </div>
                                                </div>
                                            </div>
											<div id="primaryBorderTwo" class="accordion-collapse collapse border-top" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
												<div class="accordion-body">
                                                    <div class="row">
                                                        <div class="mb-3 col-md-0 col-sm-6 col-md-3">
                                                            <span class="d-inline-flex align-items-center">
                                                                Bank Name
                                                            </span>
                                                            <h6 class="d-flex align-items-center fw-medium mt-1">{{ $row->bank_name ?? "" }}</h6>
                                                        </div>
                                                        <div class="mb-3 col-md-0 col-sm-6 col-md-3">
                                                            <span class="d-inline-flex align-items-center">
                                                                Bank account no
                                                            </span>
                                                            <h6 class="d-flex align-items-center fw-medium mt-1">{{ $row->account_number ?? "" }}</h6>
                                                        </div>
                                                        <div class="mb-3 col-md-0 col-sm-6 col-md-3">
                                                            <span class="d-inline-flex align-items-center">
                                                                IFSC Code
                                                            </span>
                                                            <h6 class="d-flex align-items-center fw-medium mt-1">{{ $row->ifsc_code ?? "" }}</h6>
                                                        </div>
                                                        <div class="mb-3 col-md-0 col-sm-6 col-md-3">
                                                            <span class="d-inline-flex align-items-center">
                                                                Branch
                                                            </span>
                                                            <h6 class="d-flex align-items-center fw-medium mt-1">{{ $row->branch_address ?? "" }}</h6>
                                                        </div>


                                                        <div class="mb-3 col-md-0 col-sm-6 col-md-3">
                                                            <span class="d-inline-flex align-items-center">
                                                                Account Holder's Name
                                                            </span>
                                                            <h6 class="d-flex align-items-center fw-medium mt-1">{{ $row->account_holder_name ?? "" }}</h6>
                                                        </div>
                                                      
                                                        <div class="mb-3 col-md-0 col-sm-6 col-md-3">
                                                            <span class="d-inline-flex align-items-center">
                                                                Type of Account
                                                            </span>
                                                            <h6 class="d-flex align-items-center fw-medium mt-1">{{ $row->account_type ?? "" }}</h6>
                                                        </div>

                                                    </div>
                                                </div>
											</div>
										</div>
										<div class="accordion-item">
                                            <div class="accordion-header" id="headingThree">
                                                <div class="accordion-button">
													<div class="d-flex align-items-center justify-content-between flex-fill">
														<h5>Salary Information</h5>														
														<div class="d-flex">
															
															<a href="#" class="d-flex align-items-center collapsed collapse-arrow" data-bs-toggle="collapse" data-bs-target="#primaryBorderThree" aria-expanded="false" aria-controls="primaryBorderThree">
																<i class="ti ti-chevron-down fs-18"></i>
															</a>
														</div>
													</div>
												</div>                                       
                                            </div>
											<div id="primaryBorderThree" class="accordion-collapse collapse border-top" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
												<div class="accordion-body">
													<div class="row">
                                                        <div class="mb-3  col-sm-12 col-md-12">
                                                            <span class="d-inline-flex align-items-center">
                                                                Salary Type
                                                            </span>
                                                            <h6 class="d-flex align-items-center fw-medium mt-1">
                                                                {{ $row->salaryType == "consultant" ? "FOR CONSULTANTS" : ($row->salaryType == "permanent" ? "FOR PERMANENT" : "N/A") }}
                                                            </h6>
                                                            
                                                        </div>



                                                        <div class="mb-3 col-sm-6 col-md-6">
                                                            <span class="d-inline-flex align-items-center">
                                                                Probation Start Date (Only for those on Probation)
                                                            </span>
                                                            <h6 class="d-flex align-items-center fw-medium mt-1">
                                                                <!--{{ \Carbon\Carbon::parse($row->probation_start_date)->format('d-m-Y') }}-->
                                                                {{ $row->probation_start_date  ? \Carbon\Carbon::parse($row->probation_start_date)->format('d-m-Y') : 'DD-MM-YYYY' }}
                                                            </h6>
                                                            
                                                        </div>

                                                        <div class="mb-3 col-sm-6 col-md-6">
                                                            <span class="d-inline-flex align-items-center">
                                                                Probation End Date (Only for those on Probation)
                                                            </span>
                                                            <h6 class="d-flex align-items-center fw-medium mt-1">
                                                                <!--{{ \Carbon\Carbon::parse($row->probation_end_date)->format('d-m-Y') }}-->
                                                                {{ $row->probation_end_date ? \Carbon\Carbon::parse($row->probation_end_date)->format('d-m-Y') : 'DD-MM-YYYY' }}
                                                            </h6>
                                                            
                                                        </div>
                                                       
                                                       
                                                        <div class="mb-3 col-sm-3 col-md-3">
                                                            <span class="d-inline-flex align-items-center">
                                                                Start Date
                                                            </span>
                                                            <h6 class="d-flex align-items-center fw-medium mt-1">
                                                                <!--{{ \Carbon\Carbon::parse($row->start_date)->format('d-m-Y') }}-->
                                                                {{ $row->start_date ? \Carbon\Carbon::parse($row->start_date)->format('d-m-Y'): 'DD-MM-YYYY' }}
                                                            </h6>
                                                            
                                                        </div>
                                                       
                                                        <div class="mb-3 col-sm-3 col-md-3">
                                                            <span class="d-inline-flex align-items-center">
                                                                End Date
                                                            </span>
                                                            <h6 class="d-flex align-items-center fw-medium mt-1">
                                                                <!--{{ \Carbon\Carbon::parse($row->end_date)->format('d-m-Y') }}-->
                                                                {{ $row->end_date ? \Carbon\Carbon::parse($row->end_date)->format('d-m-Y'): 'DD-MM-YYYY' }}
                                                            </h6>
                                                            
                                                        </div>


                                                        <div class="mb-3 col-sm-3 col-md-3">
                                                            <span class="d-inline-flex align-items-center">
                                                                Monthly Consultancy (INR)
                                                            </span>
                                                            <h6 class="d-flex align-items-center fw-medium mt-1">
                                                               {{ $row->monthly_consultancy ?? "" }}
                                                            </h6>
                                                        </div>


                                                        <div class="mb-3 col-sm-3 col-md-3">
                                                            <span class="d-inline-flex align-items-center">
                                                                Increment (INR)
                                                            </span>
                                                            <h6 class="d-flex align-items-center fw-medium mt-1">
                                                               {{ $row->increment ?? "" }}
                                                            </h6>
                                                        </div>

                                                        <div class="mb-3 col-sm-3 col-md-3">
                                                            <span class="d-inline-flex align-items-center">
                                                                Staff Loan Installment
                                                            </span>
                                                            <h6 class="d-flex align-items-center fw-medium mt-1">
                                                               {{ $row->staff_loan_installment ?? "" }}
                                                            </h6>
                                                        </div>

                                                        @if (isset($row->tds_deduction))
                                                        <div class="mb-3 col-sm-3 col-md-3">
                                                            <span class="d-inline-flex align-items-center">
                                                                TDS Deduction (INR)
                                                            </span>
                                                            <h6 class="d-flex align-items-center fw-medium mt-1">
                                                               {{ $row->tds_deduction ?? "" }}
                                                            </h6>
                                                        </div>
                                                        @endif
                                                       
                                                      @if (isset($row->immediate_supervisor))
                                                        <div class="mb-3 col-sm-3 col-md-3">
                                                            <span class="d-inline-flex align-items-center">
                                                                Immediate Supervisor
                                                            </span>
                                                            <h6 class="d-flex align-items-center fw-medium mt-1">
                                                               {{ $row->immed_supervisor->first_name ?? "" }} {{ $row->immed_supervisor->middle_name ?? "" }} {{ $row->immed_supervisor->last_name ?? "" }}
                                                            </h6>
                                                        </div>
                                                        @endif


                                                        @if (isset($row->immediate_supervisor))
                                                        <div class="mb-3 col-sm-3 col-md-3">
                                                            <span class="d-inline-flex align-items-center">
                                                                Additional Supervisor
                                                            </span>
                                                            <h6 class="d-flex align-items-center fw-medium mt-1">
                                                               {{ $row->adi_supervisor->first_name ?? "" }} {{ $row->adi_supervisor->middle_name ?? "" }} {{ $row->adi_supervisor->last_name ?? "" }}
                                                            </h6>
                                                        </div>
                                                        @endif
                                                        
                                                        
                                                        @if (isset($row->uan_no))
                                                        <div class="mb-3 col-sm-3 col-md-3">
                                                            <span class="d-inline-flex align-items-center">
                                                                UAN No.
                                                            </span>
                                                            <h6 class="d-flex align-items-center fw-medium mt-1">
                                                               {{ $row->uan_no ?? "" }}
                                                            </h6>
                                                        </div>
                                                        @endif

                                                        @if (isset($row->uan_no))
                                                        <div class="mb-3 col-sm-3 col-md-3">
                                                            <span class="d-inline-flex align-items-center">
                                                                PF Account No.
                                                            </span>
                                                            <h6 class="d-flex align-items-center fw-medium mt-1">
                                                               {{ $row->pf_account_no ?? "" }}
                                                            </h6>
                                                        </div>
                                                        @endif
                                                      
                                                      
                                                        @if (isset($row->basic_pay))
                                                        <div class="mb-3 col-sm-3 col-md-3">
                                                            <span class="d-inline-flex align-items-center">
                                                                Basic Pay
                                                            </span>
                                                            <h6 class="d-flex align-items-center fw-medium mt-1">
                                                               {{ $row->basic_pay ?? "" }}
                                                            </h6>
                                                        </div>
                                                        @endif


                                                        @if (isset($row->special_allowance))
                                                        <div class="mb-3 col-sm-3 col-md-3">
                                                            <span class="d-inline-flex align-items-center">
                                                                Special Allowance
                                                            </span>
                                                            <h6 class="d-flex align-items-center fw-medium mt-1">
                                                               {{ $row->special_allowance ?? "" }}
                                                            </h6>
                                                        </div>
                                                        @endif
                                                        @if (isset($row->hra))
                                                        <div class="mb-3 col-sm-3 col-md-3">
                                                            <span class="d-inline-flex align-items-center">
                                                                HRA
                                                            </span>
                                                            <h6 class="d-flex align-items-center fw-medium mt-1">
                                                               {{ $row->hra ?? "" }}
                                                            </h6>
                                                        </div>
                                                        @endif
                                                       
                                                        @if (isset($row->conveyance_allowance))
                                                        <div class="mb-3 col-sm-3 col-md-3">
                                                            <span class="d-inline-flex align-items-center">
                                                                Conveyance Allowance
                                                            </span>
                                                            <h6 class="d-flex align-items-center fw-medium mt-1">
                                                               {{ $row->conveyance_allowance ?? "" }}
                                                            </h6>
                                                        </div>
                                                        @endif
                                                        @if (isset($row->medical_allowance))
                                                        <div class="mb-3 col-sm-3 col-md-3">
                                                            <span class="d-inline-flex align-items-center">
                                                                Medical Allowance
                                                            </span>
                                                            <h6 class="d-flex align-items-center fw-medium mt-1">
                                                               {{ $row->medical_allowance ?? "" }}
                                                            </h6>
                                                        </div>
                                                        @endif
                                                       
                                                       
                                                        @if (isset($row->total_pay))
                                                        <div class="mb-3 col-sm-3 col-md-3">
                                                            <span class="d-inline-flex align-items-center">
                                                                Total Pay
                                                            </span>
                                                            <h6 class="d-flex align-items-center fw-medium mt-1">
                                                               {{ $row->total_pay ?? "" }}
                                                            </h6>
                                                        </div>
                                                        @endif
                                                      
                                                      
                                                        @if (isset($row->deductions))
                                                        <div class="mb-3 col-sm-3 col-md-3">
                                                            <span class="d-inline-flex align-items-center">
                                                                Deductions
                                                            </span>
                                                            <h6 class="d-flex align-items-center fw-medium mt-1">
                                                               {{ $row->deductions ?? "" }}
                                                            </h6>
                                                        </div>
                                                        @endif
                                                       
                                                       
                                                        @if (isset($row->employees_provident_fund))
                                                        <div class="mb-3 col-sm-3 col-md-3">
                                                            <span class="d-inline-flex align-items-center">
                                                                Employees Provident Fund
                                                            </span>
                                                            <h6 class="d-flex align-items-center fw-medium mt-1">
                                                               {{ $row->employees_provident_fund ?? "" }}
                                                            </h6>
                                                        </div>
                                                        @endif
                                                      
                                                      
                                                        @if (isset($row->professional_tax))
                                                        <div class="mb-3 col-sm-3 col-md-3">
                                                            <span class="d-inline-flex align-items-center">
                                                                Professional Tax
                                                            </span>
                                                            <h6 class="d-flex align-items-center fw-medium mt-1">
                                                               {{ $row->professional_tax ?? "" }}
                                                            </h6>
                                                        </div>
                                                        @endif
                                                      
                                                      
                                                        @if (isset($row->income_tax))
                                                        <div class="mb-3 col-sm-3 col-md-3">
                                                            <span class="d-inline-flex align-items-center">
                                                                Income Tax
                                                            </span>
                                                            <h6 class="d-flex align-items-center fw-medium mt-1">
                                                               {{ $row->income_tax ?? "" }}
                                                            </h6>
                                                        </div>
                                                        @endif
                                                      
                                                      
                                                        @if (isset($row->employers_contribution))
                                                        <div class="mb-3 col-sm-3 col-md-3">
                                                            <span class="d-inline-flex align-items-center">
                                                                Employer's Contribution
                                                            </span>
                                                            <h6 class="d-flex align-items-center fw-medium mt-1">
                                                               {{ $row->employers_contribution ?? "" }}
                                                            </h6>
                                                        </div>
                                                        @endif
                                                      
                                                      
                                                        @if (isset($row->employers_provident_fund))
                                                        <div class="mb-3 col-sm-3 col-md-3">
                                                            <span class="d-inline-flex align-items-center">
                                                                Employer's Provident Fund
                                                            </span>
                                                            <h6 class="d-flex align-items-center fw-medium mt-1">
                                                               {{ $row->employers_provident_fund ?? "" }}
                                                            </h6>
                                                        </div>
                                                        @endif
                                                      
                                                      
                                                        @if (isset($row->gratuity))
                                                        <div class="mb-3 col-sm-3 col-md-3">
                                                            <span class="d-inline-flex align-items-center">
                                                                Gratuity
                                                            </span>
                                                            <h6 class="d-flex align-items-center fw-medium mt-1">
                                                               {{ $row->gratuity ?? "" }}
                                                            </h6>
                                                        </div>
                                                        @endif
                                                      
                                                      
                                                        @if (isset($row->cost_to_organization))
                                                        <div class="mb-3 col-sm-3 col-md-3">
                                                            <span class="d-inline-flex align-items-center">
                                                                Cost to Organization (Total Amount)
                                                            </span>
                                                            <h6 class="d-flex align-items-center fw-medium mt-1">
                                                               {{ $row->cost_to_organization ?? "" }}
                                                            </h6>
                                                        </div>
                                                        @endif


                                                       
                                                    </div>
                                                </div>
											</div>
										</div>


                                        <div class="accordion-item">
                                            <div class="accordion-header" id="headingfourz">
                                                <div class="accordion-button">
													<div class="d-flex align-items-center justify-content-between flex-fill">
														<h5>Positional Information</h5>														
														<div class="d-flex">
															
															<a href="#" class="d-flex align-items-center collapsed collapse-arrow" data-bs-toggle="collapse" data-bs-target="#primaryBorderfourx" aria-expanded="false" aria-controls="primaryBorderfourx">
																<i class="ti ti-chevron-down fs-18"></i>
															</a>
														</div>
													</div>
												</div>                                       
                                            </div>
											<div id="primaryBorderfourx" class="accordion-collapse collapse border-top" aria-labelledby="headingfourz" data-bs-parent="#accordionExample">
												<div class="accordion-body">
													<div class="row">
                                                       
                                                        <div class="mb-3 col-sm-3 col-md-3">
                                                            <span class="d-inline-flex align-items-center">
                                                                Portfolio
                                                            </span>
                                                            <h6 class="d-flex align-items-center fw-medium mt-1">
                                                                {{ $row->portfolios->name ?? "" }}
                                                            </h6>
                                                        </div>


                                                        <div class="mb-3 col-sm-3 col-md-3">
                                                            <span class="d-inline-flex align-items-center">
                                                                Designation
                                                            </span>
                                                            <h6 class="d-flex align-items-center fw-medium mt-1">
                                                                {{ $row->designations->designation ?? "" }}
                                                            </h6>
                                                        </div>

                                                        <div class="mb-3 col-sm-3 col-md-3">
                                                            <span class="d-inline-flex align-items-center">
                                                                Project Affiliation
                                                            </span>
                                                            <h6 class="d-flex align-items-center fw-medium mt-1">
                                                                {{ $row->project_affiliation ?? "" }}
                                                            </h6>
                                                        </div>


                                                        <div class="mb-3 col-sm-3 col-md-3">
                                                            <span class="d-inline-flex align-items-center">
                                                                Hire Date
                                                            </span>
                                                            <h6 class="d-flex align-items-center fw-medium mt-1">
                                                                <!--{{ \Carbon\Carbon::parse($row->hire_date)->format('d-m-Y') }}-->
                                                                {{ $row->hire_date ? \Carbon\Carbon::parse($row->hire_date)->format('d-m-Y') : 'DD-MM-YYYY' }}
                                                            </h6>
                                                        </div>

                                                        <div class="mb-3 col-sm-3 col-md-3">
                                                            <span class="d-inline-flex align-items-center">
                                                                Joining Date
                                                            </span>
                                                            <h6 class="d-flex align-items-center fw-medium mt-1">
                                                                <!--{{ \Carbon\Carbon::parse($row->joining_date)->format('d-m-Y') }}-->
                                                                {{ $row->joining_date ? \Carbon\Carbon::parse($row->joining_date)->format('d-m-Y') : 'DD-MM-YYYY'}}

                                                            </h6>
                                                        </div>

                                                        <div class="mb-3 col-sm-3 col-md-3">
                                                            <span class="d-inline-flex align-items-center">
                                                                Exit Date
                                                            </span>
                                                            <h6 class="d-flex align-items-center fw-medium mt-1">
                                                                {{ $row->exit_date ? $row->exit_date->format('d-m-Y') : 'DD-MM-YYYY' }}

                                                            </h6>
                                                        </div>

                                                        <div class="mb-3 col-sm-3 col-md-3">
                                                            <span class="d-inline-flex align-items-center">
                                                                Tenure of Work (Days)
                                                            </span>
                                                            <h6><p class="text-dark tenure-display" data-joining-date="{{ $row->joining_date ?? null }}"></p></h6>
                                                        </div>

                                                        <div class="mb-3 col-sm-3 col-md-3">
                                                            <span class="d-inline-flex align-items-center">
                                                                Leaving Reason
                                                            </span>
                                                            <h6 class="d-flex align-items-center fw-medium mt-1">
                                                                {{ $row->leaving_reason ?? "" }} 
                                                            </h6>
                                                        </div>
                                                       

                                                        <div class="mb-3 col-sm-3 col-md-3">
                                                            <span class="d-inline-flex align-items-center">
                                                                Voluntary Leaving
                                                            </span>
                                                            <h6 class="d-flex align-items-center fw-medium mt-1">
                                                                {{ $row->volunt_termination ?? "" }}
                                                            </h6>
                                                        </div>

                                                        <!--<div class="mb-3 col-sm-3 col-md-3">-->
                                                        <!--    <span class="d-inline-flex align-items-center">-->
                                                        <!--        Reporting To -->
                                                        <!--    </span>-->
                                                        <!--    <h6 class="d-flex align-items-center fw-medium mt-1">-->
                                                        <!--        {{ $row->reporting_to ?? "" }}-->
                                                        <!--    </h6>-->
                                                        <!--</div>-->


                                                        <div class="mb-3 col-sm-3 col-md-3">
                                                            <span class="d-inline-flex align-items-center">
                                                                Primary Supervisor 
                                                            </span>
                                                            <h6 class="d-flex align-items-center fw-medium mt-1">
                                                                {{ $row->rp_supervisor->first_name ?? "" }} {{ $row->rp_supervisor->middle_name ?? "" }} {{ $row->rp_supervisor->last_name ?? "" }}
                                                            </h6>
                                                        </div>
                                                        
                                                                                    
                                                       <div class="mb-3 col-sm-3 col-md-3">
                                                                <span class="d-inline-flex align-items-center">
                                                                    Branch
                                                                </span>
                                                                <h6 class="d-flex align-items-center fw-medium mt-1">
                                                                    @php
                                                                        $selectedBranchId = $row->branch ?? null;
                                                                        $branchName = 'N/A';
                                                            
                                                                        if ($selectedBranchId) {
                                                                            $branch = App\Models\EmployeeBranchModel::find($selectedBranchId);
                                                                            if ($branch) {
                                                                                $branchName = $branch->branch;
                                                                            }
                                                                        }
                                                                    @endphp
                                                                    {{ $branchName }}
                                                                </h6>
                                                                <input type="hidden" name="branch" value="{{ $selectedBranchId }}">
                                                            </div>
                                                            
                                                            <div class="mb-3 col-sm-3 col-md-3">
                                                                <span class="d-inline-flex align-items-center">
                                                                    Secondary Supervisor
                                                                </span>
                                                                <h6 class="d-flex align-items-center fw-medium mt-1">
                                                                    @php
                                                                        $selectedSupervisorId = $row->secondary_supervisor ?? null;
                                                                        $supervisorName = 'N/A';
                                                            
                                                                        if ($selectedSupervisorId) {
                                                                            $supervisor = App\Models\Employees::find($selectedSupervisorId);
                                                                            if ($supervisor) {
                                                                                $supervisorName = trim($supervisor->first_name . ' ' . $supervisor->middle_name . ' ' . $supervisor->last_name);
                                                                            }
                                                                        }
                                                                    @endphp
                                                                    {{ $supervisorName }}
                                                                </h6>
                                                                <input type="hidden" name="secondary_supervisor" value="{{ $selectedSupervisorId }}">
                                                            </div> 
                                                            
                                                            
                                                            
                                                             <div class="mb-3 col-sm-3 col-md-3">
                                                                <span class="d-inline-flex align-items-center">
                                                                    HR
                                                                </span>
                                                                <h6 class="d-flex align-items-center fw-medium mt-1">
                                                                    @php
                                                                        $selectedHrId = $row->hr ?? null;
                                                                        $hrName = 'N/A';
                                                            
                                                                        if ($selectedHrId) {
                                                                            $hr = App\Models\Employees::find($selectedHrId);
                                                                            if ($hr) {
                                                                                $hrName = trim($hr->first_name . ' ' . $hr->middle_name . ' ' . $hr->last_name);
                                                                            }
                                                                        }
                                                                    @endphp
                                                                    {{ $hrName }}
                                                                </h6>
                                                                <input type="hidden" name="hr" value="{{ $selectedHrId }}">
                                                            </div> 
                                                    </div>
                                                </div>
											</div>
										</div>


                                        <div class="accordion-item">
                                            <div class="accordion-header" id="headingfivez">
                                                <div class="accordion-button">
													<div class="d-flex align-items-center justify-content-between flex-fill">
														<h5>Personal Information</h5>														
														<div class="d-flex">
															
															<a href="#" class="d-flex align-items-center collapsed collapse-arrow" data-bs-toggle="collapse" data-bs-target="#primaryBorderfivex" aria-expanded="false" aria-controls="primaryBorderfivex">
																<i class="ti ti-chevron-down fs-18"></i>
															</a>
														</div>
													</div>
												</div>                                       
                                            </div>
											<div id="primaryBorderfivex" class="accordion-collapse collapse border-top" aria-labelledby="headingfivez" data-bs-parent="#accordionExample">
												<div class="accordion-body">
													<div class="row">
                                                       
                                                        <div class="mb-3 col-sm-3 col-md-3">
                                                            <span class="d-inline-flex align-items-center">
                                                                Do you have a personal mediclaim policy?
                                                            </span>
                                                            <h6 class="d-flex align-items-center fw-medium mt-1">
                                                                {{ $row->mediclaim_policy ?? "" }}
                                                            </h6>
                                                        </div>


                                                        <div class="mb-3 col-sm-3 col-md-3">
                                                            <span class="d-inline-flex align-items-center">
                                                                Next of Kin                                                            </span>
                                                            <h6 class="d-flex align-items-center fw-medium mt-1">
                                                                {{ $row->next_of_kin ?? "" }}
                                                            </h6>
                                                        </div>
                                                       
                                                        <div class="mb-3 col-sm-3 col-md-3">
                                                            <span class="d-inline-flex align-items-center">
                                                                No. of Adult Dependants                                                            </span>
                                                            <h6 class="d-flex align-items-center fw-medium mt-1">
                                                                {{ $row->no_of_adult_dependants ?? "" }}
                                                            </h6>
                                                        </div>
                                                        <div class="mb-3 col-sm-3 col-md-3">
                                                            <span class="d-inline-flex align-items-center">
                                                                No. of Minor Dependants                                                     </span>
                                                            <h6 class="d-flex align-items-center fw-medium mt-1">
                                                                {{ $row->minor_dependants ?? "" }}
                                                            </h6>
                                                        </div>
                                                        <div class="mb-3 col-sm-3 col-md-3">
                                                            <span class="d-inline-flex align-items-center">
                                                                Highest Education Qualification                                                     </span>
                                                            <h6 class="d-flex align-items-center fw-medium mt-1">
                                                                {{ $row->qualification ?? "" }}
                                                            </h6>
                                                        </div>

                                                        <div class="mb-3 col-sm-3 col-md-3">
                                                            <span class="d-inline-flex align-items-center">
                                                                Major Subject                                               </span>
                                                            <h6 class="d-flex align-items-center fw-medium mt-1">
                                                                {{ $row->majorsubject ?? "" }}
                                                            </h6>
                                                        </div>


                                                    </div>
                                                </div>
											</div>
										</div>



<div class="accordion-item">
      <div class="accordion-header" id="headingsixz">
          <div class="accordion-button">
    			<div class="d-flex align-items-center justify-content-between flex-fill">
    				<h5>Biographical Information</h5>														
    				<div class="d-flex">
                    
    					<a href="#" class="d-flex align-items-center collapsed collapse-arrow" data-bs-toggle="collapse" data-bs-target="#primaryBordersixx" aria-expanded="false" aria-controls="primaryBordersixx">
    						<i class="ti ti-chevron-down fs-18"></i>
    					</a>
    				</div>
    			</div>
    		</div>                                       
      </div>
      <div id="primaryBordersixx" class="accordion-collapse collapse border-top" aria-labelledby="headingsixz"
    data-bs-parent="#accordionExample">
    <div class="accordion-body">
        <div class="row">

            <div class="mb-3 col-sm-3 col-md-3">
                <span class="d-inline-flex align-items-center">
                    Date of Birth
                </span>
                <h6 class="d-flex align-items-center fw-medium mt-1">
                    <!--{{ \Carbon\Carbon::parse($row->dob)->format('d-m-Y') }}-->
                    {{ $row->dob ? \Carbon\Carbon::parse($row->dob)->format('d-m-Y') : 'DD-MM-YYYY' }}
                </h6>
            </div>

            <div class="mb-3 col-sm-3 col-md-3">
                <span class="d-inline-flex align-items-center">
                    Gender </span>
                <h6 class="d-flex align-items-center fw-medium mt-1">
                    {{ $row->gender ?? "" }}
                </h6>
            </div>

            <div class="mb-3 col-sm-3 col-md-3">
                <span class="d-inline-flex align-items-center">Marital Status</span>
                <h6 class="d-flex align-items-center fw-medium mt-1">
                    {{ $row->marital_status ?? "" }}
                </h6>
            </div>
            <div class="mb-3 col-sm-3 col-md-3">
                <span class="d-inline-flex align-items-center">
                    Social Category</span>
                <h6 class="d-flex align-items-center fw-medium mt-1">
                    {{ $row->social_category ?? "" }}
                </h6>
            </div>
            <div class="mb-3 col-sm-3 col-md-3">
                <span class="d-inline-flex align-items-center">
                    Name (as per PAN Card)</span>
                <h6 class="d-flex align-items-center fw-medium mt-1">
                    {{ $row->name_pan ?? "" }}
                </h6>
            </div>

            <div class="mb-3 col-sm-3 col-md-3">
                <span class="d-inline-flex align-items-center">
                    PAN Card No.</span>
                <h6 class="d-flex align-items-center fw-medium mt-1">
                    {{ $row->pan_no ?? "" }}
                </h6>
            </div>

            <div class="mb-3 col-sm-3 col-md-3">
                <span class="d-inline-flex align-items-center">
                    Name (as per Aadhar Card)</span>
                <h6 class="d-flex align-items-center fw-medium mt-1">
                    {{ $row->name_aadhar ?? "" }}
                </h6>
            </div>
           
            <div class="mb-3 col-sm-3 col-md-3">
                <span class="d-inline-flex align-items-center">
                    Aadhar Card No.</span>
                <h6 class="d-flex align-items-center fw-medium mt-1">
                    {{ $row->aadhar_no ?? "" }}
                </h6>
            </div>
           
            <div class="mb-3 col-sm-3 col-md-3">
                <span class="d-inline-flex align-items-center">
                    Permanent Address</span>
                <h6 class="d-flex align-items-center fw-medium mt-1">
                    {{ $row->permanent_address ?? "" }}
                </h6>
            </div>
           
            <div class="mb-3 col-sm-3 col-md-3">
                <span class="d-inline-flex align-items-center">Current Address</span>
                <h6 class="d-flex align-items-center fw-medium mt-1">
                    {{ $row->present_address ?? "" }}
                </h6>
            </div>
          
            <div class="mb-3 col-sm-6 col-md-6">
                <span class="d-inline-flex align-items-center">Address proof (Aadhar Card / Electricity Bill / Driving License)</span>
                <h6 class="d-flex align-items-center fw-medium mt-1">
                    @if (!empty($row->address_proof))
                    <p class="mt-2 badge badge-primary pt-2"><a href="{{ asset($row->address_proof) }}" class="text-white" target="_blank">View Uploaded Proof</a></p>
                @endif
                </h6>
            </div>

            <div class="mb-3 col-sm-3 col-md-3">
                <span class="d-inline-flex align-items-center">Blood Group</span>
                <h6 class="d-flex align-items-center fw-medium mt-1">
                    {{ $row->blood_group ?? "" }}
                </h6>
            </div>
           
            <div class="mb-3 col-sm-3 col-md-3">
                <span class="d-inline-flex align-items-center">Religion</span>
                <h6 class="d-flex align-items-center fw-medium mt-1">
                    {{ $row->religion ?? "" }}
                </h6>
            </div>
            
            <div class="mb-3 col-sm-3 col-md-3">
                <span class="d-inline-flex align-items-center">Work Permit</span>
                <h6 class="d-flex align-items-center fw-medium mt-1">
                    {{ $row->work_permit ?? "" }}
                </h6>
            </div>



        </div>
    </div>
</div>
</div>





<div class="accordion-item">
    <div class="accordion-header" id="headingsevenz">
        <div class="accordion-button">
              <div class="d-flex align-items-center justify-content-between flex-fill">
                  <h5>Emergency Contact</h5>														
                  <div class="d-flex">
                  
                      <a href="#" class="d-flex align-items-center collapsed collapse-arrow" data-bs-toggle="collapse" data-bs-target="#primaryBordersevenx" aria-expanded="false" aria-controls="primaryBordersevenx">
                          <i class="ti ti-chevron-down fs-18"></i>
                      </a>
                  </div>
              </div>
          </div>                                       
    </div>
    <div id="primaryBordersevenx" class="accordion-collapse collapse border-top" aria-labelledby="headingsevenz"
  data-bs-parent="#accordionExample">
  <div class="accordion-body">
      <div class="row">
          <div class="mb-3 col-sm-6 col-md-4">
              <span class="d-inline-flex align-items-center">
                Emergency Contact Person
              </span>
              <h6 class="d-flex align-items-center fw-medium mt-1">
                  {{ $row->emergency_contact_person ?? "" }}
              </h6>
          </div>

          <div class="mb-3 col-sm-6 col-md-4">
            <span class="d-inline-flex align-items-center">
                Emergency Contact Relationship
            </span>
            <h6 class="d-flex align-items-center fw-medium mt-1">
                {{ $row->emergency_contact_relationship ?? "" }}
            </h6>
        </div>


        <div class="mb-3 col-sm-6 col-md-4">
            <span class="d-inline-flex align-items-center">
                Emergency Contact
            </span>
            <h6 class="d-flex align-items-center fw-medium mt-1">
                {{ $row->emergency_contact_number ?? "" }}
            </h6>
        </div>


      </div>
  </div>
</div>
</div>




<div class="accordion-item">
    <div class="accordion-header" id="headingeightz">
        <div class="accordion-button">
              <div class="d-flex align-items-center justify-content-between flex-fill">
                  <h5>Accident Policy</h5>														
                  <div class="d-flex">
                  
                      <a href="#" class="d-flex align-items-center collapsed collapse-arrow" data-bs-toggle="collapse" data-bs-target="#primaryBordereight" aria-expanded="false" aria-controls="primaryBordereight">
                          <i class="ti ti-chevron-down fs-18"></i>
                      </a>
                  </div>
              </div>
          </div>                                       
    </div>
    <div id="primaryBordereight" class="accordion-collapse collapse border-top" aria-labelledby="headingeightz"
  data-bs-parent="#accordionExample">
  <div class="accordion-body">
      <div class="row">
        <div class="col-12 mb-3">
            <h4 class="alert alert-success">Accident Policy</h4>
        </div>

        @php
        $policy = json_decode($row->policy, true); // Decode policy as an associative array
    @endphp

    
          <div class="mb-3 col-sm-6 col-md-4">
              <span class="d-inline-flex align-items-center">
                Policy No.
              </span>
              <h6 class="d-flex align-items-center fw-medium mt-1">
                  {{ $policy['policy_no'] ?? '' }}
              </h6>
          </div>

          <div class="mb-3 col-sm-6 col-md-4">
            <span class="d-inline-flex align-items-center">
                Policy Name
            </span>
            <h6 class="d-flex align-items-center fw-medium mt-1">
               {{ $policy['policy_name'] ?? '' }}
            </h6>
        </div>


        <div class="mb-3 col-sm-6 col-md-4">
            <span class="d-inline-flex align-items-center">
                Cover Note No.
            </span>
            <h6 class="d-flex align-items-center fw-medium mt-1">
                {{$policy['cover_note_no'] ?? '' }}
            </h6>
        </div>
        
        
        <div class="mb-3 col-sm-6 col-md-4">
            <span class="d-inline-flex align-items-center">
                Cover Note Date
            </span>
            <h6 class="d-flex align-items-center fw-medium mt-1">
                @if(isset($policy['cover_note_date']))
                {{ \Carbon\Carbon::parse($policy['cover_note_date'])->format('d-m-Y') }}
                @endif  
            </h6>
        </div>


        <div class="mb-3 col-sm-6 col-md-4">
            <span class="d-inline-flex align-items-center">
                Insured's Code
            </span>
            <h6 class="d-flex align-items-center fw-medium mt-1">
                {{$policy['insured_code'] ?? '' }}
            </h6>
        </div>


        <div class="mb-3 col-sm-6 col-md-4">
            <span class="d-inline-flex align-items-center">
                Insured's Name
            </span>
            <h6 class="d-flex align-items-center fw-medium mt-1">
                {{ $policy['insured_name'] ?? '' }}
            </h6>
        </div>
        
        <div class="mb-3 col-sm-6 col-md-4">
            <span class="d-inline-flex align-items-center">
                Insured's Address
            </span>
            <h6 class="d-flex align-items-center fw-medium mt-1">
                {{ $policy['insured_address'] ?? '' }}
            </h6>
        </div>
        
        <div class="mb-3 col-sm-6 col-md-4">
            <span class="d-inline-flex align-items-center">
                Issue Office Name
            </span>
            <h6 class="d-flex align-items-center fw-medium mt-1">
                {{ $policy['issue_office_name'] ?? '' }}
            </h6>
        </div>
        
        
        <div class="mb-3 col-sm-6 col-md-4">
            <span class="d-inline-flex align-items-center">
                Issue Office Address
            </span>
            <h6 class="d-flex align-items-center fw-medium mt-1">
                {{ $policy['issue_office_address'] ?? '' }}
            </h6>
        </div>
        
        
        <div class="mb-3 col-sm-6 col-md-4">
            <span class="d-inline-flex align-items-center">
                Issue Office Code
            </span>
            <h6 class="d-flex align-items-center fw-medium mt-1">
                {{ $policy['issue_office_code'] ?? '' }}
            </h6>
        </div>


        <div class="col-12 mb-3">
            <h4 class="alert alert-success">Accident Policy</h4>
        </div>

        @php
        $agent = json_decode($row->agent, true); // Decode JSON as an associative array
    @endphp
    
    <div class="mb-3 col-sm-6 col-md-4">
              <span class="d-inline-flex align-items-center">
                Dev Office Code
              </span>
              <h6 class="d-flex align-items-center fw-medium mt-1">
                  {{ $agent['dev_office_code'] ?? '' }}
              </h6>
          </div>


          <div class="mb-3 col-sm-6 col-md-4">
            <span class="d-inline-flex align-items-center">
                Agent/Broker's Name
            </span>
            <h6 class="d-flex align-items-center fw-medium mt-1">
                {{ $agent['agent_broker_name'] ?? '' }}
            </h6>
        </div>

          <div class="mb-3 col-sm-6 col-md-4">
            <span class="d-inline-flex align-items-center">
                Agent/Broker's Mobile Number
            </span>
            <h6 class="d-flex align-items-center fw-medium mt-1">
                {{ $agent['agent_broker_mobile'] ?? '' }}
            </h6>
        </div>
          
        <div class="mb-3 col-sm-6 col-md-4">
            <span class="d-inline-flex align-items-center">
               Agent/Broker's Address
            </span>
            <h6 class="d-flex align-items-center fw-medium mt-1">
                {{ $agent['agent_broker_address'] ?? '' }}
            </h6>
        </div>
       
       
        <div class="mb-3 col-sm-6 col-md-4">
            <span class="d-inline-flex align-items-center">
                Agent/Broker's Email ID
            </span>
            <h6 class="d-flex align-items-center fw-medium mt-1">
                {{ $agent['agent_broker_email'] ?? '' }}
            </h6>
        </div>


        <div class="mb-3 col-sm-6 col-md-4">
            <span class="d-inline-flex align-items-center">
               Policy Start Date
            </span>
            <h6 class="d-flex align-items-center fw-medium mt-1">
                <!--{{ \Carbon\Carbon::parse($agent['policy_start_date'] ?? '')->format('d-m-Y') }}-->
                {{ $agent['policy_start_date'] ? \Carbon\Carbon::parse($agent['policy_start_date'])->format('d-m-Y') : 'DD-MM-YYYY' }}
            </h6>
        </div>
        
        <div class="mb-3 col-sm-6 col-md-4">
            <span class="d-inline-flex align-items-center">
                Policy End Date
            </span>
            <h6 class="d-flex align-items-center fw-medium mt-1">
                <!--{{ \Carbon\Carbon::parse($agent['policy_end_date'] ?? '')->format('d-m-Y') }}-->
                {{ $agent['policy_end_date'] ? \Carbon\Carbon::parse($agent['policy_end_date'])->format('d-m-Y') : 'DD-MM-YYYY' }}
            </h6>
        </div>
        
        <div class="mb-3 col-sm-6 col-md-4">
            <span class="d-inline-flex align-items-center">
                Sum Insured
            </span>
            <h6 class="d-flex align-items-center fw-medium mt-1">
                {{ $agent['sum_insured'] ?? 'N/A' }}
            </h6>
        </div>
        
        <div class="mb-3 col-sm-6 col-md-4">
            <span class="d-inline-flex align-items-center">
                Additional Covers
            </span>
            <h6 class="d-flex align-items-center fw-medium mt-1">
                {{ $agent['additional_covers'] ?? 'N/A' }}
            </h6>
        </div>
        
        <div class="mb-3 col-sm-6 col-md-4">
            <span class="d-inline-flex align-items-center">
                Gross Premium
            </span>
            <h6 class="d-flex align-items-center fw-medium mt-1">
                {{ $agent['gross_premium'] ?? 'N/A' }}
            </h6>
        </div>
        
        <div class="mb-3 col-sm-6 col-md-4">
            <span class="d-inline-flex align-items-center">
                Co-Insurance Details
            </span>
            <h6 class="d-flex align-items-center fw-medium mt-1">
                {{ $agent['co_insurance_details'] ?? 'N/A' }}
            </h6>
        </div>


        <div class="col-12 mb-3">
            <h4 class="alert alert-success">Details of Insured Persons
            </h4>
        </div>

        @php
        $ipdata = json_decode($row->ipdata, true); // Decode JSON as an associative array
    @endphp
    

    <div class="mb-3 col-sm-6 col-md-4">
        <span class="d-inline-flex align-items-center">
            Name
        </span>
        <h6 class="d-flex align-items-center fw-medium mt-1">
            {{ $ipdata['name'] ?? 'N/A' }}
        </h6>
    </div>
    
    <div class="mb-3 col-sm-6 col-md-4">
        <span class="d-inline-flex align-items-center">
            Relationship with Insured
        </span>
        <h6 class="d-flex align-items-center fw-medium mt-1">
            {{ $ipdata['relationship_with_insured'] ?? 'N/A' }}
        </h6>
    </div>
    
    <div class="mb-3 col-sm-6 col-md-4">
        <span class="d-inline-flex align-items-center">
            Age
        </span>
        <h6 class="d-flex align-items-center fw-medium mt-1">
            {{ $ipdata['age'] ?? 'N/A' }}
        </h6>
    </div>
    
    <div class="mb-3 col-sm-6 col-md-4">
        <span class="d-inline-flex align-items-center">
            Sex
        </span>
        <h6 class="d-flex align-items-center fw-medium mt-1">
            {{ $ipdata['sex'] ?? 'N/A' }}
        </h6>
    </div>
    
    <div class="mb-3 col-sm-6 col-md-4">
        <span class="d-inline-flex align-items-center">
            Section
        </span>
        <h6 class="d-flex align-items-center fw-medium mt-1">
            {{ $ipdata['section'] ?? 'N/A' }}
        </h6>
    </div>
    
    <div class="mb-3 col-sm-6 col-md-4">
        <span class="d-inline-flex align-items-center">
            Sum Insured
        </span>
        <h6 class="d-flex align-items-center fw-medium mt-1">
            {{ $ipdata['sum_insured'] ?? 'N/A' }}
        </h6>
    </div>
    
    <div class="mb-3 col-sm-6 col-md-4">
        <span class="d-inline-flex align-items-center">
            Additional Covers
        </span>
        <h6 class="d-flex align-items-center fw-medium mt-1">
            {{ $ipdata['additional_covers'] ?? 'N/A' }}
        </h6>
    </div>

    

    <div class="col-12 mb-3">
        <h4 class="alert alert-success">Additional Details of Insured Persons</h4>
    </div>

    
    @php
    $apdata = json_decode($row->apdata, true); // Decode JSON as an associative array
@endphp


<div class="mb-3 col-sm-6 col-md-4">
    <span class="d-inline-flex align-items-center">Name</span>
    <h6 class="d-flex align-items-center fw-medium mt-1">
        {{ $apdata['name'] ?? 'N/A' }}
    </h6>
</div>

<div class="mb-3 col-sm-6 col-md-4">
    <span class="d-inline-flex align-items-center">Occupation</span>
    <h6 class="d-flex align-items-center fw-medium mt-1">
        {{ $apdata['occupation'] ?? 'N/A' }}
    </h6>
</div>

<div class="mb-3 col-sm-6 col-md-4">
    <span class="d-inline-flex align-items-center">Pre-existing Disabilities</span>
    <h6 class="d-flex align-items-center fw-medium mt-1">
        {{ $apdata['pre_existing_disabilities'] ?? 'N/A' }}
    </h6>
</div>

<div class="mb-3 col-sm-6 col-md-4">
    <span class="d-inline-flex align-items-center">Risk Group</span>
    <h6 class="d-flex align-items-center fw-medium mt-1">
        {{ $apdata['risk_group'] ?? 'N/A' }}
    </h6>
</div>

<div class="mb-3 col-sm-6 col-md-4">
    <span class="d-inline-flex align-items-center">Assignee Name</span>
    <h6 class="d-flex align-items-center fw-medium mt-1">
        {{ $apdata['assignee_name'] ?? 'N/A' }}
    </h6>
</div>

<div class="mb-3 col-sm-6 col-md-4">
    <span class="d-inline-flex align-items-center">Share (%)</span>
    <h6 class="d-flex align-items-center fw-medium mt-1">
        {{ $apdata['ad_share_percent'] ?? 'N/A' }}
    </h6>
</div>

<div class="mb-3 col-sm-6 col-md-4">
    <span class="d-inline-flex align-items-center">Assignee Relationship</span>
    <h6 class="d-flex align-items-center fw-medium mt-1">
        {{ $apdata['assignee_relationship'] ?? 'N/A' }}
    </h6>
</div>


      </div>
  </div>
</div>
</div>

{{-- Created a report here --}}
        <div class="accordion" id="accordionReportee">
        <div class="accordion-item">
        <div class="accordion-header" id="headingReportee">
            <div class="accordion-button">
                <div class="d-flex align-items-center justify-content-between flex-fill">
                    <h5>Reportee</h5>
                    <div class="d-flex">
                        <a href="javascript:void(0)"
                           class="d-flex align-items-center collapsed collapse-arrow"
                           data-bs-toggle="collapse"
                           data-bs-target="#collapseReportee">
                            <i class="ti ti-chevron-down fs-18"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        
        <div id="collapseReportee" class="accordion-collapse collapse border-top">

         <div class="col-12 mb-3">
        <h4 class="alert alert-success">
            Employees Under {{ $row->first_name }} {{ $row->middle_name }} {{ $row->last_name }}
        </h4>
    </div>

    @if($row->primaryReportees->isEmpty())
        <div class="text-muted fst">
           &nbsp;&nbsp;  No primary reportees under this employee.
        </div>
    @else
        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover w-100 mb-0">
                        <thead class="table">
                            <tr>
                                <th>Employee ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($row->primaryReportees as $emp)
                                <tr>
                                    <td>{{ $emp->employee_id }}</td>

                                    <td>
                                        {{ $emp->first_name }} {{ $emp->middle_name }} {{ $emp->last_name }}
                                    </td>

                                    <td>
                                        {{-- -<i class="ti ti-mail-check me-1"></i>--}}
                                       <span>{{ $emp->email }}</span>
                                        
                                    </td>

                                    <td>
                                        {{-- -  <i class="ti ti-phone me-1"></i>--}}
                                         {{ $emp->phone ?? '-' }}
                                    </td>

                                    <td class="text-end">

                                        <a href="{{ route('employees.view', $emp->id) }}" 
                                        class="btn btn-sm btn-primary">
                                        <i class="ti ti-eye"></i> 
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif

</div>


{{-- 
										<div class="card">
											<div class="card-body">
												<div class="contact-grids-tab p-0 mb-3">
													<ul class="nav nav-underline" id="myTab" role="tablist">
														<li class="nav-item" role="presentation">
															<button class="nav-link active" id="info-tab2" data-bs-toggle="tab" data-bs-target="#basic-info2" type="button" role="tab" aria-selected="true">Projects</button>
														</li>
														<li class="nav-item" role="presentation">
															<button class="nav-link" id="address-tab2" data-bs-toggle="tab" data-bs-target="#address2" type="button" role="tab" aria-selected="false">Assets</button>
														</li>
													</ul>
												</div>
												<div class="tab-content" id="myTabContent3">
													<div class="tab-pane fade show active" id="basic-info2" role="tabpanel" aria-labelledby="info-tab2" tabindex="0">
														<div class="row">
															<div class="col-md-6 d-flex">
																<div class="card flex-fill mb-4 mb-md-0">
																	<div class="card-body">
																		<div class="d-flex align-items-center pb-3 mb-3 border-bottom">
																			<a href="https://smarthr.dreamstechnologies.com/html/template/project-details.html" class="flex-shrink-0 me-2">
																				<img src="https://smarthr.dreamstechnologies.com/html/template/assets/img/social/project-03.svg" alt="Img">
																			</a>
																			<div>
																				<h6 class="mb-1"><a href="https://smarthr.dreamstechnologies.com/html/template/project-details.html">World Health</a></h6>
																				<div class="d-flex align-items-center">
																					<p class="mb-0 fs-13">8 tasks</p>
																					<p class="fs-13"><span class="mx-1"><i class="ti ti-point-filled text-primary"></i></span>15 Completed</p>
																				</div>
																			</div>
																		</div>
																		<div class="row">
																			<div class="col-md-6">
																				<div>
																					<span class="mb-1 d-block">Deadline</span>
																					<p class="text-dark">31 July 2025</p>
																				</div>
																			</div>
																			<div class="col-md-6">
																				<div>
																					<span class="mb-1 d-block">Project Lead</span>
																					<a href="#" class="fw-normal d-flex align-items-center">
																						<img class="avatar avatar-sm rounded-circle me-2" src="https://smarthr.dreamstechnologies.com/html/template/assets/img/profiles/avatar-01.jpg" alt="Img">
																						Leona
																					</a>
																				</div>
																			</div>
																		</div>
																	</div>
																</div>
															</div>
															<div class="col-md-6 d-flex">
																<div class="card flex-fill mb-0">
																	<div class="card-body">
																		<div class="d-flex align-items-center pb-3 mb-3 border-bottom">
																			<a href="https://smarthr.dreamstechnologies.com/html/template/project-details.html" class="flex-shrink-0 me-2">
																				<img src="https://smarthr.dreamstechnologies.com/html/template/assets/img/social/project-01.svg" alt="Img">
																			</a>
																			<div>
																				<h6 class="mb-1 text-truncate"><a href="https://smarthr.dreamstechnologies.com/html/template/project-details.html">Hospital Administration</a></h6>
																				<div class="d-flex align-items-center">
																					<p class="mb-0 fs-13">8 tasks</p>
																					<p class="fs-13"><span class="mx-1"><i class="ti ti-point-filled text-primary"></i></span>15 Completed</p>
																				</div>
																			</div>
																		</div>
																		<div class="row">
																			<div class="col-md-6">
																				<div>
																					<span class="mb-1 d-block">Deadline</span>
																					<p class="text-dark">31 July 2025</p>
																				</div>
																			</div>
																			<div class="col-md-6">
																				<div>
																					<span class="mb-1 d-block">Project Lead</span>
																					<a href="#" class="fw-normal d-flex align-items-center">
																						<img class="avatar avatar-sm rounded-circle me-2" src="https://smarthr.dreamstechnologies.com/html/template/assets/img/profiles/avatar-01.jpg" alt="Img">
																						Leona
																					</a>
																				</div>
																			</div>
																		</div>
																	</div>
																</div>
															</div>
														</div>
													</div>
													<div class="tab-pane fade" id="address2" role="tabpanel" aria-labelledby="address-tab2" tabindex="0">
														<div class="row">
															<div class="col-md-12 d-flex">
																<div class="card flex-fill">
																	<div class="card-body">
																		<div class="row align-items-center">
																			<div class="col-md-8">
																				<div class="d-flex align-items-center">
																					<a href="https://smarthr.dreamstechnologies.com/html/template/project-details.html" class="flex-shrink-0 me-2">
																						<img src="https://smarthr.dreamstechnologies.com/html/template/assets/img/products/product-05.jpg" class="img-fluid rounded-circle" alt="img">
																					</a>
																					<div>
																						<h6 class="mb-1"><a href="https://smarthr.dreamstechnologies.com/html/template/project-details.html">Dell Laptop - #343556656</a></h6>
																						<div class="d-flex align-items-center">
																								<p><span class="text-primary">AST - 001<i class="ti ti-point-filled text-primary mx-1"></i></span>Assigned on 22 Nov, 2022 10:32AM </p>
																						</div>
																					</div>
																				</div>																			
																			</div>
																			<div class="col-md-3">
																				<div>
																					<span class="mb-1 d-block">Assigned by</span>
																					<a href="#" class="fw-normal d-flex align-items-center">
																						<img class="avatar avatar-sm rounded-circle me-2" src="https://smarthr.dreamstechnologies.com/html/template/assets/img/profiles/avatar-01.jpg" alt="Img">
																						Andrew Symon
																					</a>
																				</div>
																			</div>
																			<div class="col-md-1">
																				<div class="dropdown ms-2">
																					<a href="javascript:void(0);" class="d-inline-flex align-items-center" data-bs-toggle="dropdown" aria-expanded="false">
																						<i class="ti ti-dots-vertical"></i>
																					</a>
																					<ul class="dropdown-menu dropdown-menu-end p-3">
																						<li>
																							<a href="javascript:void(0);" class="dropdown-item rounded-1" data-bs-toggle="modal" data-bs-target="#asset_info">View Info</a>
																						</li>
																						<li>
																							<a href="javascript:void(0);" class="dropdown-item rounded-1" data-bs-toggle="modal" data-bs-target="#refuse_msg">Raise Issue </a>
																						</li>
																					</ul>
																				</div>
																			</div>
																		</div>																		
																	</div>
																</div>
															</div>
															<div class="col-md-12 d-flex">
																<div class="card flex-fill mb-0">
																	<div class="card-body">
																		<div class="row align-items-center">
																			<div class="col-md-8">
																				<div class="d-flex align-items-center">
																					<a href="https://smarthr.dreamstechnologies.com/html/template/project-details.html" class="flex-shrink-0 me-2">
																						<img src="https://smarthr.dreamstechnologies.com/html/template/assets/img/products/product-06.jpg" class="img-fluid rounded-circle" alt="img">
																					</a>
																					<div>
																						<h6 class="mb-1"><a href="https://smarthr.dreamstechnologies.com/html/template/project-details.html">Bluetooth Mouse  - #478878</a></h6>
																						<div class="d-flex align-items-center">
																								<p><span class="text-primary">AST - 001<i class="ti ti-point-filled text-primary mx-1"></i></span>Assigned on 22 Nov, 2022 10:32AM </p>
																						</div>
																					</div>
																				</div>																			
																			</div>
																			<div class="col-md-3">
																				<div>
																					<span class="mb-1 d-block">Assigned by</span>
																					<a href="#" class="fw-normal d-flex align-items-center">
																						<img class="avatar avatar-sm rounded-circle me-2" src="https://smarthr.dreamstechnologies.com/html/template/assets/img/profiles/avatar-01.jpg" alt="Img">
																						Andrew Symon
																					</a>
																				</div>
																			</div>
																			<div class="col-md-1">
																				<div class="dropdown ms-2">
																					<a href="javascript:void(0);" class="d-inline-flex align-items-center" data-bs-toggle="dropdown" aria-expanded="false">
																						<i class="ti ti-dots-vertical"></i>
																					</a>
																					<ul class="dropdown-menu dropdown-menu-end p-3">
																						<li>
																							<a href="javascript:void(0);" class="dropdown-item rounded-1" data-bs-toggle="modal" data-bs-target="#asset_info">View Info</a>
																						</li>
																						<li>
																							<a href="javascript:void(0);" class="dropdown-item rounded-1" data-bs-toggle="modal" data-bs-target="#refuse_msg">Raise Issue </a>
																						</li>
																					</ul>
																				</div>
																			</div>
																		</div>																		
																	</div>
																</div>
															</div>
														</div>
													</div>
												</div>
											</div>
										</div>						 --}}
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