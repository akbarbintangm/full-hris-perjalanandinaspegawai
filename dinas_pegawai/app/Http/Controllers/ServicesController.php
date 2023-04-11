<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\View;
use GuzzleHttp\Client;

class ServicesController extends Controller
{
    public function idp() {
        $this->idp = Session::get('id');
        return $this->idp;
    }

    public function index()
    {
        if (Session::has('token')) {
        } else {
            return redirect()->route('auth-login')->with(['warning' => 'Anda harus Login terlebih dahulu.']);
        }
        return view('services');
    }

    public function count_perdinasan(Request $request)
    {
        $response = Http::get($this->servicesEndPoint.'?limit=100000&sort=id&order=desc');
        $data = json_decode($response->getBody(), true);
        $dataServices = count($data['data']);
        return json_encode(['code' => 1, 'count' => $dataServices]);
    }

    public function all_perdinasan(Request $request)
    {
        $response = Http::get($this->servicesEndPoint.'?limit=100000&sort=id&order=desc');
        $data = json_decode($response->getBody(), true);
        $dataServices = $data['data'];
        $arrayService = [];
        $arrayService = array_fill_keys(array_keys($arrayService), 0);
        foreach($dataServices as $key => $dataService) {
            $dataServiceArray['id'] = $dataService['id'];
            $dataServiceArray['created_at'] = $dataService['created_at'];
            $dataServiceArray['created_by_nama'] = $dataService['created_by_nama'];
            $cityFromAndTo = $dataService['lokasi_asal'] . ' -> ' . $dataService['lokasi_tujuan'];
            $dateFromAndTo = date('l, Y-m-d', strtotime($dataService['tanggal_berangkat'])) . ' -> ' . date('l, Y-m-d', strtotime($dataService['tanggal_pulang']));
            $viewStatus = View::make('components.trx.services.status', $dataServiceArray);
            $createdAt = View::make('components.trx.services.created', $dataServiceArray);
            // $viewAction = View::make('components.trx.services.view-action', $dataServiceArray);
            // $editAction = View::make('components.trx.services.edit-action', $dataServiceArray);
            // $deleteAction = View::make('components.trx.services.delete-action', $dataServiceArray);
            $action = View::make('components.trx.services.action', $dataServiceArray);
            $arrayService[] = [
                'index' => $key+1,
                'kota' => $cityFromAndTo,
                'tanggal' => $dateFromAndTo,
                'keterangan' => $dataService['maksud'],
                'status' => "$viewStatus",
                'created_at' => "$createdAt",
                // 'lihat' => "$viewAction",
                // 'edit' => "$editAction",
                // 'hapus' => "$deleteAction",
                'aksi' => "$action",
                'code' => 1,
            ];
        }
        return json_encode($arrayService);
    }

    public function city_perdinasan(Request $request)
    {
        $term = trim($request->term);
        $response = Http::get($this->locationEndPoint.'?limit=10000&keyword='.$term);
        $data = json_decode($response->getBody(), true);
        $dataLocations = $data['data'];
        $arrayLocation = [];
        $arrayLocation = array_fill_keys(array_keys($arrayLocation), 0);
        foreach($dataLocations as $key => $dataLocation) {
            $arrayLocation[] = [
                'index' => $key+1,
                'id' => $dataLocation['id'],
                'kota' => $dataLocation['nama'],
                'longitude' => $dataLocation['lon'],
                'latitude' => $dataLocation['lat'],
                'code' => 1,
            ];
        }
        $formatted_tags = [];
        foreach ($arrayLocation as $arrayLocations) {
            $formatted_tags[] = ['id' => $arrayLocations['id'], 'text' => $arrayLocations['kota'], 'longitude' => $arrayLocations['longitude'], 'latitude' => $arrayLocations['latitude']];
        }
        return response()->json($formatted_tags);
    }

    public function staff_perdinasan(Request $request)
    {
        $term = trim($request->term);
        $response = Http::get($this->staffEndPoint.'?limit=10000&keyword='.$term);
        $data = json_decode($response->getBody(), true);
        $dataStaffs = $data['data'];
        $arrayStaff = [];
        $arrayStaff = array_fill_keys(array_keys($arrayStaff), 0);
        foreach($dataStaffs as $key => $dataStaff) {
            $arrayStaff[] = [
                'index' => $key+1,
                'id' => $dataStaff['nrp'],
                'nama' => $dataStaff['nama'],
                'code' => 1,
            ];
        }
        $formatted_tags = [];
        foreach ($arrayStaff as $arrayStaffs) {
            $formatted_tags[] = ['id' => $arrayStaffs['id'], 'text' => $arrayStaffs['nama']];
        }
        return response()->json($formatted_tags);
    }

