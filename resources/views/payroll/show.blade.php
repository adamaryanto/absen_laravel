@php($isAdmin = auth()->user()->isAdmin())

<x-layouts.app title="Slip Gaji">
    <div class="page-head no-print">
        <div>
            <p class="eyebrow">Slip gaji</p>
            <h1 class="page-title">Periode {{ $payroll->period }}</h1>
            <p class="page-subtitle">{{ $payroll->employee->name }}</p>
        </div>
        <div class="page-actions">
            <button type="button" onclick="window.print()" class="btn btn-secondary">
                <x-icon name="print" :size="16" />
                Cetak slip
            </button>
            @if ($isAdmin && $payroll->status === 'draft')
                <form method="POST" action="{{ route('payroll.approve', $payroll) }}">
                    @csrf
                    <button type="submit" class="btn btn-primary">
                        <x-icon name="check" :size="16" />
                        Setujui slip
                    </button>
                </form>
            @elseif ($isAdmin && $payroll->status === 'disetujui')
                <form method="POST" action="{{ route('payroll.paid', $payroll) }}">
                    @csrf
                    <button type="submit" class="btn btn-success">
                        <x-icon name="wallet" :size="16" />
                        Tandai dibayar
                    </button>
                </form>
            @endif
            <a href="{{ $isAdmin ? route('payroll.index', ['period' => $payroll->period]) : route('ess.slips') }}" class="btn btn-ghost">
                <x-icon name="arrow-left" :size="16" />
                Kembali
            </a>
        </div>
    </div>

    <div class="card card-pad max-w-3xl">
        <div class="flex flex-wrap items-start justify-between gap-4 border-b pb-4" style="border-color: var(--border);">
            <div>
                <p class="text-lg font-bold">Slip Gaji</p>
                <p class="text-[13px] text-muted">Periode <span class="num">{{ $payroll->period }}</span></p>
            </div>
            <x-ui.status :status="$payroll->status" />
        </div>

        <dl class="mt-4 grid gap-4 text-sm sm:grid-cols-2">
            <div>
                <dt class="text-[12.5px] text-muted">Nama</dt>
                <dd class="mt-1 font-semibold">{{ $payroll->employee->name }}</dd>
            </div>
            <div>
                <dt class="text-[12.5px] text-muted">Nomor karyawan</dt>
                <dd class="num mt-1">{{ $payroll->employee->employee_no }}</dd>
            </div>
            <div>
                <dt class="text-[12.5px] text-muted">Jabatan</dt>
                <dd class="mt-1">{{ $payroll->employee->position ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-[12.5px] text-muted">Bagian</dt>
                <dd class="mt-1">{{ $payroll->employee->department->name ?? '-' }}</dd>
            </div>
            <div>
                <dt class="text-[12.5px] text-muted">Hadir</dt>
                <dd class="mt-1">{{ $payroll->present_days }} hari</dd>
            </div>
            <div>
                <dt class="text-[12.5px] text-muted">Telat</dt>
                <dd class="num mt-1">{{ $payroll->late_minutes }} menit</dd>
            </div>
        </dl>

        <div class="divider"></div>

        <div class="table-wrap">
            <table class="data-table">
                <tbody>
                    <tr>
                        <td>Gaji pokok</td>
                        <td class="num text-right">Rp {{ number_format($payroll->basic_salary, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td>Tunjangan transport dan makan</td>
                        <td class="num text-right">Rp {{ number_format($payroll->allowances, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td>Lembur ({{ $payroll->overtime_hours }} jam)</td>
                        <td class="num text-right">Rp {{ number_format($payroll->overtime_pay, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td>Potongan keterlambatan ({{ $payroll->late_minutes }} menit)</td>
                        <td class="num text-right">- Rp {{ number_format($payroll->late_deduction, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td>Potongan lain</td>
                        <td class="num text-right">- Rp {{ number_format($payroll->other_deduction, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td>BPJS Kesehatan <span class="text-subtle">(belum dihitung)</span></td>
                        <td class="num text-right">Rp {{ number_format($payroll->bpjs_health, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td>BPJS Ketenagakerjaan <span class="text-subtle">(belum dihitung)</span></td>
                        <td class="num text-right">Rp {{ number_format($payroll->bpjs_employment, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td>PPh 21 <span class="text-subtle">(belum dihitung)</span></td>
                        <td class="num text-right">Rp {{ number_format($payroll->pph21, 0, ',', '.') }}</td>
                    </tr>
                    <tr style="background: var(--surface-2);">
                        <td class="font-bold">Total diterima</td>
                        <td class="num text-right font-bold">Rp {{ number_format($payroll->total_pay, 0, ',', '.') }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <p class="mt-3 text-[12.5px] text-muted">
            Perhitungan: gaji pokok + tunjangan + lembur dikurangi potongan telat, potongan lain, BPJS, dan PPh 21. BPJS dan PPh 21 belum dihitung di versi ini sehingga nilainya Rp 0.
        </p>
    </div>
</x-layouts.app>
