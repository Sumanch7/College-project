<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors([
                'email' => 'These credentials do not match our records.',
            ])->onlyInput('email');
        }

        $request->session()->regenerate();

        return $this->redirectByRole(Auth::user()->role?->name);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    private function redirectByRole(?string $role): \Illuminate\Http\RedirectResponse
    {
        return match($role) {
            'super_admin'     => redirect()->route('admin.dashboard'),
            'clinic_admin'    => redirect()->route('clinic.dashboard'),
            'doctor'          => redirect()->route('doctor.dashboard'),
            'lab_technician'  => redirect()->route('lab.dashboard'),
            'xray_technician' => redirect()->route('xray.dashboard'),
            'manpower_agency' => redirect()->route('agency.dashboard'),
            'patient'         => redirect()->route('patient.dashboard'),
            default           => redirect()->route('login'),
        };
    }
}