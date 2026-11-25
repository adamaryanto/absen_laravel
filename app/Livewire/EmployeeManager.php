<?php

namespace App\Livewire;

use App\Models\Branch;
use App\Models\Department;
use App\Models\Employee;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class EmployeeManager extends Component
{
    use WithPagination;

    public $search = '';

    public $departmentId = '';

    public $branchId = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function delete(Employee $employee): void
    {
        abort_unless(Auth::user()->hasPermission('employees.manage'), 403);
        abort_unless(Auth::user()->applyDataScope(Employee::whereKey($employee->id))->exists(), 403);

        $employee->delete();
    }

    public function render()
    {
        $query = Employee::with(['branch', 'department', 'shift']);
        Auth::user()->applyDataScope($query);

        $employees = $query
            ->when($this->search, fn ($q) => $q->where('name', 'like', '%'.$this->search.'%')->orWhere('employee_no', 'like', '%'.$this->search.'%'))
            ->when($this->departmentId, fn ($q) => $q->where('department_id', $this->departmentId))
            ->when($this->branchId, fn ($q) => $q->where('branch_id', $this->branchId))
            ->orderBy('name')->paginate(10);

        return view('livewire.employee-manager', [
            'employees' => $employees,
            'departments' => Department::orderBy('name')->get(),
            'branches' => Branch::orderBy('name')->get(),
        ]);
    }
}
