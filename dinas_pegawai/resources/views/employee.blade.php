@extends('layouts.app')

@section('title-page')
	Data Pegawai
@endsection

@section('staff-link')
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
										<p class="text-uppercase font-weight-bold mb-0 text-sm">Total Pegawai</p>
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
										<th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">No.
										</th>
										<th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Nama Pegawai</th>
										<th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">NIP</th>
										<th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center">Jabatan</th>
										<th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center">Unit Kerja</th>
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
						Pegawai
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
									<label class="form-label">Nama Pegawai</label>
									<div class="form-control-wrap">
										<input class="form-control old-name" readonly type="text">
									</div>
								</div>
								<div class="col-lg mt-1">
									<label class="form-label">Email</label>
									<div class="form-control-wrap">
										<input class="form-control old-email" readonly type="email">
									</div>
								</div>
							</div>
							<div class="row">
								<div class="col-lg mt-1">
									<label class="form-label">NIP</label>
									<div class="form-control-wrap">
										<input class="form-control old-nip" readonly type="text">
									</div>
								</div>
								<div class="col-lg mt-1">
									<label class="form-label">Tanggal Lahir</label>
									<div class="form-control-wrap">
										<input class="form-control old-birthday" readonly type="email">
									</div>
								</div>
							</div>
							<div class="row">
								<div class="col-lg mt-1">
									<label class="form-label">Jabatan</label>
									<div class="form-control-wrap">
										<input class="form-control old-job-level" readonly type="text">
									</div>
								</div>
								<div class="col-lg mt-1">
									<label class="form-label">Unit Kerja</label>
									<div class="form-control-wrap">
										<input class="form-control old-job-desc" readonly type="text">
									</div>
								</div>
							</div>
						</div>
						<div class="col-lg add-or-edit-data">
							<div class="row">
								<div class="col-lg mt-1">
									<label class="form-label">Nama Pegawai</label>
									<div class="form-control-wrap">
										<input class="form-control name" placeholder="Nama Pegawai" type="text">
									</div>
								</div>
								<div class="col-lg mt-1">
									<label class="form-label">Email</label>
									<div class="form-control-wrap">
										<input class="form-control email" placeholder="Email Pegawai" type="email">
									</div>
								</div>
							</div>
							<div class="row">
								<div class="col-lg mt-1">
									<label class="form-label">NIP</label>
									<div class="form-control-wrap">
										<input class="form-control nip" placeholder="NIP Pegawai" type="text">
									</div>
								</div>
								<div class="col-lg mt-1">
									<label class="form-label">Tanggal Lahir</label>
									<div class="form-control-wrap">
										<input class="form-control birthday" placeholder="Tanggal Lahir Pegawai" type="text">
									</div>
								</div>
							</div>
							<div class="row">
								<div class="col-lg mt-1">
									<label class="form-label">Jabatan</label>
									<div class="form-control-wrap">
										<input class="form-control job-level" placeholder="Jabatan Pegawai" type="text">
									</div>
								</div>
								<div class="col-lg mt-1">
									<label class="form-label">Unit Kerja</label>
									<div class="form-control-wrap">
										<input class="form-control job-desc" placeholder="Unit Kerja" type="text">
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
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
	<script>
		function resetForm() {
			$('.old-name').val(null);
			$('.old-nip').val(null);
			$('.old-email').val(null);
			$('.old-birthday').val(null);
			$('.old-job-level').val(null);
			$('.old-job-desc').val(null);
			$('.name').val(null);
			$('.nip').val(null);
			$('.email').val(null);
			$('.birthday').val(null);
			$('.job-level').val(null);
			$('.job-desc').val(null);
			$('.old-data').data('id', 0);
		}

		function reloadFormView(ids) {
			$.ajaxSetup({
				headers: {
					'csrftoken': '{{ csrf_token() }}'
				}
			});
			var token = '{{ Session::token() }}';
			var urlGet = '{{ route('fetch-employees', ['id' => ':id']) }}';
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
						$('.old-name').val(data.nama);
						$('.old-nip').val(data.nip);
						$('.old-email').val(data.email);
						$('.old-birthday').val(data.tanggal_lahir);
						$('.old-job-level').val(data.jabatan);
						$('.old-job-desc').val(data.unit_kerja);
						$('.old-data').data('id', data.nrp);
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
			var urlGet = '{{ route('fetch-employees', ['id' => ':id']) }}';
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
						$('.name').val(data.nama);
						$('.nip').val(data.nip);
						$('.email').val(data.email);
						$('.birthday').val(data.tanggal_lahir);
						$('.job-level').val(data.jabatan);
						$('.job-desc').val(data.unit_kerja);
						$('.old-data').data('id', data.nrp);
						$('.update-data-modal').removeAttr('disabled', 'disabled');
						$('.reset-data-modal').data('id', data.nrp).removeAttr('disabled', 'disabled');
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
				url: '{{ route('count-employees') }}',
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
				url: '{{ route('all-employees') }}',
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
								data: 'nip',
								name: 'nip',
								orderable: true,
								searchable: true
							},
							{
								data: 'jabatan',
								name: 'jabatan',
								orderable: true,
								searchable: true
							},
							{
								data: 'unit_kerja',
								name: 'unit_kerja',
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
			var date = $(".birthday").flatpickr();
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
				var name = $('.name').val();
				var nip = $('.nip').val();
				var email = $('.email').val();
				var jobLevel = $('.job-level').val();
				var jobDesc = $('.job-desc').val();
				var birthDay = $('.birthday').val();
				var urlForm = '{{ route('add-employees') }}';
				if (name != null && nip != null && email != null && jobLevel != null && jobDesc != null) {
					$.ajax({
						url: urlForm,
						method: 'GET',
						_token: token,
						async: true,
						dataType: 'json',
						data: {
							nama: name,
							nip: nip,
							email: email,
							jabatan: jobLevel,
							unit_kerja: jobDesc,
							tanggal_lahir: birthDay,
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
				var name = $('.name').val();
				var nip = $('.nip').val();
				var email = $('.email').val();
				var jobLevel = $('.job-level').val();
				var jobDesc = $('.job-desc').val();
                var birthDay = $('.birthday').val();
				var urlForm = '{{ route('update-employees', ['id' => ':id']) }}';
				urlForm = urlForm.replace(':id', fetchFormId);
				if (name != null && nip != null && email != null && jobLevel != null && jobDesc != null) {
					$.ajax({
						url: urlForm,
						method: 'GET',
						_token: token,
						async: true,
						dataType: 'json',
						data: {
							nama: name,
							nip: nip,
							email: email,
							jabatan: jobLevel,
							unit_kerja: jobDesc,
							tanggal_lahir: birthDay,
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
				var urlForm = '{{ route('delete-employees', ['id' => ':id']) }}';
				urlForm = urlForm.replace(':id', fetchFormId);
				if (fetchFormId != null) {
					Swal.fire({
						title: 'Apakah Anda ingin menghapus Data Pegawai ini? Data Pegawai yang dihapus tidak bisa dikembalikan lagi.',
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
