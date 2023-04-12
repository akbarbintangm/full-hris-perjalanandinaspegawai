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

class MasterLocationController extends Controller
{
    public function idp() {
        $this->idp = Session::get('id');
        return $this->idp;
    }

    public function tokens() {
        $this->tokens = Session::get('token');
        return $this->tokens;
    }

    public function index()
    {
        if (Session::has('token')) {
        } else {
            return redirect()->route('auth-login')->with(['warning' => 'Anda harus Login terlebih dahulu.']);
        }
        return view('locations');
    }

    public function count_location(Request $request)
    {
        $response = Http::get($this->locationEndPoint.'?limit=100000&sort=id&order=desc');
        $data = json_decode($response->getBody(), true);
        $dataLocation = count($data['data']);
        return json_encode(['code' => 1, 'count' => $dataLocation]);
    }

    public function all_location(Request $request)
    {
        $response = Http::get($this->locationEndPoint.'?limit=100000&sort=id&order=desc');
        $data = json_decode($response->getBody(), true);
        $dataLocations = $data['data'];
        $arrayLocation = [];
        $arrayLocation = array_fill_keys(array_keys($arrayLocation), 0);
        foreach($dataLocations as $key => $dataLocation) {
            $dataLocationArray['id'] = $dataLocation['id'];
            if ($dataLocation['negara'] != null || $dataLocation['negara'] == 'Indonesia' || $dataLocation['negara'] == 'indonesia') {
                $dataLocationArray['luar_negri'] = 'Tidak';
            } elseif ($dataLocation['negara'] == null || $dataLocation['negara'] == '') {
                $dataLocationArray['luar_negri'] = 'Ya';
            } else {
                $dataLocationArray['luar_negri'] = 'Ya';
            }
            $buttonAction = View::make('components.master.location.action', $dataLocationArray);
            $arrayLocation[] = [
                'index' => $key+1,
                'nama' => $dataLocation['nama'],
                'provinsi' => $dataLocation['provinsi'],
                'pulau' => $dataLocation['pulau'],
                'luar_negri' => $dataLocationArray['luar_negri'],
                'latitude' => $dataLocation['lat'],
                'longitude' => $dataLocation['lon'],
                'aksi' => "$buttonAction",
                'code' => 1,
            ];
        }
        return json_encode($arrayLocation);
    }

    public function add_location(Request $request)
    {
        if ($request['nama_kota'] != null && $request['kab_kota'] != null && $request['provinsi'] != null && $request['pulau'] != null && $request['negara'] != null && $request['isln'] != null && $request['latitude'] != null && $request['longitude'] != null && $request['active'] != null) {
            $client = new Client();
            $response = $client->request('POST', 'http://libra.akhdani.net:54125/api/master/lokasi/', [
                'headers' => [
                    'Authorization' => 'Bearer ' . MasterLocationController::tokens(),
                    'Accept' => 'application/json',
                ],
                'form_params' => [
                    'nama' => $request['nama_kota'],
                    'kabkota' => $request['kab_kota'],
                    'provinsi' => $request['provinsi'],
                    'pulau' => $request['pulau'],
                    'negara' => $request['negara'],
                    'isln' => $request['isln'],
                    'lat' => $request['latitude'],
                    'lon' => $request['longitude'],
                    'isactive' => $request['active'],
                ],
            ]);
            $responseReply = json_decode($response->getBody(), true);
            if ($responseReply) {
                return json_encode(['code' => 1, 'message' => 'Lokasi berhasil disimpan!']);
            } else {
                return json_encode(['code' => 0, 'message' => 'Lokasi gagal disimpan!']);
            }
        } else {
            return json_encode(['code' => 2, 'message' => 'Lokasi tidak boleh kosong!']);
        }
    }

    public function fetch_location(Request $request, $id)
    {
        $response = Http::get($this->locationFromEndPoint.'/'.$id);
        $data = json_decode($response->getBody(), true);
        $arrayStaffById = [
            // 'created' => $data['created_at'],
            // 'updated' => $data['updated_at'],
            // 'deleted' => $data['deleted_at'],
            'code' => 1,
            'id' => $data['id'],
            'nama' => $data['nama'],
            'negara' => $data['negara'],
            'provinsi' => $data['provinsi'],
            'kab_kota' => $data['kabkota'],
            'pulau' => $data['pulau'],
            'isln' => $data['isln'],
            'active' => $data['isactive'],
            'latitude' => $data['lat'],
            'longitude' => $data['lon'],
        ];
        return json_encode($arrayStaffById);
    }

    public function update_location(Request $request, $id)
    {
        if ($request['nama_kota'] != null && $request['kab_kota'] != null && $request['provinsi'] != null && $request['pulau'] != null && $request['negara'] != null && $request['isln'] != null && $request['latitude'] != null && $request['longitude'] != null && $request['active'] != null) {
            $client = new Client();
            $response = $client->request('PUT', 'http://libra.akhdani.net:54125/api/master/lokasi/'.$id, [
                'headers' => [
                    'Authorization' => 'Bearer ' . MasterLocationController::tokens(),
                    'Accept' => 'application/json',
                ],
                'form_params' => [
                    'nama' => $request['nama_kota'],
                    'kabkota' => $request['kab_kota'],
                    'provinsi' => $request['provinsi'],
                    'pulau' => $request['pulau'],
                    'negara' => $request['negara'],
                    'isln' => $request['isln'],
                    'lat' => $request['latitude'],
                    'lon' => $request['longitude'],
                    'isactive' => $request['active'],
                ],
            ]);
            $responseReply = json_decode($response->getBody(), true);
            if ($responseReply) {
                return json_encode(['code' => 1, 'message' => 'Lokasi berhasil diupdate!']);
            } else {
                return json_encode(['code' => 0, 'message' => 'Lokasi gagal diupdate!']);
            }
        } else {
            return json_encode(['code' => 2, 'message' => 'Lokasi tidak boleh kosong!']);
        }
    }

    public function delete_location(Request $request, $id)
    {
        $client = new Client();
        $response = $client->request('DELETE', 'http://libra.akhdani.net:54125/api/master/lokasi/'.$id, [
            'headers' => [
                'Authorization' => 'Bearer ' . MasterLocationController::tokens(),
                'Accept' => 'application/json',
            ],
        ]);
        $responseReply = json_decode($response->getBody(), true);
        if ($responseReply) {
            return json_encode(['code' => 1, 'message' => 'Lokasi berhasil dihapus!']);
        } else {
            return json_encode(['code' => 0, 'message' => 'Lokasi gagal dihapus!']);
        }
    }
}