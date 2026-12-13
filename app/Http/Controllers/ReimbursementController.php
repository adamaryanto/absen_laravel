<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Reimbursement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ReimbursementController extends Controller
{
    private const CATEGORIES = ['transport', 'meal', 'medicine', 'office', 'other'];

    public function index(Request $request)
    {
        $query = Reimbursement::with(['employee', 'approver']);
        Auth::user()->applyAttendanceScope($query);

        if (! $this->canApprove()) {
            $query->whereHas('employee', fn ($q) => $q->where('user_id', Auth::id()));
        }

        $rows = $query
            ->ofStatus($request->status)
            ->latest('expense_date')
            ->paginate(15)
            ->withQueryString();

        return view('reimbursements.index', [
            'rows' => $rows,
            'canApprove' => $this->canApprove(),
            'status' => $request->status,
        ]);
    }

    public function create()
    {
        return view('reimbursements.form', [
            'item' => new Reimbursement,
            'canApprove' => $this->canApprove(),
            'employees' => $this->canApprove() ? Employee::orderBy('name')->get() : collect(),
            'categories' => self::CATEGORIES,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'employee_id' => ['nullable', 'exists:employees,id'],
            'category' => ['required', Rule::in(self::CATEGORIES)],
            'amount' => ['required', 'integer', 'min:1'],
            'expense_date' => ['required', 'date'],
            'description' => ['required', 'string', 'max:1000'],
            'receipt' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ]);

        $employee = $this->employeeFor($request);

        Reimbursement::create([
            'employee_id' => $employee->id,
            'category' => $data['category'],
            'amount' => $data['amount'],
            'expense_date' => $data['expense_date'],
            'description' => $data['description'],
            'receipt_path' => $request->file('receipt')?->store('reimbursements', 'public'),
        ]);

        return redirect()->route('reimbursements.index')->with('success', 'Pengajuan reimbursement dikirim.');
    }

    public function approve(Request $request, Reimbursement $reimbursement)
    {
        abort_unless($this->canApprove(), 403);

        $data = $request->validate([
            'approval_note' => ['nullable', 'string', 'max:500'],
        ]);

        $reimbursement->update([
            'status' => 'disetujui',
            'approver_id' => Auth::id(),
            'approval_note' => $data['approval_note'] ?? null,
        ]);

        return redirect()->route('reimbursements.index')->with('success', 'Reimbursement disetujui.');
    }

    public function reject(Request $request, Reimbursement $reimbursement)
    {
        abort_unless($this->canApprove(), 403);

        $data = $request->validate([
            'approval_note' => ['required', 'string', 'max:500'],
        ]);

        $reimbursement->update([
            'status' => 'ditolak',
            'approver_id' => Auth::id(),
            'approval_note' => $data['approval_note'],
        ]);

        return redirect()->route('reimbursements.index')->with('success', 'Reimbursement ditolak.');
    }

    public function exportCsv()
    {
        abort_unless($this->canApprove(), 403);

        $query = Reimbursement::with('employee')->where('status', 'disetujui');
        Auth::user()->applyAttendanceScope($query);
        $rows = $query->orderBy('expense_date')->get();

        $csv = "Tanggal,No,Nama,Kategori,Nominal,Keterangan\n";
        foreach ($rows as $row) {
            $csv .= implode(',', [
                $row->expense_date->toDateString(),
                '"'.$row->employee->employee_no.'"',
                '"'.$row->employee->name.'"',
                '"'.$row->category.'"',
                $row->amount,
                '"'.str_replace('"', '""', $row->description).'"',
            ])."\n";
        }

        return response($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="rekap-reimbursement.csv"',
        ]);
    }

    private function canApprove(): bool
    {
        return Auth::user()->hasPermission('reimbursement_approve');
    }

    private function employeeFor(Request $request): Employee
    {
        if ($this->canApprove() && $request->employee_id) {
            return Employee::findOrFail($request->employee_id);
        }

        $employee = Auth::user()->employee;
        abort_unless($employee, 403, 'Akun Anda belum terhubung ke data karyawan.');

        return $employee;
    }
}
