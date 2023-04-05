<?php

namespace App\Http\Controllers;

use DataTables;
use App\Models\MasterLocation;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\View;

class MasterLocationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('locations');
    }

    public function all_location(Request $request)
    {
        $response = Http::get($this->locationEndPoint);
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
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\MasterLocation  $masterLocation
     * @return \Illuminate\Http\Response
     */
    public function show(MasterLocation $masterLocation)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\MasterLocation  $masterLocation
     * @return \Illuminate\Http\Response
     */
    public function edit(MasterLocation $masterLocation)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\MasterLocation  $masterLocation
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, MasterLocation $masterLocation)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\MasterLocation  $masterLocation
     * @return \Illuminate\Http\Response
     */
    public function destroy(MasterLocation $masterLocation)
    {
        //
    }
}
