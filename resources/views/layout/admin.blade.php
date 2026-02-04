<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
	<meta name="description" content="{{env('APP_NAME')}}">
	<meta name="keywords" content="{{env('APP_NAME')}}">
	<meta name="author" content="{{env('APP_NAME')}}">
	<meta name="robots" content="{{env('APP_NAME')}}">
	<meta name="csrf-token" content="{{ csrf_token() }}">

	<title> {{env('APP_NAME')}} </title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons@latest/iconfont/tabler-icons.min.css">

	<!-- Favicon -->
	<link rel="shortcut icon" type="image/x-icon" href="{{url('')}}/assets/img/utthan.png">

	<!-- Apple Touch Icon -->
	<link rel="apple-touch-icon" sizes="180x180" href="{{url('')}}/assets/img/utthan.png">

	<!-- Theme Script js -->
	<script src="{{url('')}}/assets/js/theme-script.js" type="f4679210a13127a569679e62-text/javascript"></script>

	<!-- Bootstrap CSS -->
	<link rel="stylesheet" href="{{url('')}}/assets/css/bootstrap.min.css">

	<!-- Feather CSS -->
	<link rel="stylesheet" href="{{url('')}}/assets/plugins/icons/feather/feather.css">

	<!-- Tabler Icon CSS -->
	<link rel="stylesheet" href="{{url('')}}/assets/plugins/tabler-icons/tabler-icons.css">

	<!-- Select2 CSS -->
	<link rel="stylesheet" href="{{url('')}}/assets/plugins/select2/css/select2.min.css">

	<!-- Fontawesome CSS -->
	<link rel="stylesheet" href="{{url('')}}/assets/plugins/fontawesome/css/fontawesome.min.css">
	<link rel="stylesheet" href="{{url('')}}/assets/plugins/fontawesome/css/all.min.css">

	<!-- Datetimepicker CSS -->
	<link rel="stylesheet" href="{{url('')}}/assets/css/bootstrap-datetimepicker.min.css">

	<!-- Summernote CSS -->
	<link rel="stylesheet" href="{{url('')}}/assets/plugins/summernote/summernote-lite.min.css">

	<!-- Daterangepikcer CSS -->
	<link rel="stylesheet" href="{{url('')}}/assets/plugins/daterangepicker/daterangepicker.css">

	<!-- Color Picker Css -->
	<link rel="stylesheet" href="{{url('')}}/assets/plugins/flatpickr/flatpickr.min.css">
	<link rel="stylesheet" href="{{url('')}}/assets/plugins/@simonwep/pickr/themes/nano.min.css">

	<!-- Main CSS -->
	<link rel="stylesheet" href="{{url('')}}/assets/css/style.css">

	
	@yield('css')

	<style>
		.dbactive{
			background: rgb(232, 233, 234);
		}
	</style>

</head>

