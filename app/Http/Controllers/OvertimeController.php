<?php

namespace App\Http\Controllers;

use App\Models\OvertimeRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OvertimeController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $items = OvertimeRequest::with('employee')
            ->when(! $user->isAdmin(), fn ($q) => $q->where('employee_id', $user->employee?->id))
            ->latest()->paginate(15);

        return view('overtime.index', compact('items'));
    }

    public function create()
    {
        $employee = Auth::user()->employee;
        abort_unless($employee, 403, 'Akun ini belum terhubung ke data karyawan.');

        return view('overtime.form', compact('employee'));
    }

    public function store(Request $request)
    {
        $employee = Auth::user()->employee;
        abort_unless($employee, 403, 'Akun ini belum terhubung ke data karyawan.');
        $data = $request->validate([
            'date' => ['required', 'date'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'reason' => ['required', 'string', 'max:1000'],
        ]);
        OvertimeRequest::create($data + ['employee_id' => $employee->id]);

        return redirect()->route('overtime.index')->with('success', 'Pengajuan lembur dikirim dan menunggu persetujuan admin.');
    }

    public function approve(Request $request, OvertimeRequest $overtime)
    {
        $data = $request->validate(['approval_note' => ['nullable', 'string', 'max:500']]);
        $overtime->update(['status' => 'disetujui', 'approver_id' => Auth::id(), 'approval_note' => $data['approval_note'] ?? null]);

        return back()->with('success', 'Pengajuan lembur disetujui. Lembur yang disetujui masuk ke perhitungan gaji.');
    }

    public function reject(Request $request, OvertimeRequest $overtime)
    {
        $data = $request->validate(['approval_note' => ['required', 'string', 'max:500']]);
        $overtime->update(['status' => 'ditolak', 'approver_id' => Auth::id(), 'approval_note' => $data['approval_note']]);

        return back()->with('success', 'Pengajuan lembur ditolak dengan alasan yang tercatat.');
    }
}
