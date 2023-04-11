@extends('layouts.app')

@section('title-page')
	Jadwal Dinas
@endsection

@section('dinas-link')
	active
@endsection

@section('meta-link')
	<link href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap4.min.css" rel="stylesheet">
	<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
	<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
	<link href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" rel="stylesheet">
@endsection

@section('body')
	<div class="min-height-300 bg-primary position-absolute w-100"></div>
	@include('layouts.sidebar')
	<main class="main-content {{-- position-relative --}} border-radius-lg">
		{{-- Navbar --}}
		@include('layouts.navbar')
		{{-- End Navbar --}}
		<div class="container-fluid">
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
										<p class="text-uppercase font-weight-bold mb-0 text-sm">Total Dinas</p>
										<h5 class="font-weight-bolder count-total-dinas">
											0
										</h5>
										{{-- <p class="mb-0">
                                            <span class="text-success font-weight-bolder text-sm">+55%</span> since yesterday
                                        </p> --}}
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
					<div class="card vh-100 p-3">
						<div class="table-responsive">
							<button class="btn btn-primary text-light add-data" data-bs-target="#modalShow" data-bs-toggle="modal" data-type="add" type="button"><i class="fa fa-plus"></i> Tambah Jadwal Dinas</button>
							<table class="align-items-center mb-0 table">
								<thead>
									<tr>
										<th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">No.
										</th>
										<th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Kota</th>
										<th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Tanggal</th>
										<th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Keterangan</th>
										<th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Status</th>
										<th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Dibuat Oleh &amp; Tanggal</th>
										<th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Aksi</th>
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
	<div aria-hidden="true" aria-labelledby="modalShowLabel" class="modal fade" id="modalShow" role="dialog">
		<div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modalShowLabel">
						Form Perdinasan
					</h5>
					<button aria-label="Close" class="btn-close button-close-modal" data-bs-dismiss="modal" type="button">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body">
					<div class="row">
						<div class="col-lg old-data" data-id="0">
							<label class="form-label h-5">Data Lama</label>
							<div class="row">
								<label class="form-label">Nama Pegawai</label>
								<div class="col-lg mt-1">
									<div class="form-control-wrap">
										<input class="form-control old-staff-select" readonly type="text">
									</div>
								</div>
							</div>
							<div class="row mt-2">
								<label class="form-label">Kota</label>
								<div class="col-lg mt-1">
									<div class="form-control-wrap">
										<input class="form-control old-first-city-select" readonly type="text">
									</div>
								</div>
								<div class="col-lg mt-1">
									<div class="form-control-wrap">
										<input class="form-control old-last-city-select" readonly type="text">
									</div>
								</div>
							</div>
							<div class="row mt-2">
								<label class="form-label">Tanggal</label>
								<div class="col-lg mt-1">
									<div class="form-control-wrap">
										<input class="form-control old-start-date-select" readonly type="text">
									</div>
								</div>
								<div class="col-lg mt-1">
									<div class="form-control-wrap">
										<input class="form-control old-end-date-select" readonly type="text">
									</div>
								</div>
							</div>
							<div class="row mt-2">
								<label class="form-label">Keterangan</label>
								<div class="col-lg mt-1">
									<div class="form-control-wrap">
										<textarea class="form-control old-information" readonly rows="5"></textarea>
									</div>
								</div>
							</div>
							<div class="row mt-2 text-center">
								<div class="col-lg mt-1 p-3 text-center">
									<h5 class="font-weight-bold text-dark">Total Hari PerDin</h5>
									<h3 class="text-dark"><b class="old-service-long">0</b> <b>Hari</b></h3>
								</div>
								<div class="col-lg mt-1 p-3 text-center">
									<h5 class="font-weight-bold text-dark">Jarak Tempuh PerDin</h5>
									<h3 class="text-dark"><b class="old-service-distance">0</b> <b>KM</b></h3>
								</div>
								<div class="col-lg mt-1 p-3 text-center">
									<h5 class="font-weight-bold text-dark">Uang Saku PerDin</h5>
									<h3 class="text-dark"><b>Rp.</b> <b class="old-service-money">0</b></h3>
								</div>
							</div>
						</div>
						<div class="col-lg add-or-edit-data">
							<label class="form-label h-5">Data Baru</label>
							<div class="row">
								<label class="form-label">Nama Pegawai</label>
								<div class="col-lg mt-1">
									<div class="form-control-wrap">
										<select class="form-control staff-select" data-search="on" required></select>
									</div>
								</div>
							</div>
							<div class="row mt-2">
								<label class="form-label">Kota</label>
								<div class="col-lg mt-1">
									<div class="form-control-wrap">
										<select class="form-control first-city-select city-select" data-search="on" required></select>
									</div>
								</div>
								<div class="col-lg mt-1">
									<div class="form-control-wrap">
										<select class="form-control last-city-select city-select" data-search="on" required></select>
									</div>
								</div>
							</div>
							<div class="row mt-2">
								<label class="form-label">Tanggal</label>
								<div class="col-lg mt-1">
									<div class="form-control-wrap">
										<input class="form-control start-date-select" placeholder="Silahkan Pilih Tanggal Mulai" required type="text">
									</div>
								</div>
								<div class="col-lg mt-1">
									<div class="form-control-wrap">
										<input class="form-control end-date-select" placeholder="Silahkan Pilih Tanggal Berakhir" required type="text">
									</div>
								</div>
							</div>
							<div class="row mt-2">
								<label class="form-label">Keterangan</label>
								<div class="col-lg mt-1">
									<div class="form-control-wrap">
										<textarea class="form-control information" required rows="5"></textarea>
									</div>
								</div>
							</div>
							<div class="row mt-2 text-center">
								<div class="col-lg mt-1 p-3 text-center">
									<h5 class="font-weight-bold text-dark">Total Hari PerDin</h5>
									<h3 class="text-info"><b class="service-long">0</b> <b>Hari</b></h3>
								</div>
								<div class="col-lg mt-1 p-3 text-center">
									<h5 class="font-weight-bold text-dark">Jarak Tempuh PerDin</h5>
									<h3 class="text-info"><b class="service-distance">0</b> <b>KM</b></h3>
								</div>
								<div class="col-lg mt-1 p-3 text-center">
									<h5 class="font-weight-bold text-dark">Uang Saku PerDin</h5>
									<h3 class="text-info"><b>Rp.</b> <b class="service-money">0</b></h3>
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
	<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
	<script>
		function resetForm() {
			$(".staff-select").val(null).trigger("change");
			$(".start-date-select").val(null);
			$(".end-date-select").val(null);
			$(".first-city-select").val(null).trigger("change");
			$(".last-city-select").val(null).trigger("change");
			$('.service-long').html(0);
			$('.service-distance').html(0);
			$('.service-money').html(0);
			$('.information').val(null);
			$(".old-staff-select").val(null);
			$(".old-start-date-select").val(null);
			$(".old-end-date-select").val(null);
			$(".old-first-city-select").val(null);
			$(".old-last-city-select").val(null);
			$('.old-service-long').html(0);
			$('.old-service-distance').html(0);
			$('.old-service-money').html(0);
			$('.old-information').val(null);
			$('.old-data').data('id', 0);
		}

		function deg2rad(deg) {
			return deg * (Math.PI / 180);
		}

		function getDistanceFromLatLonInKm(lat1, lon1, lat2, lon2) {
			const earthRadius = 6371;
			const dLat = deg2rad(lat2 - lat1);
			const dLon = deg2rad(lon2 - lon1);
			const a =
				Math.sin(dLat / 2) * Math.sin(dLat / 2) +
				Math.cos(deg2rad(lat1)) * Math.cos(deg2rad(lat2)) *
				Math.sin(dLon / 2) * Math.sin(dLon / 2);
			const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
			const distance = parseFloat(earthRadius * c) || 0;
			return distance.toFixed(2);
		}

		function calcDiffDate(startDate, endDate) {
			var startDateVal = new Date(startDate);
			var endDateVal = new Date(endDate);
			if (startDate == null) {
				startDateVal = '{{ date('Y-m-d', strtotime(now())) }}'
			}
			if (endDate == null) {
				endDateVal = '{{ date('Y-m-d', strtotime(now())) }}'
			}
			var timeDiff = endDateVal.getTime() - startDateVal.getTime();
			var daysDiff = Math.round(timeDiff / (1000 * 60 * 60 * 24));
			return daysDiff + 1;
		}

		function calcMoneyFromDiffandDistance(distance, daysDiff) {
			var moneySaved = 100000;
			if (distance <= 60) {
				return 0;
			} else {
				return daysDiff * moneySaved;
			}
		}

		function reloadCount() {
			$.ajaxSetup({
				headers: {
					'csrftoken': '{{ csrf_token() }}'
				}
			});
			var token = '{{ Session::token() }}';
			$.ajax({
				url: '{{ route('count-perdinasan') }}',
				method: 'GET',
				_token: token,
				async: true,
				dataType: 'json',
				beforeSend: function() {
					$('.count-total-dinas').html(0);
				},
				success: function(data) {
					if (data.code == 1) {
						$('.count-total-dinas').html(data.count);
					} else {
						$('.count-total-dinas').html(0);
					}
				},
				error: function(data, xhr, status, error) {
					errorMessageToast();
					$('.spinner').removeClass('show').addClass('hide');
				}
			});
		}

		function reloadFormView(ids) {
			$.ajaxSetup({
				headers: {
					'csrftoken': '{{ csrf_token() }}'
				}
			});
			var token = '{{ Session::token() }}';
			var urlGet = '{{ route('fetch-perdinasan', ['id' => ':id']) }}';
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
						$(".old-staff-select").val(data.staff);
						$(".old-start-date-select").val(data.start_date);
						$(".old-end-date-select").val(data.end_date);
						$(".old-first-city-select").val(data.first_city);
						$(".old-last-city-select").val(data.last_city);
						$('.old-service-long').html(data.service_long);
						$('.old-service-distance').html(data.service_distance);
						$('.old-service-money').html(data.service_money);
						$('.old-information').val(data.information);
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
			var urlGet = '{{ route('fetch-perdinasan', ['id' => ':id']) }}';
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
						var optionStaff = $("<option selected></option>").val(data.id_staff).text(data.staff);
						var optionFirstCity = $("<option selected></option>").val(data.id_first_city).text(data.first_city);
						var optionLastCity = $("<option selected></option>").val(data.id_last_city).text(data.last_city);
						$(".staff-select").append(optionStaff).trigger("change");
						$(".start-date-select").val(data.start_date);
						$(".end-date-select").val(data.end_date);
						$(".first-city-select").append(optionFirstCity).trigger("change");
						$(".last-city-select").append(optionLastCity).trigger("change");
						$('.service-long').html(data.service_long);
						$('.service-distance').html(data.service_distance);
						$('.service-money').html(data.service_money);
						$('.information').val(data.information);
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

		function reloadTable() {
			$.ajaxSetup({
				headers: {
					'csrftoken': '{{ csrf_token() }}'
				}
			});
			var token = '{{ Session::token() }}';
			$.ajax({
				url: '{{ route('all-perdinasan') }}',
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
								data: 'kota',
								name: 'kota',
								orderable: true,
								searchable: true
							},
							{
								data: 'tanggal',
								name: 'tanggal',
								orderable: true,
								searchable: true
							},
							{
								data: 'keterangan',
								name: 'keterangan',
								orderable: true,
								searchable: true
							},
							{
								data: 'status',
								name: 'status',
								orderable: true,
								searchable: true
							},
							{
								data: 'created_at',
								name: 'created_at',
								orderable: false,
								searchable: false
							},
							{
								data: 'aksi',
								name: 'aksi',
								orderable: false,
								searchable: false
							},
							/* {
								data: 'lihat',
								name: 'lihat',
								orderable: false,
								searchable: false
							},
							{
								data: 'edit',
								name: 'edit',
								orderable: false,
								searchable: false
							},
							{
								data: 'hapus',
								name: 'hapus',
								orderable: false,
								searchable: false
							}, */
						]
					});
				},
				error: function(data, xhr, status, error) {
					errorMessageToast();
					$('.spinner').removeClass('show').addClass('hide');
				}
			});
		}

		function actionInput() {
			var dateStart = $(".start-date-select");
			var dateEnd = $(".end-date-select");
			var firstCity = $(".first-city-select");
			var lastCity = $(".last-city-select");
			var informationArea = $(".information");
			var staffSelect = $(".staff-select");
			var fetchFormId = $('.old-data').data('id');
			var serviceDistance = $('.service-distance');
			var serviceLong = $('.service-long');
			var serviceMoney = $('.service-money');
			if (staffSelect.val() != null) {
				staffSelect.removeClass('is-invalid');
			} else {
				staffSelect.addClass('is-invalid');
			}
			if (informationArea.val() != null) {
				informationArea.removeClass('is-invalid');
			} else {
				informationArea.addClass('is-invalid');
			}
			if (dateStart.val() != null) {
				dateStart.removeClass('is-invalid');
			} else {
				dateStart.addClass('is-invalid');
				serviceLong.html(0);
			}
			if (dateEnd.val() != null) {
				dateEnd.removeClass('is-invalid');
			} else {
				dateEnd.addClass('is-invalid');
				serviceLong.html(0);
			}
			if (firstCity.val() != null) {
				var arrayFirstCity = firstCity.val().split('/');
				var locationStartLatitude = arrayFirstCity[1];
				var locationStartLongitude = arrayFirstCity[2];
				firstCity.removeClass('is-invalid');
			}
			if (lastCity.val() != null) {
				var arrayLastCity = lastCity.val().split('/');
				var locationLastLatitude = arrayLastCity[1];
				var locationLastLongitude = arrayLastCity[2];
				lastCity.removeClass('is-invalid');
			}
			firstCity.on('change', function() {
				if (lastCity.val() == firstCity.val()) {
					firstCity.addClass('is-invalid');
					lastCity.addClass('is-invalid');
				} else {
					if (fetchFormId == 0 || fetchFormId == undefined || fetchFormId == null) {
						if (lastCity.val() == null) {
							lastCity.addClass('is-invalid');
						} else {
							lastCity.removeClass('is-invalid');
						}
					} else {
						if (serviceDistance.html() != null) {
							lastCity.removeClass('is-invalid');
						} else {
							lastCity.addClass('is-invalid');
						}
					}
				}
			});
			lastCity.on('change', function() {
				if (lastCity.val() == firstCity.val()) {
					firstCity.addClass('is-invalid');
					lastCity.addClass('is-invalid');
				} else {
					if (fetchFormId == 0 || fetchFormId == undefined || fetchFormId == null) {
						if (firstCity.val() == null) {
							firstCity.addClass('is-invalid');
						} else {
							firstCity.removeClass('is-invalid');
						}
					} else {
						if (serviceDistance.html() != null) {
							firstCity.removeClass('is-invalid');
						} else {
							firstCity.addClass('is-invalid');
						}
					}
				}
			});
			var calcDiffDates = calcDiffDate(dateStart.val(), dateEnd.val());
			var getDistanceFromLatLonInKms = getDistanceFromLatLonInKm(locationStartLatitude, locationStartLongitude, locationLastLatitude, locationLastLongitude);
			if (dateEnd.val() < dateStart.val()) {
				serviceLong.html(0).addClass('text-danger').removeClass('text-info');
				dateStart.addClass('is-invalid');
				dateEnd.addClass('is-invalid');
				$('.save-data-modal').attr('disabled', 'disabled');
				$('.update-data-modal').attr('disabled', 'disabled');
			} else {
				serviceLong.html(calcDiffDates).addClass('text-info').removeClass('text-danger');
				dateStart.removeClass('is-invalid');
				dateEnd.removeClass('is-invalid');
				$('.save-data-modal').removeAttr('disabled', 'disabled');
				$('.update-data-modal').removeAttr('disabled', 'disabled');
			}
			serviceDistance.html(getDistanceFromLatLonInKms);
			serviceMoney.html(calcMoneyFromDiffandDistance(getDistanceFromLatLonInKms, calcDiffDates));
		}

		function reloadCitySelect() {
			$('.city-select').select2({
				dropdownParent: $('.modal'),
				theme: 'bootstrap-5',
				placeholder: 'Pilih Kota',
				tags: true,
				ajax: {
					url: '{{ route('city-perdinasan') }}',
					dataType: 'json',
					data: function(params) {
						return {
							term: params.term
						};
					},
					processResults: function(data) {
						var options = [];
						$.each(data, function(index, item) {
							options.push({
								id: item.id + '/' + item.latitude + '/' + item.longitude,
								text: item.text,
								latitude: item.latitude,
								longitude: item.longitude,
								dataAttr: {
									latitude: item.latitude,
									longitude: item.longitude
								}
							});
						});
						return {
							results: options
						};
					},
					cache: true
				},
			});
		}

		function reloadStaffSelect() {
			$('.staff-select').select2({
				dropdownParent: $('.modal'),
				placeholder: 'Pilih Pegawai',
				theme: 'bootstrap-5',
				tags: true,
				ajax: {
					url: '{{ route('staff-perdinasan') }}',
					method: 'GET',
					dataType: 'json',
					data: function(params) {
						return {
							term: params.term
						};
					},
					processResults: function(data) {
						var options = [];
						$.each(data, function(index, item) {
							options.push({
								id: item.id,
								text: item.text,
							});
						});
						return {
							results: options
						};
					},
					cache: true
				},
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
			reloadStaffSelect();
			reloadCitySelect();
			var dateStart = $(".start-date-select").flatpickr();
			var dateEnd = $(".end-date-select").flatpickr();
			$(".staff-select").on('change', function() {
				actionInput();
			});
			$(".start-date-select").on('change', function() {
				actionInput();
			});
			$(".end-date-select").on('change', function() {
				actionInput();
			});
			$(".first-city-select").on('change', function() {
				actionInput();
			});
			$(".last-city-select").on('change', function() {
				actionInput();
			});
			$(".information").on('keyup', function() {
				actionInput();
			});
			$(document).on('click', '.view-data', function(e) {
				e.preventDefault();
				var id = $(this).data('id');
				$('.old-data').show();
				$('.old-data').attr('data-id', id);
				$('.add-or-edit-data').hide();
				$('.modal-dialog');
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
				$('.modal-dialog');
				$('.save-data-modal').hide();
				$('.update-data-modal').show();
				$('.reset-data-modal').show();
				resetForm();
				reloadEditView(id);
				// actionInput();
			});
			$(document).on('click', '.add-data', function(e) {
				e.preventDefault();
				$('.old-data').hide().removeAttr('data-id');
				$('.add-or-edit-data').show();
				$('.modal-dialog');
				$('.save-data-modal').show();
				$('.update-data-modal').hide();
				$('.reset-data-modal').hide();
				resetForm();
				actionInput();
			});
			$(document).on('click', '.save-data-modal', function(e) {
				e.preventDefault();
				var userStaffId = $(".staff-select").val();
				var dateStart = $(".start-date-select").val();
				var dateEnd = $(".end-date-select").val();
				var firstCity = $(".first-city-select").val();
				if (firstCity != null) {
					var arrayFirstCity = firstCity.split('/');
					var locationStartId = arrayFirstCity[0];
				} else {
					var locationStartId = null;
				}
				var lastCity = $(".last-city-select").val();
				if (lastCity != null) {
					var arrayLastCity = lastCity.split('/');
					var locationLastId = arrayLastCity[0];
				} else {
					var locationLastId = null;
				}
				var serviceLong = $('.service-long').html();
				var serviceDistance = $('.service-distance').html();
				var serviceMoney = $('.service-money').html();
				var informations = $('.information').val();
				var urlForm = '{{ route('add-perdinasan') }}';
				if (userStaffId != null && dateStart != null && dateEnd != null && arrayFirstCity != null && arrayLastCity != null && serviceLong != null && serviceDistance != null && serviceMoney != null && informations != null) {
					$.ajax({
						url: urlForm,
						method: 'GET',
						_token: token,
						async: true,
						dataType: 'json',
						data: {
							user_id: userStaffId,
							date_start: dateStart,
							date_end: dateEnd,
							first_city_id: locationStartId,
							last_city_id: locationLastId,
							service_long: serviceLong,
							service_distance: serviceDistance,
							service_money: serviceMoney,
							information: informations,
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
				var userStaffId = $(".staff-select").val();
				var dateStart = $(".start-date-select").val();
				var dateEnd = $(".end-date-select").val();
				var firstCity = $(".first-city-select").val();
				if (firstCity != null) {
					var arrayFirstCity = firstCity.split('/');
					var locationStartId = arrayFirstCity[0];
				} else {
					var locationStartId = null;
				}
				var lastCity = $(".last-city-select").val();
				if (lastCity != null) {
					var arrayLastCity = lastCity.split('/');
					var locationLastId = arrayLastCity[0];
				} else {
					var locationLastId = null;
				}
				var serviceLong = $('.service-long').html();
				var serviceDistance = $('.service-distance').html();
				var serviceMoney = $('.service-money').html();
				var informations = $('.information').val();
				var urlForm = '{{ route('update-perdinasan', ['id' => ':id']) }}';
				urlForm = urlForm.replace(':id', fetchFormId);
				if (fetchFormId != null && userStaffId != null && dateStart != null && dateEnd != null && arrayFirstCity != null && arrayLastCity != null && serviceLong != null && serviceDistance != null && serviceMoney != null && informations != null) {
					$.ajax({
						url: urlForm,
						method: 'GET',
						_token: token,
						async: true,
						dataType: 'json',
						data: {
							user_id: userStaffId,
							date_start: dateStart,
							date_end: dateEnd,
							first_city_id: locationStartId,
							last_city_id: locationLastId,
							service_long: serviceLong,
							service_distance: serviceDistance,
							service_money: serviceMoney,
							information: informations,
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
				var urlForm = '{{ route('delete-perdinasan', ['id' => ':id']) }}';
				urlForm = urlForm.replace(':id', fetchFormId);
				if (fetchFormId != null) {
					Swal.fire({
						title: 'Apakah Anda ingin menghapus Data Perdinasan ini? Data Dinas yang dihapus tidak bisa dikembalikan lagi.',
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