<body>

	{{-- <div id="global-loader">
		<div class="page-loader"></div>
	</div> --}}

	<!-- Main Wrapper -->
	<div class="main-wrapper">

		<!-- Header -->
		<div class="header">
			<div class="main-header">

				<div class="header-left">
					<a href="{{url('')}}/dashboard" class="logo">
						<img src="{{url('')}}/assets/img/mmb-logo.png" alt="Logo">
					</a>
					<a href="{{url('')}}/dashboard" class="dark-logo">
						<img src="{{url('')}}/assets/img/mmb-logo.png" alt="Logo">
					</a>
				</div>

				<a id="mobile_btn" class="mobile_btn" href="#sidebar">
					<span class="bar-icon">
						<span></span>
						<span></span>
						<span></span>
					</span>
				</a>


			@if(Auth::guard('web')->check()) 
				@include('layout.header')  {{-- Admin Sidebar --}}
			@elseif(Auth::guard('employee')->check()) 
			@if (Auth::guard('employee')->user()->is_team == "Y")
					@include('layout.teamheader')
			@else
				@include('layout.headeremployee')  {{-- Employee Sidebar --}}
			@endif
			@endif

				

			

			</div>

		</div>
		<!-- /Header -->

		<!-- Sidebar -->
		<div class="sidebar" id="sidebar">
			<!-- Logo -->
			<div class="sidebar-logo bg-light pb-3">
				<a href="{{url('')}}/dashboard" class="logo logo-normal text-center">
					<img src="{{url('')}}/assets/img/mmb-logo.png" alt="Logo" width="120">
				</a>
				<a href="{{url('')}}/dashboard" class="logo-small text-center">
					<img src="{{url('')}}/assets/img/mmb-logo.png" alt="Logo" width="120">
				</a>
				<a href="{{url('')}}/dashboard" class="dark-logo text-center">
					<img src="{{url('')}}/assets/img/mmb-logo.png" alt="Logo" width="120">
				</a>
			</div>
			<!-- /Logo -->
			<div class="modern-profile p-3 pb-0">
				<div class="text-center rounded bg-light p-3 mb-4 user-profile">
					<div class="avatar avatar-lg online mb-3">
						<img src="{{url('')}}/assets/img/profiles/avatar-02.jpg" alt="Img" class="img-fluid rounded-circle">
					</div>
					<h6 class="fs-12 fw-normal mb-1">Adrian Herman</h6>
					<p class="fs-10">System Admin</p>
				</div>
				<div class="sidebar-nav mb-3">
					<ul class="nav nav-tabs nav-tabs-solid nav-tabs-rounded nav-justified bg-transparent"
						role="tablist">
						<li class="nav-item"><a class="nav-link active border-0" href="#">Menu</a></li>
						<li class="nav-item"><a class="nav-link border-0" href="{{url('')}}/chat.html">Chats</a></li>
						<li class="nav-item"><a class="nav-link border-0" href="{{url('')}}/email.html">Inbox</a></li>
					</ul>
				</div>
			</div>
			<div class="sidebar-header p-3 pb-0 pt-2">
				<div class="text-center rounded bg-light p-2 mb-4 sidebar-profile d-flex align-items-center">
					<div class="avatar avatar-md onlin">
						<img src="{{url('')}}/assets/img/profiles/avatar-02.jpg" alt="Img" class="img-fluid rounded-circle">
					</div>
					<div class="text-start sidebar-profile-info ms-2">
						<h6 class="fs-12 fw-normal mb-1">Adrian Herman</h6>
						<p class="fs-10">System Admin</p>
					</div>
				</div>
				<div class="input-group input-group-flat d-inline-flex mb-4">
					<span class="input-icon-addon">
						<i class="ti ti-search"></i>
					</span>
					<input type="text" class="form-control" placeholder="Search in HRMS">
					<span class="input-group-text">
						<kbd>CTRL + / </kbd>
					</span>
				</div>
				<div class="d-flex align-items-center justify-content-between menu-item mb-3">
					<div class="me-3">
						<a href="{{url('')}}/calendar.html" class="btn btn-menubar">
							<i class="ti ti-layout-grid-remove"></i>
						</a>
					</div>
					<div class="me-3">
						<a href="{{url('')}}/chat.html" class="btn btn-menubar position-relative">
							<i class="ti ti-brand-hipchat"></i>
							<span class="badge bg-info rounded-pill d-flex align-items-center justify-content-center header-badge">5</span>
						</a>
					</div>
					<div class="me-3 notification-item">
						<a href="{{url('')}}/activity.html" class="btn btn-menubar position-relative me-1">
							<i class="ti ti-bell"></i>
							<span class="notification-status-dot"></span>
						</a>
					</div>
					<div class="me-0">
						<a href="{{url('')}}/email.html" class="btn btn-menubar">
							<i class="ti ti-message"></i>
						</a>
					</div>
				</div>
			</div>

		@if(Auth::guard('web')->check()) 
			@include('layout.sidebar')  {{-- Admin Sidebar --}}
		@elseif(Auth::guard('employee')->check()) 
		@if (Auth::guard('employee')->user()->is_team == "Y")
					@include('layout.teamsidebar')
				
				@else
			@include('layout.sidebaremployee')  {{-- Employee Sidebar --}}
		@endif
		
		@endif
		
		</div>
		<!-- /Sidebar -->

		<!-- Horizontal Menu -->
		

		@yield('content')
	

	</div>
	<!-- /Main Wrapper -->
	<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
	
