<?php

namespace App\Http\Controllers\peserta;

use App\Http\Controllers\Controller;
use App\Models\loginPeserta;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view("Peserta_View/loginView");
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(loginPeserta $loginPeserta)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(loginPeserta $loginPeserta)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, loginPeserta $loginPeserta)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(loginPeserta $loginPeserta)
    {
        //
    }
}
