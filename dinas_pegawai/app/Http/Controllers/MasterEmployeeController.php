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

class MasterEmployeeController extends Controller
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
        return view('employee');
    }

    public function count_employee(Request $request)
    {
        $response = Http::get($this->employeeEndPoint.'?limit=100000&sort=id&order=desc');
        $data = json_decode($response->getBody(), true);
        $dataEmployee = count($data['data']);
        return json_encode(['code' => 1, 'count' => $dataEmployee]);
    }

    public function all_employee(Request $request)
    {
        $response = Http::get($this->employeeEndPoint.'?limit=100000&sort=id&order=desc');
        $data = json_decode($response->getBody(), true);
        $dataEmployees = $data['data'];
        $arrayEmployee = [];
        $arrayEmployee = array_fill_keys(array_keys($arrayEmployee), 0);
        foreach($dataEmployees as $key => $dataEmployee) {
            $dataEmployeeArray['id'] = $dataEmployee['nrp'];
            $buttonAction = View::make('components.master.employee.action', $dataEmployeeArray);
            $arrayEmployee[] = [
                'index' => $key+1,
                'nama' => $dataEmployee['nama'],
                'nip' => $dataEmployee['nip'],
                'jabatan' => $dataEmployee['jabatan'],
                'unit_kerja' => $dataEmployee['unit_kerja'],
                'email' => $dataEmployee['email'],
                'tanggal_lahir' => $dataEmployee['tanggal_lahir'],
                'aksi' => "$buttonAction",
                'code' => 1,
            ];
        }
        return json_encode($arrayEmployee);
    }

    public function add_employee(Request $request)
    {
        if ($request['nama'] != null && $request['nip'] != null && $request['email'] != null && $request['tanggal_lahir'] != null && $request['jabatan'] != null && $request['unit_kerja'] != null) {
            $client = new Client();
            $response = $client->request('POST', 'http://libra.akhdani.net:54125/api/master/pegawai/', [
                'headers' => [
                    'Authorization' => 'Bearer ' . MasterEmployeeController::tokens(),
                    'Accept' => 'application/json',
                ],
                'form_params' => [
                    'nama' => $request['nama'],
                    'nip' => $request['nip'],
                    'email' => $request['email'],
                    'tanggal_lahir' => $request['tanggal_lahir'],
                    'jabatan' => $request['jabatan'],
                    'unit_kerja' => $request['unit_kerja'],
                ],
            ]);
            $responseReply = json_decode($response->getBody(), true);
            if ($responseReply) {
                return json_encode(['code' => 1, 'message' => 'Data Pegawai berhasil disimpan!']);
            } else {
                return json_encode(['code' => 0, 'message' => 'Data Pegawai gagal disimpan!']);
            }
        } else {
            return json_encode(['code' => 2, 'message' => 'Data Pegawai tidak boleh kosong!']);
        }
    }

    public function fetch_employee(Request $request, $id)
    {
        $response = Http::get($this->employeeFromEndPoint.'/'.$id);
        $data = json_decode($response->getBody(), true);
        $arrayStaffById = [
            'code' => 1,
            'nrp' => $data['nrp'],
            'nama' => $data['nama'],
            'nip' => $data['nip'],
            'email' => $data['email'],
            'tanggal_lahir' => $data['tanggal_lahir'],
            'jabatan' => $data['jabatan'],
            'unit_kerja' => $data['unit_kerja'],
        ];
        return json_encode($arrayStaffById);
    }

    public function update_employee(Request $request, $id)
    {
        if ($request['nama'] != null && $request['nip'] != null && $request['email'] != null && $request['tanggal_lahir'] != null && $request['jabatan'] != null && $request['unit_kerja'] != null) {
            $client = new Client();
            $response = $client->request('PUT', 'http://libra.akhdani.net:54125/api/master/pegawai/'.$id, [
                'headers' => [
                    'Authorization' => 'Bearer ' . MasterEmployeeController::tokens(),
                    'Accept' => 'application/json',
                ],
                'form_params' => [
                    'nama' => $request['nama'],
                    'nip' => $request['nip'],
                    'email' => $request['email'],
                    'tanggal_lahir' => $request['tanggal_lahir'],
                    'jabatan' => $request['jabatan'],
                    'unit_kerja' => $request['unit_kerja'],
                ],
            ]);
            $responseReply = json_decode($response->getBody(), true);
            if ($responseReply) {
                return json_encode(['code' => 1, 'message' => 'Data Pegawai berhasil diupdate!']);
            } else {
                return json_encode(['code' => 0, 'message' => 'Data Pegawai gagal diupdate!']);
            }
        } else {
            return json_encode(['code' => 2, 'message' => 'Data Pegawai tidak boleh kosong!']);
        }
    }

    public function delete_employee(Request $request, $id)
    {
        $client = new Client();
        $response = $client->request('DELETE', 'http://libra.akhdani.net:54125/api/master/pegawai/'.$id, [
            'headers' => [
                'Authorization' => 'Bearer ' . MasterEmployeeController::tokens(),
                'Accept' => 'application/json',
            ],
        ]);
        $responseReply = json_decode($response->getBody(), true);
        if ($responseReply) {
            return json_encode(['code' => 1, 'message' => 'Data Pegawai berhasil dihapus!']);
        } else {
            return json_encode(['code' => 0, 'message' => 'Data Pegawai gagal dihapus!']);
        }
    }
}