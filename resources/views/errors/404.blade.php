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
</head>

<body class="bg-linear-gradiant">

	<div id="global-loader" style="display: none;">
		<div class="page-loader"></div>
	</div>

	<!-- Main Wrapper -->
	<div class="main-wrapper">

		<div class="container">
			<div>
				<div class="row justify-content-center align-items-center">
					<div class="col-md-8 d-flex justify-content-center align-items-center mx-auto">
						<div>
							<div class="p-4 text-center">
								<img src="{{ url('') }}/assets/img/logo.png" alt="logo" class="img-fluid">
							</div>
							<div class="error-images mb-4">
								<img src="{{ url('images') }}/error-404.svg" alt="image" class="img-fluid">
							</div>
							<div class="text-center">
								<h1 class="mb-3">Oops, something went wrong</h1>
								<p class="fs-16 text-center">Error 404 Page not found. Sorry the page you looking <br> for doesn’t exist or has been moved</p>
								<div class="d-flex justify-content-center pb-4">
                                </div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- /Main Wrapper -->

	</body>


<!-- Mirrored from smarthr.dreamstechnologies.com/html/template/error-404.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 07 Feb 2025 17:26:59 GMT -->
</html>