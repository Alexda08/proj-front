<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Hash;

class TokenAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!session()->has('token')) {
            return redirect()->route('login')->withErrors(['auth' => 'Debes iniciar sesión.']);
        }

        $response = Http::withHeaders([
            'Accept' => 'application/json',
            'Authorization' => 'Bearer ' . session()->get('token'),
            'X-Web-Token' => ENV('API_TOKEN'),
        ])->post(ENV('API_URL') . '/validateToken', []);

        if ($response->failed()) {
            session()->forget('token');
            return redirect()->route('login')->withErrors(['auth' => 'Session Invalida. Inicia sesión nuevamente.']);
        }

        return $next($request);
    }
}
