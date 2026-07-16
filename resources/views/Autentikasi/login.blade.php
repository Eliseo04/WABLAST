<!DOCTYPE html>
<html lang="en" class="h-100">


<!-- Mirrored from vora.dexignlab.com/laravel/demo/page-login by HTTrack Website Copier/3.x [XR&CO'2014], Thu, 16 Jul 2026 05:59:19 GMT -->
<!-- Added by HTTrack --><meta http-equiv="content-type" content="text/html;charset=UTF-8" /><!-- /Added by HTTrack -->
<head>

    <!-- PAGE TITLE HERE -->
	<title> WABLAST | Login</title>

    <meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="keywords" content="" />
	<meta name="author" content="" />
	<meta name="robots" content="" />
	<meta name="csrf-token" content="F6lARWSK3fYlMowAb5MP8uLjytusYkaA4WhGiJf7">
	<meta name="description" content="Some description for the page"/>
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="description" content="Vora : Crypto Trading UI Admin  Bootstrap 5 Template" />
	<meta property="og:title" content="Vora : Crypto Trading UI Admin Bootstrap 5 & Laravel Template" />
	<meta property="og:description" content="Vora Laravel | Page Login" />
	<meta property="og:image" content="../../xhtml/social-image.png" />
	<meta name="format-detection" content="telephone=no">

    <!-- Favicon icon -->
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('VORA') }}/images/favicon.png">
    <link href="{{ asset('VORA') }}/vendor/bootstrap-select/dist/css/bootstrap-select.min.css" rel="stylesheet" type="text/css"/>
    <link href="{{ asset('VORA') }}/css/style.css" rel="stylesheet" type="text/css"/>
            
</head>

<body class="h-100">
    <div class="authincation h-100">
        <div class="container h-100">
            <div class="row justify-content-center h-100 align-items-center">
                <div class="col-xl-12">
	<div class="card">
		<div class="card-body p-0">
			<div class="row m-0">
				<div class="col-xl-6 col-md-6 sign text-center">
					<div>
						<div class="text-center my-5">
							<a href="{{ asset('VORA') }}/index.html"><img src="{{ asset('VORA') }}/images/logo-dark.png" alt=""></a>
						</div>
						<img src="{{ asset('VORA') }}/images/log.png" class="img-fix bitcoin-img sd-shape7"></img>
					</div>
				</div>
				<div class="col-xl-6 col-md-6">
					<div class="sign-in-your py-4 px-2">
						<h4 class="fs-20">Sign in your account</h4>
						<span>Welcome back! Login with your data that you entered<br> during registration</span>
						<div class="login-social">
							<a href="{{ asset('VORA') }}/javascript:void(0);" class="btn d-block btn-primary light my-3"><i class="fa fa-google me-2"></i>Login with Google</a>
							<a href="{{ asset('VORA') }}/javascript:void(0);" class="btn d-block btn-primary light my-3"><i class="fa fa-facebook-f me-2"></i>Login with Facebook</a>
						</div>
						<form action="https://vora.dexignlab.com/laravel/demo/index">
                        <input type="hidden" name="_token" value="F6lARWSK3fYlMowAb5MP8uLjytusYkaA4WhGiJf7">							<div class="mb-3">
								<label class="mb-1"><strong>Email</strong></label>
								<input type="email" class="form-control" value="hello@example.com">
							</div>
							<div class="mb-3">
								<label class="mb-1"><strong>Password</strong></label>
								<input type="password" class="form-control" value="Password">
							</div>
							<div class="row d-flex justify-content-between mt-4 mb-2">
								<div class="mb-3">
								   <div class="form-check custom-checkbox ms-1">
										<input type="checkbox" class="form-check-input" id="basic_checkbox_1">
										<label class="form-check-label" for="basic_checkbox_1">Remember my preference</label>
									</div>
								</div>
								<div class="mb-3">
									<a href="{{ asset('VORA') }}/page-forgot-password.html">Forgot Password?</a>
								</div>
							</div>
							<div class="text-center">
									<a class="btn btn-primary btn-block" href="{{ url('/Index') }}">
										Sign Me In
									</a>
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
</body>
    <!--**********************************
        Scripts
    ***********************************-->
    
    <!-- Required vendors -->
	                    <script src="{{ asset('VORA') }}/vendor/global/global.min.js" type="text/javascript"></script>
                    <script src="{{ asset('VORA') }}/vendor/bootstrap-select/dist/js/bootstrap-select.min.js" type="text/javascript"></script>
                                        <script src="{{ asset('VORA') }}/js/custom.min.js" type="text/javascript"></script>
                    <script src="{{ asset('VORA') }}/js/dlabnav-init.js" type="text/javascript"></script>
                    <script src="{{ asset('VORA') }}/js/demo.js" type="text/javascript"></script>
            
    

<!-- Mirrored from vora.dexignlab.com/laravel/demo/page-login by HTTrack Website Copier/3.x [XR&CO'2014], Thu, 16 Jul 2026 05:59:35 GMT -->
</html>