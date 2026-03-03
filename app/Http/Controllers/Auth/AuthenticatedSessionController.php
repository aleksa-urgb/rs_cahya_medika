<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controllers;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\AuditLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controllers
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        AuditLog::record('LOGIN', 'User', auth()->id(), null, [
            'name'  => auth()->user()->name,
            'email' => auth()->user()->email,
            'role'  => auth()->user()->role,
        ]);

        $role = auth()->user()->role;
        return match ($role) {
            'superadmin' => redirect()->intended(route('superadmin.dashboard')),
            'admin'      => redirect()->intended(route('admin.dashboard')),
            default      => redirect()->intended(route('dashboard')),
        };
    }

    public function destroy(Request $request): RedirectResponse
    {
        AuditLog::record('LOGOUT', 'User', auth()->id());

        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
