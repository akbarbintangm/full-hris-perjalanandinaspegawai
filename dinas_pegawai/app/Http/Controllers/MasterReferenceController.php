<?php

namespace App\Http\Controllers;

use App\Models\MasterReference;
use Illuminate\Http\Request;

class MasterReferenceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('reference');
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
     * @param  \App\Models\MasterReference  $masterReference
     * @return \Illuminate\Http\Response
     */
    public function show(MasterReference $masterReference)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\MasterReference  $masterReference
     * @return \Illuminate\Http\Response
     */
    public function edit(MasterReference $masterReference)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\MasterReference  $masterReference
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, MasterReference $masterReference)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\MasterReference  $masterReference
     * @return \Illuminate\Http\Response
     */
    public function destroy(MasterReference $masterReference)
    {
        //
    }
}
