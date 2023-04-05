@extends('layouts.app')

@section('title-page')
	Data Lokasi
@endsection

@section('location-link')
	active
@endsection

@section('meta-link')
	<link href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap4.min.css" rel="stylesheet">
@endsection

@section('body')
	<div class="min-height-300 bg-primary position-absolute w-100"></div>
	@include('layouts.sidebar')
	<main class="main-content {{-- position-relative --}} border-radius-lg">
		{{-- Navbar --}}
		@include('layouts.navbar')
		{{-- End Navbar --}}
		<div class="container-fluid py-4">
			{{-- Content --}}
			<div class="row mt-4">
				<div class="col-xl">
					<div class="card">
						<div class="table-responsive vh-100 p-3">
							<table class="align-items-center mb-0 table">
								<thead>
									<tr>
										<th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">No.</th>
										<th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Nama Kota</th>
										<th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Provinsi</th>
										<th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center">Pulau</th>
										<th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center">Luar Negri</th>
										<th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center">Latitude</th>
										<th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center">Longitude</th>
										<th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center">Aksi</th>
									</tr>
								</thead>
								<tbody></tbody>
							</table>
						</div>
					</div>
				</div>
			</div>
			@include('layouts.footer')
		</div>
	</main>
	<div aria-hidden="true" aria-labelledby="modalShowLabel" class="modal fade" id="modalShow" role="dialog" tabindex="-1">
		<div class="modal-dialog modal-lg modal-dialog-centered" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modalShowLabel">
						Lokasi :
						<b class="city-name"></b>
						<div class="spinner-border text-primary" role="status">
							<span class="visually-hidden">Loading...</span>
						</div>
					</h5>
					<button aria-label="Close" class="btn-close" data-bs-dismiss="modal" type="button">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body">
					<form action="" enctype="multipart/form-data" method="POST">
						<div class="row">
							<div class="col-lg">
								<div class="form-group">
									<div class="input-group">
										<span class="input-group-text" id="basic-addon1">@</span>
										<input aria-describedby="basic-addon1" aria-label="Username" class="form-control" placeholder="Username" type="text">
									</div>
								</div>
							</div>
							<div class="col-lg">
								<div class="form-group">
									<div class="input-group">
										<span class="input-group-text" id="basic-addon1">@</span>
										<input aria-describedby="basic-addon1" aria-label="Username" class="form-control" placeholder="Username" type="text">
									</div>
								</div>
							</div>
						</div>
					</form>
				</div>
				<div class="modal-footer">
					<button class="text-light btn bg-secondary" data-bs-dismiss="modal" type="button">Tutup</button>
					<button class="text-light btn bg-danger disabled" disabled type="button">Hapus Data</button>
					<button class="text-light btn bg-primary" type="button">Simpan Data</button>
				</div>
			</div>
		</div>
	</div>
	@include('layouts.config')
@endsection

@section('script')
	<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
	<script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap4.min.js"></script>
	<script>
		function reloadTable() {
			$.ajaxSetup({
				headers: {
					'csrftoken': '{{ csrf_token() }}'
				}
			});
			var token = '{{ Session::token() }}';
			$.ajax({
				url: '{{ route('all-locations') }}',
				method: 'GET',
				_token: token,
				async: true,
				dataType: 'json',
				beforeSend: function() {
					var table = $('.table').DataTable();
					table.destroy();
					// $('#loading-overlay').addClass("show");
					// $("#loader").show().fadeIn('fast');
					$('.spinner').addClass('show').removeClass('hide');
				},
				success: function(data) {
					// $('#loading-overlay').removeClass("show");
					// $("#loader").hide().fadeOut('slow');
					$('.spinner').removeClass('show').addClass('hide');
					table = $('.table').DataTable({
						data: data,
						iDisplayLength: 100,
						columns: [{
								data: 'index',
								name: 'index',
								orderable: false,
								searchable: false
							}, {
								data: 'nama',
								name: 'nama',
								orderable: true,
								searchable: true
							},
							{
								data: 'provinsi',
								name: 'provinsi',
								orderable: true,
								searchable: true
							},
							{
								data: 'pulau',
								name: 'pulau',
								orderable: true,
								searchable: true
							},
							{
								data: 'luar_negri',
								name: 'luar_negri',
								orderable: true,
								searchable: true
							},
							{
								data: 'latitude',
								name: 'latitude',
								orderable: true,
								searchable: true
							},
							{
								data: 'longitude',
								name: 'longitude',
								orderable: true,
								searchable: true
							},
							{
								data: 'aksi',
								name: 'aksi',
								orderable: false,
								searchable: false
							}
						]
					});
				},
				error: function(data, xhr, status, error) {}
			});
		}
		$(document).ready(function() {
			$.ajaxSetup({
				headers: {
					'csrftoken': '{{ csrf_token() }}'
				}
			});
			var token = '{{ Session::token() }}';
			reloadTable();
		});
	</script>
@endsection
