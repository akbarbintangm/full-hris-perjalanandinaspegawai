<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8" />
	<meta content="width=device-width, initial-scale=1, shrink-to-fit=no" name="viewport">
	<link href="{{ asset('assets/img/apple-icon.png') }}" rel="apple-touch-icon" sizes="76x76">
	<link href="{{ asset('assets/img/favicon.png') }}" rel="icon" type="image/png">
	<title>
		Login - Perdin (Aplikasi Perijinan Dinas)
	</title>
	{{-- CSRF Token --}}
	<meta content="{{ csrf_token() }}" name="csrf-token">
	{{--      Fonts and icons     --}}
	<link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />
	{{--  Nucleo Icons --}}
	<link href="{{ asset('assets/css/nucleo-icons.css') }}" rel="stylesheet" />
	<link href="{{ asset('assets/css/nucleo-svg.css') }}" rel="stylesheet" />
	{{--  Font Awesome Icons --}}
	<script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
	<link href="{{ asset('assets/css/nucleo-svg.css') }}" rel="stylesheet" />
	{{--  CSS Files --}}
	<link href="{{ asset('assets/css/argon-dashboard.css?v=2.0.4') }}" id="pagestyle" rel="stylesheet" />
</head>

<body class="">
	<div class="position-sticky z-index-sticky container top-0">
		<div class="row">
			<div class="col-12">
				{{--  Navbar --}}
				<nav class="navbar navbar-expand-lg border-radius-lg z-index-3 position-absolute start-0 end-0 top-0 mx-4 mt-4 py-2 shadow blur">
					<div class="container-fluid">
						<a class="navbar-brand font-weight-bolder ms-lg-0 ms-3">
							Perdin (Aplikasi Perijinan Dinas)
						</a>
						<button aria-controls="navigation" aria-expanded="false" aria-label="Toggle navigation" class="navbar-toggler ms-2 shadow-none" data-bs-target="#navigation" data-bs-toggle="collapse" type="button">
							<span class="navbar-toggler-icon mt-2">
								<span class="navbar-toggler-bar bar1"></span>
								<span class="navbar-toggler-bar bar2"></span>
								<span class="navbar-toggler-bar bar3"></span>
							</span>
						</button>
						{{-- <div class="navbar-collapse collapse" id="navigation">
							<ul class="navbar-nav mx-auto">
								<li class="nav-item">
									<a class="nav-link me-2" href="">
										<i class="fas fa-key opacity-6 text-dark me-1"></i>
										Sign In
									</a>
								</li>
							</ul>
						</div> --}}
					</div>
				</nav>
				{{--  End Navbar --}}
			</div>
		</div>
	</div>
	<main class="main-content mt-0">
		<section>
			<div class="page-header min-vh-100">
				<div class="container">
					<div class="row">
						<div class="col-xl-4 col-lg-5 col-md-7 d-flex flex-column mx-lg-0 mx-auto">
							<div class="card card-plain">
								<div class="card-header pb-0 text-start">
									<h4 class="font-weight-bolder">Sign In</h4>
									<p class="mb-0">Masukkan Username dan Password Anda untuk masuk ke Aplikasi Perdin.</p>
									<br>
									@error('email')
										<div class="text-light alert alert-dismissible fade show alert-danger alert-block shadow-sm" data-alerts=”alerts” data-dismiss="alert" data-fade=”5000″ role="alert">
											<strong>Error!</strong> {{ $message }}
											<button class="close" data-dismiss="alert" type="button"></button>
										</div>
									@enderror
									@error('password')
										<div class="text-light alert alert-dismissible fade show alert-danger alert-block shadow-sm" data-alerts=”alerts” data-dismiss="alert" data-fade=”5000″ role="alert">
											<strong>Error!</strong> {{ $message }}
											<button class="close" data-dismiss="alert" type="button"></button>
										</div>
									@enderror
									@if ($message = Session::get('success'))
										<div class="text-light alert alert-dismissible fade show alert-success alert-block shadow-sm" data-alerts=”alerts” data-dismiss="alert" data-fade=”5000″ role="alert">
											<strong>Berhasil!</strong> {{ $message }}
											<button class="close" data-dismiss="alert" type="button"></button>
										</div>
									@endif
									@if ($message = Session::get('warning'))
										<div class="text-light alert alert-dismissible fade show alert-warning alert-block shadow-sm" data-alerts=”alerts” data-dismiss="alert" data-fade=”5000″ role="alert">
											<strong>Perhatian!</strong> {{ $message }}
											<button class="close" data-dismiss="alert" type="button"></button>
										</div>
									@endif
									@if ($message = Session::get('info'))
										<div class="text-light alert alert-dismissible fade show alert-info alert-block shadow-sm" data-alerts=”alerts” data-dismiss="alert" data-fade=”5000″ role="alert">
											<strong>Info!</strong> {{ $message }}
											<button class="close" data-dismiss="alert" type="button"></button>
										</div>
									@endif
									@if ($message = Session::get('danger'))
										<div class="text-light alert alert-dismissible fade show alert-danger alert-block shadow-sm" data-alerts=”alerts” data-dismiss="alert" data-fade=”5000″ role="alert">
											<strong>Gagal!</strong> {{ $message }}
											<button class="close" data-dismiss="alert" type="button"></button>
										</div>
									@endif
								</div>
								<div class="card-body">
									<form action="{{ route('auth-login') }}" method="POST" role="form">
										@csrf
										<div class="mb-3">
											<input aria-label="Email" class="form-control form-control-lg" name="username" placeholder="Username" required="required" type="name">
										</div>
										<div class="mb-3">
											<input aria-label="Password" class="form-control form-control-lg" name="password" placeholder="Password" required="required" type="password">
										</div>
										<div class="form-check form-switch">
											<input class="form-check-input" id="rememberMe" name="remember" type="checkbox">
											<label class="form-check-label" for="rememberMe">Remember me</label>
										</div>
										<div class="text-center">
											<button class="btn btn-lg btn-primary btn-lg w-100 mt-4 mb-0" type="submit">Sign in</button>
										</div>
									</form>
								</div>
								{{-- <div class="card-footer px-lg-2 px-1 pt-0 text-center">
									<p class="mx-auto mb-4 text-sm">
										Don't have an account?
										<a class="text-primary text-gradient font-weight-bold" href="javascript:;">Sign up</a>
									</p>
								</div> --}}
							</div>
						</div>
						<div class="col-6 d-lg-flex d-none h-100 pe-0 position-absolute end-0 justify-content-center flex-column top-0 my-auto text-center">
							<div class="position-relative bg-gradient-primary h-100 border-radius-lg d-flex flex-column justify-content-center m-3 overflow-hidden px-7" style="background-image: url('https://raw.githubusercontent.com/creativetimofficial/public-assets/master/argon-dashboard-pro/assets/img/signin-ill.jpg'); background-size: cover;">
								<span class="mask bg-gradient-primary opacity-6"></span>
								<h4 class="font-weight-bolder position-relative mt-5 text-white">"Attention is the new currency"</h4>
								<p class="position-relative text-white">The more effortless the writing looks, the more effort the writer actually put into the process.</p>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>
	</main>
	{{--    Core JS Files   --}}
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
	<script src="{{ asset('assets/js/core/popper.min.js') }}"></script>
	<script src="{{ asset('assets/js/core/bootstrap.min.js') }}"></script>
	<script src="{{ asset('assets/js/plugins/perfect-scrollbar.min.js') }}"></script>
	<script src="{{ asset('assets/js/plugins/smooth-scrollbar.min.js') }}"></script>
	<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
	<script>
		var win = navigator.platform.indexOf('Win') > -1;
		if (win && document.querySelector('#sidenav-scrollbar')) {
			var options = {
				damping: '0.5'
			}
			Scrollbar.init(document.querySelector('#sidenav-scrollbar'), options);
		}
	</script>
	{{--  Github buttons --}}
	<script async defer src="https://buttons.github.io/buttons.js"></script>
	{{--  Control Center for Soft Dashboard: parallax effects, scripts for the example pages etc --}}
	<script src="{{ asset('assets/js/argon-dashboard.min.js?v=2.0.4') }}"></script>
</body>

</html>
