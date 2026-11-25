<x-layouts.app title="Slip Gaji Saya">
    <x-ui.page-header
        eyebrow="Employee self service"
        title="Slip Gaji Saya"
        subtitle="Slip muncul setelah Admin HR menghitung payroll periode berjalan."
    />

    @if ($payrolls->isEmpty())
        <x-ui.card>
            <x-ui.empty
                icon="wallet"
                title="Belum ada slip gaji untuk Anda"
                description="Slip akan tersedia setelah payroll dihitung dan diterbitkan oleh HR."
            />
        </x-ui.card>
    @else
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Periode</th>
                        <th>Hadir</th>
                        <th>Total diterima</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($payrolls as $payroll)
                        <tr>
                            <td class="num cell-title">{{ $payroll->period }}</td>
                            <td class="num">{{ $payroll->present_days }} hari</td>
                            <td class="num font-semibold">Rp {{ number_format($payroll->total_pay, 0, ',', '.') }}</td>
                            <td><x-ui.status :status="$payroll->status" /></td>
                            <td><a href="{{ route('ess.slip', $payroll) }}" class="row-link">Lihat slip</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $payrolls->links() }}
    @endif
</x-layouts.app>
