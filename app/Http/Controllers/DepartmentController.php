<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function index()
    {
        $departments = Department::with('branch')
            ->withCount('employees')
            ->orderBy('name')
            ->paginate(20);

        return view('departments.index', compact('departments'));
    }

    public function create()
    {
        return view('departments.form', [
            'department' => new Department,
            'branches' => Branch::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        Department::create($this->validated($request));

        return redirect()->route('departments.index')->with('success', 'Bagian ditambahkan.');
    }

    public function edit(Department $department)
    {
        return view('departments.form', [
            'department' => $department,
            'branches' => Branch::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Department $department)
    {
        $department->update($this->validated($request));

        return redirect()->route('departments.index')->with('success', 'Bagian diperbarui.');
    }

    public function destroy(Department $department)
    {
        if ($department->employees()->exists()) {
            return back()->withErrors(['department' => 'Bagian masih punya karyawan. Pindahkan dulu karyawannya.']);
        }

        $department->delete();

        return redirect()->route('departments.index')->with('success', 'Bagian dihapus.');
    }

    protected function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'branch_id' => ['required', 'exists:branches,id'],
        ]);
    }
}
