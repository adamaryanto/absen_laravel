<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use App\Models\User;
use App\Support\RoleSeeder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class RegistrationController extends Controller
{
    public function show()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.register');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:50', 'unique:users,phone'],
            'company' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $slug = Str::slug($data['company']) ?: 'perusahaan';
        $base = $slug;
        $suffix = 2;
        while (Tenant::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$suffix++;
        }

        $tenant = Tenant::create([
            'name' => $data['company'],
            'slug' => $slug,
            'phone' => $data['phone'],
        ]);

        $roles = RoleSeeder::forTenant($tenant->id);

        $user = User::create([
            'tenant_id' => $tenant->id,
            'tenant_role_id' => $roles['Super Admin']->id,
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'password' => Hash::make($data['password']),
            'role' => 'Super Admin',
            'is_admin' => true,
        ]);

        Tenant::set($tenant->id);
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('tenant.dashboard', $tenant->slug)
            ->with('success', 'Perusahaan '.$tenant->name.' siap digunakan. Anda masuk sebagai admin tenant ini.');
    }
}
