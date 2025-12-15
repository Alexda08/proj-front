<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $enabledModules = Http::withHeaders([
            'Accept' => 'application/json',
            'X-Web-Token' => ENV('API_TOKEN'),
        ])->post(ENV('API_URL') . '/enabledModules');

        return view('admin', ['modules' => $enabledModules->json()]);
    }

    public function toggleModule(Request $request, string $module_id)
    {

        $response = Http::withHeaders([
            'Accept' => 'application/json',
            'X-Web-Token' => ENV('API_TOKEN'),
            'Authorization' => 'Bearer ' . session()->get('token'),
        ])->post(ENV('API_URL') . '/toggleModule', [
            'module_id' => $module_id,
        ]);

        // dd($response->json());

        return $this->index();
    }

}
