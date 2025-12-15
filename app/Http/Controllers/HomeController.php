<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if(session()->has('token')) {
            $controller = new \App\Http\Controllers\LoginController();
            $controller->logout($request = request());
        }

        $enabledModules = Http::withHeaders([
            'Accept' => 'application/json',
            'X-Web-Token' => ENV('API_TOKEN'),
        ])->post(ENV('API_URL') . '/enabledModules');
        // dd($enabledModules->json());

        return view('home', ['enabledModules' => $enabledModules->json()]);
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
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