    public function add_perdinasan(Request $request)
    {
        if ($request['user_id'] != null && $request['date_start'] != null && $request['date_end'] != null && $request['first_city_id'] != null && $request['last_city_id'] != null && $request['service_long'] != null && $request['service_distance'] != null && $request['service_money'] != null && $request['information'] != null) {
            $client = new Client();
            $response = $client->request('POST', 'http://libra.akhdani.net:54125/api/trx/perdin/', [
                'form_params' => [
                    'nrp' => $request['user_id'],
                    'lokasi_id_asal' => $request['first_city_id'],
                    'lokasi_id_tujuan' => $request['last_city_id'],
                    'jarak' => $request['service_distance'],
                    'tanggal_berangkat' => $request['date_start'],
                    'tanggal_pulang' => $request['date_end'],
                    'lama_hari' => $request['service_long'],
                    'maksud' => $request['information'],
                    'uang_saku' => $request['service_money'],
                    'created_by_user_id' => ServicesController::idp(),
                ],
            ]);
            $responseReply = json_decode($response->getBody(), true);
            if ($responseReply) {
                return json_encode(['code' => 1, 'message' => 'Form Perijinan berhasil disimpan!']);
            } else {
                return json_encode(['code' => 0, 'message' => 'Form Perijinan gagal disimpan!']);
            }
        } else {
            return json_encode(['code' => 2, 'message' => 'Form Perijinan tidak boleh kosong!']);
        }
    }

    public function fetch_perdinasan(Request $request, $id)
    {
        $response = Http::get($this->servicesFormEndPoint.'/'.$id);
        $data = json_decode($response->getBody(), true);
        $responseFirstCity = Http::get($this->locationFromEndPoint.'/'.$data['lokasi_id_asal']);
        $dataFirstCity = json_decode($responseFirstCity->getBody(), true);
        $dataLocationFirstCity = $dataFirstCity;
        $responseLastCity = Http::get($this->locationFromEndPoint.'/'.$data['lokasi_id_tujuan']);
        $dataLastCity = json_decode($responseLastCity->getBody(), true);
        $dataLocationLastCity = $dataLastCity;
        $arrayStaffById = [
            'code' => 1,
            'id' => $data['id'],
            'id_staff' => $data['nrp'],
            'staff' => $data['nama_pegawai'],
            'start_date' => $data['tanggal_berangkat'],
            'end_date' => $data['tanggal_pulang'],
            'id_first_city' => $data['lokasi_id_asal'].'/'.$dataLocationFirstCity['lat'].'/'.$dataLocationFirstCity['lon'],
            'first_city' => $data['lokasi_asal'],
            'id_last_city' => $data['lokasi_id_tujuan'].'/'.$dataLocationLastCity['lat'].'/'.$dataLocationLastCity['lon'],
            'last_city' => $data['lokasi_tujuan'],
            'service_long' => $data['lama_hari'],
            'service_distance' => $data['jarak'],
            'service_money' => $data['uang_saku'],
            'information' => $data['maksud'],
        ];
        return json_encode($arrayStaffById);
    }

    public function update_perdinasan(Request $request, $id)
    {
        if ($request['user_id'] != null && $request['date_start'] != null && $request['date_end'] != null && $request['first_city_id'] != null && $request['last_city_id'] != null && $request['service_long'] != null && $request['service_distance'] != null && $request['service_money'] != null && $request['information'] != null) {
            $client = new Client();
            $response = $client->request('PUT', 'http://libra.akhdani.net:54125/api/trx/perdin/'.$id, [
                'form_params' => [
                    'nrp' => $request['user_id'],
                    'lokasi_id_asal' => $request['first_city_id'],
                    'lokasi_id_tujuan' => $request['last_city_id'],
                    'jarak' => $request['service_distance'],
                    'tanggal_berangkat' => $request['date_start'],
                    'tanggal_pulang' => $request['date_end'],
                    'lama_hari' => $request['service_long'],
                    'maksud' => $request['information'],
                    'uang_saku' => $request['service_money'],
                    'created_by_user_id' => ServicesController::idp(),
                ],
            ]);
            $responseReply = json_decode($response->getBody(), true);
            if ($responseReply) {
                return json_encode(['code' => 1, 'message' => 'Form Perijinan berhasil diupdate!']);
            } else {
                return json_encode(['code' => 0, 'message' => 'Form Perijinan gagal diupdate!']);
            }
        } else {
            return json_encode(['code' => 2, 'message' => 'Form Perijinan tidak boleh kosong!']);
        }
    }

    public function delete_perdinasan(Request $request, $id)
    {
        $client = new Client();
        $response = $client->request('DELETE', 'http://libra.akhdani.net:54125/api/trx/perdin/'.$id);
        $responseReply = json_decode($response->getBody(), true);
        if ($responseReply) {
            return json_encode(['code' => 1, 'message' => 'Form Perijinan berhasil dihapus!']);
        } else {
            return json_encode(['code' => 0, 'message' => 'Form Perijinan gagal dihapus!']);
        }
    }
}