<!-- Add this in the <head> or before the closing </body> tag -->
	<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

	<!-- jQuery -->
	<script data-cfasync="false" src="{{url('assets')}}/email-decode.min.js"></script><script src="{{url('')}}/assets/js/jquery-3.7.1.min.js" type="f4679210a13127a569679e62-text/javascript"></script>

	<!-- Bootstrap Core JS -->
	<script src="{{url('')}}/assets/js/bootstrap.bundle.min.js" type="f4679210a13127a569679e62-text/javascript"></script>

	<!-- Feather Icon JS -->
	<script src="{{url('')}}/assets/js/feather.min.js" type="f4679210a13127a569679e62-text/javascript"></script>

	<!-- Slimscroll JS -->
	<script src="{{url('')}}/assets/js/jquery.slimscroll.min.js" type="f4679210a13127a569679e62-text/javascript"></script>

	<!-- Chart JS -->
	<script src="{{url('')}}/assets/plugins/apexchart/apexcharts.min.js" type="f4679210a13127a569679e62-text/javascript"></script>
	<script src="{{url('')}}/assets/plugins/apexchart/chart-data.js" type="f4679210a13127a569679e62-text/javascript"></script>

	<!-- Chart JS -->
	<script src="{{url('')}}/assets/plugins/chartjs/chart.min.js" type="f4679210a13127a569679e62-text/javascript"></script>
	<script src="{{url('')}}/assets/plugins/chartjs/chart-data.js" type="f4679210a13127a569679e62-text/javascript"></script>

	<!-- Datetimepicker JS -->
	<script src="{{url('')}}/assets/js/moment.js" type="f4679210a13127a569679e62-text/javascript"></script>
	<script src="{{url('')}}/assets/js/bootstrap-datetimepicker.min.js" type="f4679210a13127a569679e62-text/javascript"></script>

	<!-- Daterangepikcer JS -->
	<script src="{{url('')}}/assets/plugins/daterangepicker/daterangepicker.js" type="f4679210a13127a569679e62-text/javascript"></script>

	<!-- Summernote JS -->
	<script src="{{url('')}}/assets/plugins/summernote/summernote-lite.min.js" type="f4679210a13127a569679e62-text/javascript"></script>



	<!-- Daterangepikcer JS -->
<script src="{{ url('') }}/assets/js/moment.js" type="51d76303e081020d550d8558-text/javascript"></script>
<script src="{{ url('') }}/assets/plugins/daterangepicker/daterangepicker.js" type="51d76303e081020d550d8558-text/javascript"></script>
<script src="{{ url('') }}/assets/js/bootstrap-datetimepicker.min.js" type="51d76303e081020d550d8558-text/javascript"></script>

	<!-- Select2 JS -->
	<script src="{{url('')}}/assets/plugins/select2/js/select2.min.js" type="f4679210a13127a569679e62-text/javascript"></script>

	<!-- Chart JS -->
	<script src="{{url('')}}/assets/plugins/peity/jquery.peity.min.js" type="f4679210a13127a569679e62-text/javascript"></script>
	<script src="{{url('')}}/assets/plugins/peity/chart-data.js" type="f4679210a13127a569679e62-text/javascript"></script>

	<!-- Color Picker JS -->
	<script src="{{url('')}}/assets/plugins/@simonwep/pickr/pickr.es5.min.js" type="f4679210a13127a569679e62-text/javascript"></script>

	<!-- Custom JS -->
	<script src="{{url('')}}/assets/js/theme-colorpicker.js" type="f4679210a13127a569679e62-text/javascript"></script>
	<script src="{{url('')}}/assets/js/script.js" type="f4679210a13127a569679e62-text/javascript"></script>
	<script src="{{url('assets')}}/js/custom-select2.js" type="b21660ae7e7107d713718b01-text/javascript"></script>
    <script src="{{url('assets')}}/rocket-loader.min.js" data-cf-settings="f4679210a13127a569679e62-|49" defer></script><script defer src="https://static.cloudflareinsights.com/beacon.min.js/vcd15cbe7772f49c399c6a5babf22c1241717689176015" integrity="sha512-ZpsOmlRQV6y907TI0dKBHq9Md29nnaEIPlkf84rnaERnq6zvWvPUqr2ft8M1aS28oN72PdrCzSjY4U6VaAw1EQ==" data-cf-beacon='{"rayId":"90e5128e2b86a7c8","version":"2025.1.0","serverTiming":{"name":{"cfExtPri":true,"cfL4":true,"cfSpeedBrain":true,"cfCacheStatus":true}},"token":"3ca157e612a14eccbb30cf6db6691c29","b":1}' crossorigin="anonymous"></script>
	
	@yield('js')

	
</body>
</html>