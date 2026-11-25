<x-layouts.app title="Cuti dan Izin">
    <x-ui.page-header
        eyebrow="Cuti dan izin"
        title="Cuti dan Izin"
        subtitle="Karyawan mengajukan dari sini, atasan atau HR menyetujui, dan statusnya langsung tercatat di rekap kehadiran."
    >
        <x-slot:actions>
            <a href="{{ route('leaves.create') }}" class="btn btn-primary">
                <x-icon name="plus" :size="16" />
                Ajukan cuti atau izin
            </a>
        </x-slot:actions>
    </x-ui.page-header>

    @if ($leaves->isEmpty())
        <x-ui.card>
            <x-ui.empty
                icon="calendar"
                title="Belum ada pengajuan cuti atau izin"
                description="Pengajuan yang dikirim karyawan akan muncul di sini beserta status persetujuannya."
            >
                <x-slot:actions>
                    <a href="{{ route('leaves.create') }}" class="btn btn-primary btn-sm">Ajukan sekarang</a>
                </x-slot:actions>
            </x-ui.empty>
        </x-ui.card>
    @else
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Karyawan</th>
                        <th>Jenis</th>
                        <th>Tanggal</th>
                        <th>Alasan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($leaves as $leave)
                        <tr>
                            <td class="cell-title">{{ $leave->employee->name }}</td>
                            <td><span class="badge badge-neutral">{{ ucfirst($leave->type) }}</span></td>
                            <td class="whitespace-nowrap">
                                {{ $leave->start_date->translatedFormat('d M') }} - {{ $leave->end_date->translatedFormat('d M Y') }}
                                <p class="text-[12px] text-subtle">{{ $leave->days() }} hari</p>
                            </td>
                            <td class="max-w-[240px]">
                                <span class="text-[13px]">{{ Str::limit($leave->reason, 80) }}</span>
                            </td>
                            <td>
                                <x-ui.status :status="$leave->status" />
                                @if ($leave->approval_note)
                                    <p class="mt-1 text-[11.5px] text-subtle">{{ $leave->approval_note }}</p>
                                @endif
                            </td>
                            <td>
                                @if (auth()->user()->isAdmin() && $leave->status === 'menunggu')
                                    <div class="flex flex-wrap gap-2">
                                        <form method="POST" action="{{ route('leaves.approve', $leave) }}">
                                            @csrf
                                            <button type="submit" class="btn btn-success btn-sm">Setujui</button>
                                        </form>
                                        <form method="POST" action="{{ route('leaves.reject', $leave) }}" onsubmit="return confirm('Tolak pengajuan ini?')">
                                            @csrf
                                            <input type="hidden" name="approval_note" value="Ditolak admin.">
                                            <button type="submit" class="btn btn-danger btn-sm">Tolak</button>
                                        </form>
                                    </div>
                                @else
                                    <span class="text-subtle">-</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $leaves->links() }}
    @endif
</x-layouts.app>
