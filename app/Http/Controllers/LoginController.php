<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('login');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function doLogin(Request $request)
    {
        $validatedData = $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:3',
        ]);

        if ($validatedData) {
            $response = Http::post(ENV('API_URL') . '/login', [
                'email' => $validatedData['email'],
                'password' => $validatedData['password'],
            ]);

            if ($response->successful()) {
                session()->put('token', $response['data']['token']);
                return redirect()->route('admin');
            }

            return redirect()->route('login')->withErrors($response['message'] ?? 'Error al iniciar sesión.');
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function logout(Request $request)
    {
        $response = Http::withHeaders([
            'Accept' => 'application/json',
            'Authorization' => 'Bearer ' . session()->get('token'),
            'X-Web-Token' => ENV('API_TOKEN'),
        ])->post(ENV('API_URL') . '/logout', []);


        if ($response->successful()) {
            session()->flush();
            return redirect()->route('home');
        }

        return redirect()->back()->with('error', 'Error Inténtalo de nuevo.');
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
