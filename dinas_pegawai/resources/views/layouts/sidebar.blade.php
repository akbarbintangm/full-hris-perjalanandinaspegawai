<aside class="sidenav navbar navbar-vertical navbar-expand-xs border-radius-xl fixed-start ms-4 my-3 border-0 bg-white" id="sidenav-main" style="z-index: auto !important;">
	<div class="sidenav-header">
		<i aria-hidden="true" class="fas fa-times text-secondary position-absolute end-0 d-none d-xl-none top-0 cursor-pointer p-3 opacity-5" id="iconSidenav"></i>
		<a class="navbar-brand m-0" href=" https://demos.creative-tim.com/argon-dashboard/pages/dashboard.html " target="_blank">
			<img alt="main_logo" class="navbar-brand-img h-100" src="{{ asset('assets/img/logo-ct-dark.png') }}">
			<span class="ms-1 font-weight-bold">PerDin</span>
		</a>
	</div>
	<hr class="horizontal dark mt-0">
	<div class="navbar-collapse collapse w-auto" id="sidenav-collapse-main">
		<ul class="navbar-nav">
			<li class="nav-item">
				<a class="nav-link @yield('dashboard-link')" href="{{ route('dashboard') }}">
					<div class="icon icon-shape icon-sm border-radius-md me-2 d-flex align-items-center justify-content-center text-center">
						<i class="ni ni-tv-2 text-primary text-sm opacity-10"></i>
					</div>
					<span class="nav-link-text ms-1">Dashboard</span>
				</a>
			</li>
			<li class="nav-item">
				<a class="nav-link @yield('dinas-link')" href="{{ route('perdinasan') }}">
					<div class="icon icon-shape icon-sm border-radius-md me-2 d-flex align-items-center justify-content-center text-center">
						<i class="ni ni-calendar-grid-58 text-warning text-sm opacity-10"></i>
					</div>
					<span class="nav-link-text ms-1">Jadwal Dinas</span>
				</a>
			</li>
			<li class="nav-item">
				<a class="nav-link @yield('approval-dinas-link')" href="{{ route('approval-perdinasan') }}">
					<div class="icon icon-shape icon-sm border-radius-md me-2 d-flex align-items-center justify-content-center text-center">
						<i class="ni ni-send text-success text-sm opacity-10"></i>
					</div>
					<span class="nav-link-text ms-1">Approval Jadwal Dinas</span>
				</a>
			</li>
			<li class="nav-item">
				<a class="nav-link @yield('reference-link')" href="{{ route('references') }}">
					<div class="icon icon-shape icon-sm border-radius-md me-2 d-flex align-items-center justify-content-center text-center">
						<i class="ni ni-credit-card text-success text-sm opacity-10"></i>
					</div>
					<span class="nav-link-text ms-1">Reference</span>
				</a>
			</li>
			<li class="nav-item mt-3">
				<h6 class="ps-4 ms-2 text-uppercase font-weight-bolder opacity-6 text-xs">Master Data</h6>
			</li>
			<li class="nav-item">
				<a class="nav-link @yield('location-link')" href="{{ route('locations') }}">
					<div class="icon icon-shape icon-sm border-radius-md me-2 d-flex align-items-center justify-content-center text-center">
						<i class="ni ni-pin-3 text-info text-sm opacity-10"></i>
					</div>
					<span class="nav-link-text ms-1">Lokasi</span>
				</a>
			</li>
			<li class="nav-item">
				<a class="nav-link @yield('staff-link')" href="{{ route('employees') }}">
					<div class="icon icon-shape icon-sm border-radius-md me-2 d-flex align-items-center justify-content-center text-center">
						<i class="ni ni-circle-08 text-dark text-sm opacity-10"></i>
					</div>
					<span class="nav-link-text ms-1">Staff Pegawai</span>
				</a>
			</li>
			<li class="nav-item mt-3">
				<h6 class="ps-4 ms-2 text-uppercase font-weight-bolder opacity-6 text-xs">Quick Profile</h6>
			</li>
			<li class="nav-item">
				<a class="nav-link active" href="">
					<div class="icon icon-shape icon-sm border-radius-md me-2 d-flex align-items-center justify-content-center text-center">
						<i class="ni ni-circle-08 text-dark text-sm opacity-10"></i>
					</div>
					<span class="nav-link-text ms-1">{{ Session::get('name') }} - {{ Session::get('username') }} <br> {{ Session::get('email') }}</span>
				</a>
			</li>
		</ul>
	</div>
</aside>
