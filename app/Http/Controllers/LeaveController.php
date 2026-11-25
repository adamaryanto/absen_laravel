<?php

namespace App\Http\Controllers;

use App\Models\LeaveRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LeaveController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $leaves = LeaveRequest::with('employee')
            ->when(! $user->isAdmin(), fn ($q) => $q->where('employee_id', $user->employee?->id))
            ->latest()->paginate(15);

        return view('leaves.index', compact('leaves'));
    }

    public function create()
    {
        $employee = Auth::user()->employee;
        abort_unless($employee, 403, 'Akun ini belum terhubung ke data karyawan.');

        return view('leaves.form', compact('employee'));
    }

    public function store(Request $request)
    {
        $employee = Auth::user()->employee;
        abort_unless($employee, 403, 'Akun ini belum terhubung ke data karyawan.');
        $data = $request->validate([
            'type' => ['required', 'in:cuti,izin,sakit'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'reason' => ['required', 'string', 'max:1000'],
        ]);
        LeaveRequest::create($data + ['employee_id' => $employee->id]);

        return redirect()->route('leaves.index')->with('success', 'Pengajuan dikirim dan menunggu persetujuan admin.');
    }

    public function approve(Request $request, LeaveRequest $leave)
    {
        $data = $request->validate(['approval_note' => ['nullable', 'string', 'max:500']]);
        $leave->update(['status' => 'disetujui', 'approver_id' => Auth::id(), 'approval_note' => $data['approval_note'] ?? null]);
        if ($leave->type === 'cuti') {
            $leave->employee->decrement('annual_leave_balance', $leave->days());
        }

        return back()->with('success', 'Pengajuan disetujui.');
    }

    public function reject(Request $request, LeaveRequest $leave)
    {
        $data = $request->validate(['approval_note' => ['required', 'string', 'max:500']]);
        $leave->update(['status' => 'ditolak', 'approver_id' => Auth::id(), 'approval_note' => $data['approval_note']]);

        return back()->with('success', 'Pengajuan ditolak dengan alasan yang tercatat.');
    }
}
