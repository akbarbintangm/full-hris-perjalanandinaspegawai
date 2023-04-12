@error('email')
	<div class="text-light alert alert-dismissible fade show bg-danger alert-block shadow-sm" data-alerts=”alerts” data-dismiss="alert" data-fade=”5000″ role="alert">
		<strong>Error!</strong> {{ $message }}
		{{-- <button class="close" data-dismiss="alert" type="button"><i class="fa fa-close"></i></button> --}}
	</div>
@enderror
@error('password')
	<div class="text-light alert alert-dismissible fade show bg-danger alert-block shadow-sm" data-alerts=”alerts” data-dismiss="alert" data-fade=”5000″ role="alert">
		<strong>Error!</strong> {{ $message }}
		{{-- <button class="close" data-dismiss="alert" type="button"><i class="fa fa-close"></i></button> --}}
	</div>
@enderror
@if ($message = Session::get('success'))
	<div class="text-light alert alert-dismissible fade show bg-success alert-block shadow-sm" data-alerts=”alerts” data-dismiss="alert" data-fade=”5000″ role="alert">
		<strong>Berhasil!</strong> {{ $message }}
		{{-- <button class="close" data-dismiss="alert" type="button"><i class="fa fa-close"></i></button> --}}
	</div>
@endif
@if ($message = Session::get('warning'))
	<div class="text-light alert alert-dismissible fade show bg-warning alert-block shadow-sm" data-alerts=”alerts” data-dismiss="alert" data-fade=”5000″ role="alert">
		<strong>Perhatian!</strong> {{ $message }}
		{{-- <button class="close" data-dismiss="alert" type="button"><i class="fa fa-close"></i></button> --}}
	</div>
@endif
@if ($message = Session::get('info'))
	<div class="text-light alert alert-dismissible fade show bg-info alert-block shadow-sm" data-alerts=”alerts” data-dismiss="alert" data-fade=”5000″ role="alert">
		<strong>Info!</strong> {{ $message }}
		{{-- <button class="close" data-dismiss="alert" type="button"><i class="fa fa-close"></i></button> --}}
	</div>
@endif
@if ($message = Session::get('danger'))
	<div class="text-light alert alert-dismissible fade show bg-danger alert-block shadow-sm" data-alerts=”alerts” data-dismiss="alert" data-fade=”5000″ role="alert">
		<strong>Gagal!</strong> {{ $message }}
		{{-- <button class="close" data-dismiss="alert" type="button"><i class="fa fa-close"></i></button> --}}
	</div>
@endif
