<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function adminLogin(Request $request)
    {
        return $this->loginWithRole($request, 'admin', '/admin/dashboard');
    }

    public function donorLogin(Request $request)
    {
        return $this->loginWithRole($request, 'donor', '/donor/dashboard');
    }

    public function recipientLogin(Request $request)
    {
        return $this->loginWithRole($request, 'recipient', '/recipient/dashboard');
    }

    private function loginWithRole(Request $request, string $requiredRole, string $redirectTo)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (!Auth::attempt($credentials)) {
            return back()
                ->withErrors(['email' => 'Invalid email or password.'])
                ->withInput($request->only('email'));
        }

        $request->session()->regenerate();

        // Role gate: logout if wrong portal
        if (auth()->user()->role !== $requiredRole) {
            Auth::logout();

            return back()
                ->withErrors(['email' => 'This account is not allowed to log in here.'])
                ->withInput($request->only('email'));
        }

        return redirect()->intended($redirectTo);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
