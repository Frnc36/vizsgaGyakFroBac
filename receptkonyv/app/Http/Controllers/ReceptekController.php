<?php

namespace App\Http\Controllers;

use App\Models\Receptek;
use Illuminate\Http\Request;

class ReceptekController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Receptek::all();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        
    }

    /**
     * Display the specified resource.
     */
    public function show(Receptek $receptek)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Receptek $receptek)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Receptek $receptek)
    {
        //
    }
}
