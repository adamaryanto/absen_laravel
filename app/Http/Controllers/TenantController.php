<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Branch;
use App\Models\Tenant;
use App\Support\RoleSeeder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class TenantController extends Controller
{
    private function ensurePlatform(): void
    {
        abort_unless(Auth::user()?->isPlatformAdmin(), 403, 'Hanya akun developer yang bisa mengelola tenant.');
    }

    public function index()
    {
        $this->ensurePlatform();

        $tenants = Tenant::withCount([
            'users',
            'employees' => fn ($query) => $query->withoutGlobalScope('tenant'),
        ])->orderBy('name')->paginate(20);

        return view('tenants.index', compact('tenants'));
    }

    public function manage(Tenant $tenant)
    {
        $this->ensurePlatform();

        return $this->renderManage($tenant);
    }

    public function profile()
    {
        $tenant = Tenant::current();
        $user = Auth::user();

        abort_unless($tenant && $user->tenant_id === $tenant->id && $user->hasPermission('tenant_users'), 403);

        return $this->renderManage($tenant);
    }

    private function renderManage(Tenant $tenant)
    {
        $stats = [
            'users' => $tenant->users()->count(),
            'employees' => $tenant->employees()->withoutGlobalScope('tenant')->count(),
            'branches' => Branch::withoutGlobalScope('tenant')->where('tenant_id', $tenant->id)->count(),
            'attendances' => Attendance::withoutGlobalScope('tenant')->where('tenant_id', $tenant->id)->count(),
        ];

        return view('tenants.manage', compact('tenant', 'stats'));
    }

    public function create()
    {
        $this->ensurePlatform();

        return view('tenants.form', ['tenant' => new Tenant]);
    }

    public function store(Request $request)
    {
        $this->ensurePlatform();

        $data = $this->validated($request);
        $slug = Str::slug($data['name']) ?: 'perusahaan';
        $base = $slug;
        $suffix = 2;
        while (Tenant::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$suffix++;
        }

        $tenant = Tenant::create($data + ['slug' => $slug]);
        RoleSeeder::forTenant($tenant->id);

        return redirect()->route('tenants.index')->with('success', 'Tenant ditambahkan beserta peran bawaan.');
    }

    public function edit(Tenant $tenant)
    {
        $this->ensurePlatform();

        return view('tenants.form', compact('tenant'));
    }

    public function update(Request $request, Tenant $tenant)
    {
        $this->ensurePlatform();

        $data = $this->validated($request, $tenant);
        unset($data['name']);

        $tenant->update($data);

        return redirect()->route('tenants.index')->with('success', 'Tenant diperbarui.');
    }

    public function destroy(Tenant $tenant)
    {
        $this->ensurePlatform();

        if ($tenant->users()->exists() || $tenant->employees()->withoutGlobalScope('tenant')->exists()) {
            return back()->withErrors(['tenant' => 'Tenant masih punya pengguna atau karyawan.']);
        }

        $tenant->delete();

        return redirect()->route('tenants.index')->with('success', 'Tenant dihapus.');
    }

    public function switch(Request $request)
    {
        $this->ensurePlatform();

        $data = $request->validate(['tenant_id' => ['required', 'exists:tenants,id']]);
        $tenant = Tenant::findOrFail($data['tenant_id']);
        abort_unless($tenant->is_active, 422, 'Perusahaan ini tidak aktif.');

        Tenant::set($tenant->id);

        return redirect()->route('tenant.manage', $tenant)->with('success', 'Sekarang mengelola '.$tenant->name.'.');
    }

    public function enter(Tenant $tenant)
    {
        Tenant::set($tenant->id);

        if (! Auth::check()) {
            return redirect()->route('login');
        }

        if (Auth::user()->isPlatformAdmin()) {
            return redirect()->route('tenant.manage', $tenant);
        }

        return redirect()->route('tenant.dashboard', $tenant->slug);
    }

    protected function validated(Request $request, ?Tenant $tenant = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'is_active' => ['boolean'],
        ]);
    }
}
