<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $response = Http::post(config('microservices.auth_service_url').'/api/login', [
            'email' => $request->email,
            'password' => $request->password,
        ]);

        if ($response->failed()) {
            return back()->withErrors(['email' => 'Email atau password salah.'])->withInput();
        }

        $request->session()->put('jwt_token', $response->json('token'));
        $request->session()->put('user', $response->json('user'));

        return redirect()->route('dashboard');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
        ]);

        $response = Http::post(config('microservices.auth_service_url').'/api/register', [
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
            'password_confirmation' => $request->password_confirmation,
            'role' => 'freelancer',
        ]);

        if ($response->failed()) {
            $errors = $response->json('errors');
            if ($errors) {
                return back()->withErrors($errors)->withInput();
            }
            return back()->withErrors(['email' => 'Registrasi gagal.'])->withInput();
        }

        $request->session()->put('jwt_token', $response->json('token'));
        $request->session()->put('user', $response->json('user'));

        return redirect()->route('dashboard');
    }

    public function logout(Request $request)
    {
        $request->session()->forget(['jwt_token', 'user']);

        return redirect()->route('login');
    }
}
