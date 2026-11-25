<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Department;
use Illuminate\Http\Request;

class BranchController extends Controller
{
    public function index()
    {
        return view('branches.index', ['branches' => Branch::withCount('employees')->orderBy('name')->paginate(15)]);
    }

    public function create()
    {
        return view('branches.form', ['branch' => new Branch]);
    }

    public function store(Request $request)
    {
        $branch = Branch::create($this->validated($request));
        Department::firstOrCreate([
            'branch_id' => $branch->id,
            'name' => 'Umum',
        ]);

        return redirect()->route('branches.index')->with('success', 'Cabang ditambahkan. Bagian "Umum" dibuat otomatis agar karyawan bisa langsung ditempatkan.');
    }

    public function edit(Branch $branch)
    {
        return view('branches.form', compact('branch'));
    }

    public function update(Request $request, Branch $branch)
    {
        $branch->update($this->validated($request));

        return redirect()->route('branches.index')->with('success', 'Cabang diperbarui.');
    }

    public function destroy(Branch $branch)
    {
        if ($branch->employees()->exists()) {
            return back()->withErrors(['branch' => 'Cabang masih punya karyawan. Pindahkan dulu karyawannya.']);
        }
        $branch->delete();

        return redirect()->route('branches.index')->with('success', 'Cabang dihapus.');
    }

    protected function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:500'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'geofence_radius_m' => ['nullable', 'integer', 'min:50', 'max:5000'],
            'phone' => ['nullable', 'string', 'max:50'],
        ]);
    }
}
