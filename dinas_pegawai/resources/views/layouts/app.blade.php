<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8" />
	<meta content="width=device-width, initial-scale=1, shrink-to-fit=no" name="viewport">
	<link href="{{ asset('assets/img/apple-icon.png') }}" rel="apple-touch-icon" sizes="76x76">
	<link href="{{ asset('assets/img/favicon.png') }}" rel="icon" type="image/png">
	<title>
		@yield('title-page') - PerDin (Aplikasi Perijinan Dinas)
	</title>
	{{-- CSRF Token --}}
	<meta content="{{ csrf_token() }}" name="csrf-token">
	{{-- Fonts and icons --}}
	<link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />
	{{-- Nucleo Icons --}}
	<link href="{{ asset('assets/css/nucleo-icons.css') }}" rel="stylesheet" />
	<link href="{{ asset('assets/css/nucleo-svg.css') }}" rel="stylesheet" />
	{{-- Font Awesome Icons --}}
	<script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
	<link href="{{ asset('assets/css/nucleo-svg.css') }}" rel="stylesheet" />
	{{-- CSS Files --}}
	<link href="{{ asset('assets/css/argon-dashboard.min.css') }}" id="pagestyle" rel="stylesheet" />
	@yield('meta-link')
	<style>
		/* #loader {
			position: fixed;
			top: 50%;
			left: 50%;
			z-index: 9999;
			width: 5rem;
			height: 5rem;
												transition: opacity 0.3s ease-in-out;
		} */
		/* #loading-overlay {
								position: fixed;
								z-index: 9999;
								top: 0;
								left: 0;
								right: 0;
								bottom: 0;
								background-color: rgba(0, 0, 0, 0.5);
								display: none;
								}

								#loading-overlay.show {
								display: flex;
								opacity: 1;
								transition: opacity 0.3s;
								}

								#loading-overlay.hide {
								opacity: 0;
								transition: opacity 0.3s;
								} */
		.spinner {
			display: none;
			position: fixed;
			z-index: 9999;
			height: 100vh;
			width: 100%;
			background-color: rgba(0, 0, 0, 0.25);
			background-image: url('{{ asset('assets/gif/load.gif') }}');
			background-repeat: no-repeat;
			background-position: center;
            transition: opacity 0.3s ease-in-out;
		}

		.spinner.show {
			display: block;
			animation: fadeIn 0.3s;
		}

		@keyframes fadeIn {
			from {
				opacity: 0;
			}

			to {
				opacity: 1;
			}
		}

		.spinner.hide {
			display: none;
			animation: fadeOut 0.3s;
		}

		@keyframes fadeOut {
			from {
				opacity: 1;
			}

			to {
				opacity: 0;
			}
		}
	</style>
</head>

<body class="g-sidenav-show d-flex flex-column min-vh-100 bg-gray-100">
	@yield('body')
	{{-- <div id="loading-overlay">
		<div class="d-flex justify-content-center align-items-center h-100">
			<div class="spinner-border text-primary" role="status">
				<span class="visually-hidden">Loading...</span>
			</div>
		</div>
	</div> --}}
    <div class="spinner"></div>
	{{--   Core JS Files   --}}
	<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
	<script src="{{ asset('assets/js/core/bootstrap.min.js') }}"></script>
	<script src="{{ asset('assets/js/core/popper.min.js') }}"></script>
	<script src="{{ asset('assets/js/plugins/perfect-scrollbar.min.js') }}"></script>
	<script src="{{ asset('assets/js/plugins/smooth-scrollbar.min.js') }}"></script>
	<script src="{{ asset('assets/js/plugins/chartjs.min.js') }}"></script>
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
	{{-- Github buttons --}}
	<script async defer src="https://buttons.github.io/buttons.js"></script>
	{{-- Control Center for Soft Dashboard: parallax effects, scripts for the example pages etc --}}
	<script src="{{ asset('assets/js/argon-dashboard.min.js?v=2.0.4') }}"></script>
	<script>
		$(document).ready(function() {
			$.ajaxSetup({
				headers: {
					'csrftoken': '{{ csrf_token() }}'
				}
			});
			var token = '{{ Session::token() }}';
		});
	</script>
	@yield('script')
</body>

</html>
