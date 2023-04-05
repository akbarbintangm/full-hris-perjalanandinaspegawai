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
		<div class="container-fluid py-4">
			{{-- Content --}}
			<div class="row">
				<div class="col-xl">
					<button class="btn btn-default text-dark" data-bs-target="#modalShow" data-bs-toggle="modal" type="button"><i class="fa fa-plus"></i> Tambah Jadwal Dinas</button>
				</div>
			</div>
			<div class="row mt-4">
				<div class="col-xl">
					<div class="card vh-100 p-3">
						<div class="table-responsive">
							<button class="btn btn-primary text-light" data-bs-target="#modalShow" data-bs-toggle="modal" type="button"><i class="fa fa-plus"></i> Tambah Jadwal Dinas</button>
							<table class="align-items-center mb-0 table">
								<thead>
									<tr>
										<th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">No.
										</th>
										<th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Kota</th>
										<th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Tanggal</th>
										<th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center">Keterangan</th>
										<th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center">Status</th>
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
		<div class="modal-dialog modal-lg modal-dialog-centered" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modalShowLabel">
						Form Perdinasan :
						<b class="city-name"></b>
						{{-- <div class="spinner-border text-primary" role="status">
							<span class="visually-hidden">Loading...</span>
						</div> --}}
					</h5>
					<button aria-label="Close" class="btn-close" data-bs-dismiss="modal" type="button">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body">
					<form action="" enctype="multipart/form-data" method="POST">
						<div class="row">
							<label class="form-label">Nama Pegawai</label>
							<div class="col-lg">
								<div class="form-control-wrap">
									<select class="form-control staff-select" data-search="on" required></select>
								</div>
							</div>
						</div>
						<div class="row mt-2">
							<label class="form-label">Kota</label>
							<div class="col-lg">
								<div class="form-control-wrap">
									<select class="form-control first-city-select city-select" data-search="on" required></select>
								</div>
							</div>
							<div class="col-lg">
								<div class="form-control-wrap">
									<select class="form-control last-city-select city-select" data-search="on" required></select>
								</div>
							</div>
						</div>
						<div class="row mt-2">
							<label class="form-label">Tanggal</label>
							<div class="col-lg">
								<div class="form-control-wrap">
									<input class="form-control start-date-select" placeholder="Silahkan Pilih Tanggal Mulai" required type="text">
								</div>
							</div>
							<div class="col-lg">
								<div class="form-control-wrap">
									<input class="form-control end-date-select" placeholder="Silahkan Pilih Tanggal Berakhir" required type="text">
								</div>
							</div>
						</div>
						<div class="row mt-2">
							<label class="form-label">Keterangan</label>
							<div class="col-lg">
								<div class="form-control-wrap">
									<textarea class="form-control information" required rows="5"></textarea>
								</div>
							</div>
						</div>
						<div class="row mt-2 text-center">
							<div class="col-lg p-3 text-center">
								<h5 class="font-weight-bold text-dark">Total Hari PerDin</h5>
								<h3 class="text-info"><b class="service-long">0</b> <b>Hari</b></h3>
							</div>
							<div class="col-lg p-3 text-center">
								<h5 class="font-weight-bold text-dark">Jarak PerDin</h5>
								<h3 class="text-info"><b class="service-distance">0</b> <b>KM</b></h3>
							</div>
							<div class="col-lg p-3 text-center">
								<h5 class="font-weight-bold text-dark">Uang Saku PerDin</h5>
								<h3 class="text-info"><b>Rp.</b> <b class="service-money">0</b></h3>
							</div>
						</div>
					</form>
				</div>
				<div class="modal-footer">
					<button class="text-light btn bg-secondary" data-bs-dismiss="modal" type="button">Tutup</button>
					<button class="text-light btn bg-danger delete-data-modal disabled" disabled type="button">Hapus Data</button>
					<button class="text-light btn bg-primary save-data-modal" type="button">Simpan Data</button>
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
			return daysDiff;
		}

		function calcMoneyFromDiffandDistance(distance, daysDiff) {
			var moneySaved = 100000;
			if (distance <= 60) {
				return 0;
			} else {
				return daysDiff * moneySaved;
			}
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
						]
					});
				},
				error: function(data, xhr, status, error) {}
			});
		}

		function formatUser(user) {
			if (!user.id) {
				return user.text;
			}
			var $user = $('<span></span>');
			$user.text(user.text);
			$user.append('<br><small>' + user.dataAttr.latitude + '</small>');
			$user.append('<br><small>' + user.dataAttr.longitude + '</small>');
			return $user;
		}

		function formatUserSelection(user) {
			return user.text;
		}

		$(document).ready(function() {
			$.ajaxSetup({
				headers: {
					'csrftoken': '{{ csrf_token() }}'
				}
			});
			var token = '{{ Session::token() }}';
			reloadTable();
			$('.city-select').select2({
				theme: 'bootstrap-5',
				tags: true,
				placeholder: 'Pilih Kota',
				ajax: {
					url: '{{ route('city-perdinasan') }}',
					dataType: 'json',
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
				templateResult: formatUser,
				templateSelection: formatUserSelection
			});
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
						return {
							results: $.map(data, function(item) {
								return {
									text: item.text,
									id: item.id
								};
							})
						};
					},
					cache: true
				}
			});
			var dateStart = $(".start-date-select").flatpickr();
			var dateEnd = $(".end-date-select").flatpickr();
			$(".start-date-select").on('change', function() {
				var dateStart = $(".start-date-select").val();
				var dateEnd = $(".end-date-select").val();
				var firstCity = $(".first-city-select").val();
				var arrayFirstCity = firstCity.split('/');
				var locationStartLatitude = arrayFirstCity[1];
				var locationStartLongitude = arrayFirstCity[2];
				var lastCity = $(".last-city-select").val();
				var arraylastCity = lastCity.split('/');
				var locationLastLatitude = arraylastCity[1];
				var locationLastLongitude = arraylastCity[2];
				var calcDiffDates = calcDiffDate(dateStart, dateEnd);
				var getDistanceFromLatLonInKms = getDistanceFromLatLonInKm(locationStartLatitude, locationStartLongitude, locationLastLatitude, locationLastLongitude);
				$('.service-long').html(calcDiffDates);
				$('.service-distance').html(getDistanceFromLatLonInKms);
				$('.service-money').html(calcMoneyFromDiffandDistance(getDistanceFromLatLonInKms, calcDiffDates));
			});
			$(".end-date-select").on('change', function() {
				var dateStart = $(".start-date-select").val();
				var dateEnd = $(".end-date-select").val();
				var firstCity = $(".first-city-select").val();
				var arrayFirstCity = firstCity.split('/');
				var locationStartLatitude = arrayFirstCity[1];
				var locationStartLongitude = arrayFirstCity[2];
				var lastCity = $(".last-city-select").val();
				var arraylastCity = lastCity.split('/');
				var locationLastLatitude = arraylastCity[1];
				var locationLastLongitude = arraylastCity[2];
				var calcDiffDates = calcDiffDate(dateStart, dateEnd);
				var getDistanceFromLatLonInKms = getDistanceFromLatLonInKm(locationStartLatitude, locationStartLongitude, locationLastLatitude, locationLastLongitude);
				$('.service-long').html(calcDiffDates);
				$('.service-distance').html(getDistanceFromLatLonInKms);
				$('.service-money').html(calcMoneyFromDiffandDistance(getDistanceFromLatLonInKms, calcDiffDates));
			});
			$(".first-city-select").on('change', function() {
				var dateStart = $(".start-date-select").val();
				var dateEnd = $(".end-date-select").val();
				var firstCity = $(".first-city-select").val();
				var arrayFirstCity = firstCity.split('/');
				var locationStartLatitude = arrayFirstCity[1];
				var locationStartLongitude = arrayFirstCity[2];
				var lastCity = $(".last-city-select").val();
				var arraylastCity = lastCity.split('/');
				var locationLastLatitude = arraylastCity[1];
				var locationLastLongitude = arraylastCity[2];
				var calcDiffDates = calcDiffDate(dateStart, dateEnd);
				var getDistanceFromLatLonInKms = getDistanceFromLatLonInKm(locationStartLatitude, locationStartLongitude, locationLastLatitude, locationLastLongitude);
				$('.service-long').html(calcDiffDates);
				$('.service-distance').html(getDistanceFromLatLonInKms);
				$('.service-money').html(calcMoneyFromDiffandDistance(getDistanceFromLatLonInKms, calcDiffDates));
			});
			$(".last-city-select").on('change', function() {
				var dateStart = $(".start-date-select").val();
				var dateEnd = $(".end-date-select").val();
				var firstCity = $(".first-city-select").val();
				var arrayFirstCity = firstCity.split('/');
				var locationStartLatitude = arrayFirstCity[1];
				var locationStartLongitude = arrayFirstCity[2];
				var lastCity = $(".last-city-select").val();
				var arraylastCity = lastCity.split('/');
				var locationLastLatitude = arraylastCity[1];
				var locationLastLongitude = arraylastCity[2];
				var calcDiffDates = calcDiffDate(dateStart, dateEnd);
				var getDistanceFromLatLonInKms = getDistanceFromLatLonInKm(locationStartLatitude, locationStartLongitude, locationLastLatitude, locationLastLongitude);
				$('.service-long').html(calcDiffDates);
				$('.service-distance').html(getDistanceFromLatLonInKms);
				$('.service-money').html(calcMoneyFromDiffandDistance(getDistanceFromLatLonInKms, calcDiffDates));
			});
            $('.save-data-modal').on('click', function(e) {
                e.preventDefault();
                var userStaffId = $(".staff-select").val();
                var dateStart = $(".start-date-select").val();
                var dateEnd = $(".end-date-select").val();
                var firstCity = $(".first-city-select").val();
                var arrayFirstCity = firstCity.split('/');
                var locationStartLatitudeId = arrayFirstCity[0];
                var lastCity = $(".last-city-select").val();
                var arraylastCity = lastCity.split('/');
                var locationLastLatitudeId = arraylastCity[0];
                var serviceLong = $('.service-long').html();
                var serviceDistance = $('.service-distance').html();
                var serviceMoney = $('.service-money').html();
                $.ajax({
                    url: '{{ route('add-perdinasan') }}',
                    method: 'POST',
                    _token: token,
                    async: true,
                    dataType: 'json',
                    data: {
                        user_id: userStaffId,
                        date_start: dateStart,
                        date_end: dateEnd,
                        first_city_id: arrayFirstCity,
                        last_city_id: arrayLastCity,
                        service_long: serviceLong,
                        service_distance: serviceDistance,
                        service_money: serviceMoney,
                    },
                    beforeSend: function() {
                        $('.spinner').addClass('show').removeClass('hide');
                    },
                    success: function(data) {
                        $('.spinner').removeClass('show').addClass('hide');
                        $('.button-close-modal').trigger('click');
                        reloadTable();
                        resetForm();
                        Swal.fire({
                            position: 'top-end',
                            icon: 'success',
                            title: 'Tambah Data Berhasil',
                            showConfirmButton: false,
                            timer: 3000,
                            toast: true
                        });
                    },
                    error: function(data, xhr, status, error) {}
                });
            });
		});
	</script>
@endsection
