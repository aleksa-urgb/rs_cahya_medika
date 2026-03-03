<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\AuditLog;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'          => ['required', 'string', 'max:255', 'regex:/^[a-zA-Z\s\.\-\']+$/'],
            'email'         => ['required', 'string', 'email:rfc,dns', 'max:255', 'unique:users'],
            'hospital_name' => ['required', 'string', 'max:255'],
            'hospital_code' => ['required', 'string', 'max:20', 'regex:/^[A-Z0-9\-]+$/', 'unique:users'],
            'phone'         => ['nullable', 'string', 'max:20', 'regex:/^[0-9\+\-\s\(\)]+$/'],
            'password'      => ['required', 'confirmed', Password::min(8)
                ->letters()
                ->mixedCase()
                ->numbers()
                ->symbols()
                ->uncompromised()
            ],
        ], [
            'name.required'          => 'Nama wajib diisi.',
            'name.regex'             => 'Nama hanya boleh mengandung huruf, spasi, titik, dan tanda hubung.',
            'email.required'         => 'Email wajib diisi.',
            'email.unique'           => 'Email sudah terdaftar.',
            'hospital_name.required' => 'Nama rumah sakit wajib diisi.',
            'hospital_code.required' => 'Kode rumah sakit wajib diisi.',
            'hospital_code.regex'    => 'Kode RS hanya boleh huruf kapital, angka, dan tanda hubung.',
            'hospital_code.unique'   => 'Kode rumah sakit sudah digunakan.',
            'password.confirmed'     => 'Konfirmasi password tidak cocok.',
        ]);

        $user = User::create([
            'name'          => strip_tags($validated['name']),
            'email'         => $validated['email'],
            'password'      => Hash::make($validated['password']),
            'role'          => 'user',
            'hospital_name' => strip_tags($validated['hospital_name']),
            'hospital_code' => strtoupper($validated['hospital_code']),
            'phone'         => $validated['phone'] ?? null,
            'is_active'     => true,
        ]);

        event(new Registered($user));

        Auth::login($user);

        AuditLog::record('REGISTER', 'User', $user->id, null, [
            'name'  => $user->name,
            'email' => $user->email,
        ]);

        return redirect(route('dashboard'));
    }
}
