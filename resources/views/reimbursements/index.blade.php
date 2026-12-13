<x-layouts.app title="Reimbursement">
    @php
        $labels = ['transport' => 'Transport', 'meal' => 'Makan', 'medicine' => 'Kesehatan', 'office' => 'Perlengkapan', 'other' => 'Lainnya'];
    @endphp
    <x-ui.page-header
        eyebrow="Keuangan"
        title="Reimbursement"
        subtitle="Pengajuan biaya karyawan dan status persetujuannya. Rekap diambil dari data yang sudah disetujui."
    >
        <x-slot:actions>
            @if ($canApprove)
                <a href="{{ route('reimbursements.export') }}" class="btn btn-secondary">
                    <x-icon name="download" :size="16" />
                    Ekspor rekap
                </a>
            @endif
            <a href="{{ route('reimbursements.create') }}" class="btn btn-primary">
                <x-icon name="plus" :size="16" />
                Ajukan biaya
            </a>
        </x-slot:actions>
    </x-ui.page-header>

    <x-ui.card title="Daftar pengajuan" class="mb-5">
        <form method="GET" action="{{ route('reimbursements.index') }}" class="flex flex-wrap items-end gap-3">
            <div class="min-w-[180px] flex-1">
                <x-ui.field label="Status" name="status">
                    <select id="status" name="status" class="select">
                        <option value="">Semua status</option>
                        <option value="menunggu" @selected($status === 'menunggu')>Menunggu</option>
                        <option value="disetujui" @selected($status === 'disetujui')>Disetujui</option>
                        <option value="ditolak" @selected($status === 'ditolak')>Ditolak</option>
                    </select>
                </x-ui.field>
            </div>
            <button type="submit" class="btn btn-secondary">Terapkan</button>
        </form>
    </x-ui.card>

    @if ($rows->isEmpty())
        <x-ui.card>
            <x-ui.empty
                icon="receipt"
                title="Belum ada pengajuan"
                description="Ajukan biaya yang sudah dikeluarkan agar bisa ditinjau oleh admin."
            >
                <x-slot:actions>
                    <a href="{{ route('reimbursements.create') }}" class="btn btn-primary btn-sm">Ajukan biaya</a>
                </x-slot:actions>
            </x-ui.empty>
        </x-ui.card>
    @else
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Karyawan</th>
                        <th>Kategori</th>
                        <th>Nominal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($rows as $row)
                        <tr>
                            <td class="whitespace-nowrap">{{ $row->expense_date->translatedFormat('d F Y') }}</td>
                            <td class="cell-title">{{ $row->employee->name }}</td>
                            <td>{{ $labels[$row->category] ?? $row->category }}</td>
                            <td class="whitespace-nowrap">Rp {{ number_format($row->amount, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge {{ $row->status === 'disetujui' ? 'badge-success' : ($row->status === 'ditolak' ? 'badge-danger' : 'badge-warning') }}">
                                    {{ ucfirst($row->status) }}
                                </span>
                            </td>
                            <td>
                                <div class="flex flex-wrap items-center gap-3">
                                    @if ($row->receipt_path)
                                        <a href="{{ asset('storage/'.$row->receipt_path) }}" target="_blank" rel="noopener" class="row-link">Bukti</a>
                                    @endif
                                    @if ($canApprove && $row->status === 'menunggu')
                                        <form method="POST" action="{{ route('reimbursements.approve', $row) }}">
                                            @csrf
                                            <button type="submit" class="row-link">Setujui</button>
                                        </form>
                                        <form method="POST" action="{{ route('reimbursements.reject', $row) }}" class="flex flex-wrap items-center gap-2">
                                            @csrf
                                            <input type="text" name="approval_note" required maxlength="500" placeholder="Alasan penolakan" aria-label="Alasan penolakan" class="input w-44">
                                            <button type="submit" class="row-link" style="color: var(--danger);">Tolak</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $rows->links() }}
    @endif
</x-layouts.app>
