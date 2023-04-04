<?php

namespace App\Http\Controllers;

use App\Models\MasterLocation;
use Illuminate\Http\Request;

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
