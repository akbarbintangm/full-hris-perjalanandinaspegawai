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
			<div class="row">
				<div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
				</div>
				<div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
				</div>
				<div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
				</div>
				<div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
					<div class="card">
						<div class="card-body p-3">
							<div class="row">
								<div class="col-8">
									<div class="numbers">
										<p class="text-uppercase font-weight-bold mb-0 text-sm">Total Lokasi</p>
										<h5 class="font-weight-bolder count-total">
											0
										</h5>
									</div>
								</div>
								<div class="col-4 text-center">
									<a class="icon icon-shape bg-gradient-primary shadow-primary add-data text-center" data-bs-target="#modalShow" data-bs-toggle="modal" data-type="add" type="button"><i aria-hidden="true" class="fa fa-plus text-lg"></i></a>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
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
		<div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modalShowLabel">
						Lokasi
					</h5>
					<button aria-label="Close" class="btn-close" data-bs-dismiss="modal" type="button">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body">
					<div class="row">
						<div class="col-lg old-data" data-id="0">
							<div class="row">
								<div class="col-lg mt-1">
									<label class="form-label">Nama Kota</label>
									<div class="form-control-wrap">
										<input class="form-control old-city" readonly type="text">
									</div>
								</div>
							</div>
							<div class="row">
								<div class="col-lg mt-1">
									<label class="form-label">Kabupaten</label>
									<div class="form-control-wrap">
										<input class="form-control old-district" readonly type="text">
									</div>
								</div>
								<div class="col-lg mt-1">
									<label class="form-label">Provinsi</label>
									<div class="form-control-wrap">
										<input class="form-control old-province" readonly type="text">
									</div>
								</div>
							</div>
							<div class="row">
								<div class="col-lg mt-1">
									<label class="form-label">Pulau</label>
									<div class="form-control-wrap">
										<input class="form-control old-land" readonly type="text">
									</div>
								</div>
								<div class="col-lg mt-1">
									<label class="form-label">Negara</label>
									<div class="form-control-wrap">
										<input class="form-control old-region" readonly type="text">
									</div>
								</div>
							</div>
							<div class="row">
								<div class="col-lg mt-1">
									<label class="form-label">Latitude</label>
									<div class="form-control-wrap">
										<input class="form-control old-latitude" readonly type="text">
									</div>
								</div>
								<div class="col-lg mt-1">
									<label class="form-label">Longitude</label>
									<div class="form-control-wrap">
										<input class="form-control old-longitude" readonly type="text">
									</div>
								</div>
							</div>
							<div class="row">
								<div class="col-lg mt-1">
									<label class="form-label">isLn</label>
									<div class="form-control-wrap">
										<input class="form-control old-is-ln" readonly type="text">
									</div>
								</div>
								<div class="col-lg mt-1">
									<label class="form-label">Aktif?</label>
									<div class="form-control-wrap">
										<input class="form-control old-is-active" readonly type="text">
									</div>
								</div>
							</div>
						</div>
						<div class="col-lg add-or-edit-data">
							<div class="row">
								<div class="col-lg mt-1">
									<label class="form-label">Nama Kota</label>
									<div class="form-control-wrap">
										<input class="form-control city" placeholder="Nama Kota" type="text">
									</div>
								</div>
							</div>
							<div class="row">
								<div class="col-lg mt-1">
									<label class="form-label">Kabupaten</label>
									<div class="form-control-wrap">
										<input class="form-control district" placeholder="Nama Kabupaten" type="text">
									</div>
								</div>
								<div class="col-lg mt-1">
									<label class="form-label">Provinsi</label>
									<div class="form-control-wrap">
										<input class="form-control province" placeholder="Nama Provinsi" type="text">
									</div>
								</div>
							</div>
							<div class="row">
								<div class="col-lg mt-1">
									<label class="form-label">Pulau</label>
									<div class="form-control-wrap">
										<input class="form-control land" placeholder="Nama Pulau" type="text">
									</div>
								</div>
								<div class="col-lg mt-1">
									<label class="form-label">Negara</label>
									<div class="form-control-wrap">
										<input class="form-control region" placeholder="Nama Negara" type="text">
									</div>
								</div>
							</div>
							<div class="row">
								<div class="col-lg mt-1">
									<label class="form-label">Latitude</label>
									<div class="form-control-wrap">
										<input class="form-control latitude" placeholder="Angka Latitude" type="text">
									</div>
								</div>
								<div class="col-lg mt-1">
									<label class="form-label">Longitude</label>
									<div class="form-control-wrap">
										<input class="form-control longitude" placeholder="ANgka Longitude" type="text">
									</div>
								</div>
							</div>
							<div class="row">
								<div class="col-lg mt-1">
									<label class="form-label">isLn</label>
									<div class="form-control-wrap">
										<input class="form-control is-ln" placeholder="ln" type="text">
									</div>
								</div>
								<div class="col-lg mt-1">
									<label class="form-label">Aktif?</label>
									<div class="form-control-wrap">
										<input class="form-control is-active" placeholder="Aktif?" type="text">
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button class="text-light btn bg-secondary" data-bs-dismiss="modal" type="button">Tutup</button>
					<button class="text-light btn bg-warning reset-data-modal" type="button">Reset Ke Awal</button>
					<button class="text-light btn bg-primary save-data-modal" type="button">Simpan Data</button>
					<button class="text-light btn bg-primary update-data-modal" type="button">Update Data</button>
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
		function resetForm() {
			$('.old-city').val(null);
			$('.old-district').val(null);
			$('.old-province').val(null);
			$('.old-land').val(null);
			$('.old-region').val(null);
			$('.old-latitude').val(null);
			$('.old-longitude').val(null);
			$('.old-is-ln').val(null);
			$('.old-is-active').val(null);
			$('.city').val(null);
			$('.district').val(null);
			$('.province').val(null);
			$('.land').val(null);
			$('.region').val(null);
			$('.latitude').val(null);
			$('.longitude').val(null);
			$('.is-ln').val(null);
			$('.is-active').val(null);
			$('.old-data').data('id', 0);
		}

		function reloadFormView(ids) {
			$.ajaxSetup({
				headers: {
					'csrftoken': '{{ csrf_token() }}'
				}
			});
			var token = '{{ Session::token() }}';
			var urlGet = '{{ route('fetch-locations', ['id' => ':id']) }}';
			urlGet = urlGet.replace(':id', ids);
			$.ajax({
				url: urlGet,
				method: 'GET',
				_token: token,
				async: true,
				dataType: 'json',
				beforeSend: function() {},
				success: function(data) {
					if (data.code == 1) {
						$('.old-city').val(data.nama);
						$('.old-district').val(data.kab_kota);
						$('.old-province').val(data.provinsi);
						$('.old-land').val(data.pulau);
						$('.old-region').val(data.negara);
						$('.old-latitude').val(data.latitude);
						$('.old-longitude').val(data.longitude);
						$('.old-is-ln').val(data.isln);
						$('.old-is-active').val(data.active);
						$('.old-data').data('id', data.id);
					} else {}
				},
				error: function(data, xhr, status, error) {
					errorMessageToast();
					$('.spinner').removeClass('show').addClass('hide');
				}
			});
		}

		function reloadEditView(ids) {
			$.ajaxSetup({
				headers: {
					'csrftoken': '{{ csrf_token() }}'
				}
			});
			var token = '{{ Session::token() }}';
			var urlGet = '{{ route('fetch-locations', ['id' => ':id']) }}';
			urlGet = urlGet.replace(':id', ids);
			$.ajax({
				url: urlGet,
				method: 'GET',
				_token: token,
				async: true,
				dataType: 'json',
				beforeSend: function() {
					$('.update-data-modal').attr('disabled', 'disabled');
					$('.reset-data-modal').removeAttr('data-id').attr('disabled', 'disabled');
				},
				success: function(data) {
					if (data.code == 1) {
						$('.city').val(data.nama);
						$('.district').val(data.kab_kota);
						$('.province').val(data.provinsi);
						$('.land').val(data.pulau);
						$('.region').val(data.negara);
						$('.latitude').val(data.latitude);
						$('.longitude').val(data.longitude);
						$('.is-ln').val(data.isln);
						$('.is-active').val(data.active);
						$('.old-data').data('id', data.id);
						$('.update-data-modal').removeAttr('disabled', 'disabled');
						$('.reset-data-modal').data('id', data.id).removeAttr('disabled', 'disabled');
					} else {}
				},
				error: function(data, xhr, status, error) {
					errorMessageToast();
					$('.spinner').removeClass('show').addClass('hide');
				}
			});
		}

		function actionInput() {

		}

		function reloadCount() {
			$.ajaxSetup({
				headers: {
					'csrftoken': '{{ csrf_token() }}'
				}
			});
			var token = '{{ Session::token() }}';
			$.ajax({
				url: '{{ route('count-locations') }}',
				method: 'GET',
				_token: token,
				async: true,
				dataType: 'json',
				beforeSend: function() {
					$('.count-total').html(0);
				},
				success: function(data) {
					if (data.code == 1) {
						$('.count-total').html(data.count);
					} else {
						$('.count-total').html(0);
					}
				},
				error: function(data, xhr, status, error) {
					errorMessageToast();
					$('.spinner').removeClass('show').addClass('hide');
				}
			});
		}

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
					$('.spinner').addClass('show').removeClass('hide');
				},
				success: function(data) {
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
			reloadCount();
			$(document).on('click', '.view-data', function(e) {
				e.preventDefault();
				var id = $(this).data('id');
				$('.old-data').show();
				$('.old-data').attr('data-id', id);
				$('.add-or-edit-data').hide();
				$('.save-data-modal').hide();
				$('.update-data-modal').hide();
				$('.reset-data-modal').hide();
				resetForm();
				reloadFormView(id);
			});
			$(document).on('click', '.reset-data-modal', function(e) {
				e.preventDefault();
				var id = $(this).data('id');
				reloadEditView(id);
				actionInput();
			});
			$(document).on('click', '.edit-data', function(e) {
				e.preventDefault();
				var id = $(this).data('id');
				$('.old-data').hide();
				$('.old-data').attr('data-id', id);
				$('.add-or-edit-data').show();
				$('.save-data-modal').hide();
				$('.update-data-modal').show();
				$('.reset-data-modal').show();
				resetForm();
				reloadEditView(id);
			});
			$(document).on('click', '.add-data', function(e) {
				e.preventDefault();
				$('.old-data').hide().removeAttr('data-id');
				$('.add-or-edit-data').show();
				$('.save-data-modal').show();
				$('.update-data-modal').hide();
				$('.reset-data-modal').hide();
				resetForm();
				actionInput();
			});
			$(document).on('click', '.save-data-modal', function(e) {
				e.preventDefault();
				var city = $('.city').val();
				var district = $('.district').val();
				var province = $('.province').val();
				var land = $('.land').val();
				var region = $('.region').val();
				var latitude = $('.latitude').val();
				var longitude = $('.longitude').val();
				var isln = $('.is-ln').val();
				var active = $('.is-active').val();
				var urlForm = '{{ route('add-locations') }}';
				if (city != null && district != null && province != null && land != null && region != null && latitude != null && longitude != null && isln != null && active != null) {
					$.ajax({
						url: urlForm,
						method: 'GET',
						_token: token,
						async: true,
						dataType: 'json',
						data: {
							nama_kota: city,
							kab_kota: district,
							provinsi: province,
							pulau: land,
							negara: region,
							latitude: latitude,
							longitude: longitude,
							isln: isln,
							active: active,
						},
						beforeSend: function() {
							$('.spinner').addClass('show').removeClass('hide');
						},
						success: function(data) {
							if (data.code == 1) {
								reloadTable();
								reloadCount();
								resetForm();
								$('.spinner').removeClass('show').addClass('hide');
								$('.button-close-modal').trigger('click');
								Swal.fire({
									position: 'top-end',
									icon: 'success',
									title: data.message,
									showConfirmButton: false,
									timer: 3000,
									toast: true
								});
							} else if (data.code == 0) {
								$('.spinner').removeClass('show').addClass('hide');
								Swal.fire({
									position: 'top-end',
									icon: 'error',
									title: data.message,
									showConfirmButton: false,
									timer: 3000,
									toast: true
								});
							} else if (data.code == 2) {
								$('.spinner').removeClass('show').addClass('hide');
								Swal.fire({
									position: 'top-end',
									icon: 'info',
									title: data.message,
									showConfirmButton: false,
									timer: 3000,
									toast: true
								});
							}
						},
						error: function(data, xhr, status, error) {
							errorMessageToast();
							$('.spinner').removeClass('show').addClass('hide');
						}
					});
				} else {
					$('.spinner').removeClass('show').addClass('hide');
					Swal.fire({
						position: 'top-end',
						icon: 'info',
						title: 'Input tidak boleh kosong semua!',
						showConfirmButton: false,
						timer: 3000,
						toast: true
					});
				}
			});
            $(document).on('click', '.update-data-modal', function(e) {
				e.preventDefault();
                var fetchFormId = $('.old-data').data('id');
				var city = $('.city').val();
				var district = $('.district').val();
				var province = $('.province').val();
				var land = $('.land').val();
				var region = $('.region').val();
				var latitude = $('.latitude').val();
				var longitude = $('.longitude').val();
				var isln = $('.is-ln').val();
				var active = $('.is-active').val();
				var urlForm = '{{ route('update-locations', ['id' => ':id']) }}';
                urlForm = urlForm.replace(':id', fetchFormId);
				if (fetchFormId != null && city != null && district != null && province != null && land != null && region != null && latitude != null && longitude != null && isln != null && active != null) {
					$.ajax({
						url: urlForm,
						method: 'GET',
						_token: token,
						async: true,
						dataType: 'json',
						data: {
							nama_kota: city,
							kab_kota: district,
							provinsi: province,
							pulau: land,
							negara: region,
							latitude: latitude,
							longitude: longitude,
							isln: isln,
							active: active,
						},
						beforeSend: function() {
							$('.spinner').addClass('show').removeClass('hide');
						},
						success: function(data) {
							if (data.code == 1) {
								reloadTable();
								reloadCount();
								resetForm();
								$('.spinner').removeClass('show').addClass('hide');
								$('.button-close-modal').trigger('click');
								Swal.fire({
									position: 'top-end',
									icon: 'success',
									title: data.message,
									showConfirmButton: false,
									timer: 3000,
									toast: true
								});
							} else if (data.code == 0) {
								$('.spinner').removeClass('show').addClass('hide');
								Swal.fire({
									position: 'top-end',
									icon: 'error',
									title: data.message,
									showConfirmButton: false,
									timer: 3000,
									toast: true
								});
							} else if (data.code == 2) {
								$('.spinner').removeClass('show').addClass('hide');
								Swal.fire({
									position: 'top-end',
									icon: 'info',
									title: data.message,
									showConfirmButton: false,
									timer: 3000,
									toast: true
								});
							}
						},
						error: function(data, xhr, status, error) {
							errorMessageToast();
							$('.spinner').removeClass('show').addClass('hide');
						}
					});
				} else {
					$('.spinner').removeClass('show').addClass('hide');
					Swal.fire({
						position: 'top-end',
						icon: 'info',
						title: 'Input tidak boleh kosong semua!',
						showConfirmButton: false,
						timer: 3000,
						toast: true
					});
				}
			});
			$(document).on('click', '.delete-data', function(e) {
				e.preventDefault();
				var fetchFormId = $(this).data('id');
				var urlForm = '{{ route('delete-locations', ['id' => ':id']) }}';
				urlForm = urlForm.replace(':id', fetchFormId);
				if (fetchFormId != null) {
					Swal.fire({
						title: 'Apakah Anda ingin menghapus Data Lokasi ini? Data Lokasi yang dihapus tidak bisa dikembalikan lagi.',
						showDenyButton: true,
						confirmButtonText: 'Hapus',
						denyButtonText: 'Kembali',
					}).then((result) => {
						if (result.isConfirmed) {
							$.ajax({
								url: urlForm,
								method: 'GET',
								_token: token,
								async: true,
								dataType: 'json',
								data: {},
								beforeSend: function() {
									$('.spinner').addClass('show').removeClass('hide');
								},
								success: function(data) {
									if (data.code == 1) {
										reloadTable();
										reloadCount();
										resetForm();
										$('.spinner').removeClass('show').addClass('hide');
										$('.button-close-modal').trigger('click');
										Swal.fire({
											position: 'top-end',
											icon: 'success',
											title: data.message,
											showConfirmButton: false,
											timer: 3000,
											toast: true
										});
									} else if (data.code == 0) {
										$('.spinner').removeClass('show').addClass('hide');
										Swal.fire({
											position: 'top-end',
											icon: 'error',
											title: data.message,
											showConfirmButton: false,
											timer: 3000,
											toast: true
										});
									} else if (data.code == 2) {
										$('.spinner').removeClass('show').addClass('hide');
										Swal.fire({
											position: 'top-end',
											icon: 'info',
											title: data.message,
											showConfirmButton: false,
											timer: 3000,
											toast: true
										});
									}
								},
								error: function(data, xhr, status, error) {
									errorMessageToast();
									$('.spinner').removeClass('show').addClass('hide');
								}
							});
						} else if (result.isDenied) {
							Swal.fire({
								position: 'top-end',
								icon: 'info',
								title: 'Data tidak dihapus',
								showConfirmButton: false,
								timer: 3000,
								toast: true
							});
						}
					});
				} else {
					$('.spinner').removeClass('show').addClass('hide');
					Swal.fire({
						position: 'top-end',
						icon: 'info',
						title: 'Data ID Tidak Ditemukan! Gagal Hapus!',
						showConfirmButton: false,
						timer: 3000,
						toast: true
					});
				}
			});
		});
	</script>
@endsection
