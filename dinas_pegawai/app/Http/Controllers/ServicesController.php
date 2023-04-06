<?php

namespace App\Http\Controllers;

use DataTables;
use App\Models\Services;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Session;
use GuzzleHttp\Client;

class ServicesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('services');
    }

    public function all_perdinasan(Request $request)
    {
        $response = Http::get($this->servicesEndPoint);
        $data = json_decode($response->getBody(), true);
        $dataServices = $data['data'];
        $arrayService = [];
        $arrayService = array_fill_keys(array_keys($arrayService), 0);
        foreach($dataServices as $key => $dataService) {
            $dataServiceArray['id'] = $dataService['id'];
            // $dataServiceArray['created_at'] = $dataService['created_at'];
            // $dataServiceArray['update_at'] = $dataService['update_at'];
            $cityFromAndTo = $dataService['lokasi_asal'] . ' -> ' . $dataService['lokasi_tujuan'];
            $dateFromAndTo = $dataService['tanggal_berangkat'] . ' -> ' . $dataService['tanggal_pulang'];
            $viewStatus = View::make('components.trx.services.status', $dataServiceArray);
            $arrayService[] = [
                'index' => $key+1,
                'kota' => $cityFromAndTo,
                'tanggal' => $dateFromAndTo,
                'keterangan' => $dataService['maksud'],
                'status' => "$viewStatus",
                'code' => 1,
            ];
        }
        return json_encode($arrayService);
    }

    public function city_perdinasan(Request $request)
    {
        // $term = trim($request->q);
        $response = Http::get($this->locationEndPoint.'?limit=1000&keyword=Cimahi');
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
        /* if (empty($term)) {
            foreach ($arrayLocation as $arrayLocations) {
                $formatted_tags[] = ['id' => $arrayLocations['id'], 'text' => $arrayLocations['kota']];
            }
            return response()->json($formatted_tags);
        } else {
            $results = array_filter($arrayLocation, function($arrayLocationed) use ($term) {
                return ($arrayLocationed['kota'] == $term);
            });
            if (!empty($results)) {
                foreach ($results as $result) {
                    $formatted_tags[] = ['id' => $result['id'], 'text' => $result['kota']];
                }
            }
        } */
        // return response()->json($formatted_tags);
    }

    public function staff_perdinasan(Request $request)
    {
        $term = trim($request->q);
        $response = Http::get($this->staffEndPoint);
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
        /* $formatted_tags = [];
        if (empty($term)) {
            foreach ($arrayStaff as $arrayStaffs) {
                $formatted_tags[] = ['id' => $arrayStaffs['id'], 'text' => $arrayStaffs['nama']];
            }
            return response()->json($formatted_tags);
        }
        $results = array_filter($arrayStaff, function($arrayStaffed) use ($term) {
            return ($arrayStaffed['nama'] == $term);
        });
        if (!empty($results)) {
            foreach ($results as $result) {
                $formatted_tags[] = ['id' => $result['id'], 'text' => $result['nama']];
            }
        }
        return response()->json($formatted_tags); */
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function add_perdinasan(Request $request)
    {
        if ($request['user_id'] != null && $request['date_start'] != null && $request['date_end'] != null && $request['first_city_id'] != null && $request['last_city_id'] != null && $request['service_long'] != null && $request['service_distance'] != null && $request['service_money'] != null && $request['information'] != null) {
            $client = new Client();
            $id = Session::get('id');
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
                    'created_by_user_id' => $id,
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

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Services  $services
     * @return \Illuminate\Http\Response
     */
    public function show(Services $services)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Services  $services
     * @return \Illuminate\Http\Response
     */
    public function edit(Services $services)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Services  $services
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Services $services)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Services  $services
     * @return \Illuminate\Http\Response
     */
    public function destroy(Services $services)
    {
        //
    }
}
