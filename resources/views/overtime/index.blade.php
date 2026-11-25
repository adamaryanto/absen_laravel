<x-layouts.app title="Lembur">
    <x-ui.page-header
        eyebrow="Jam lembur"
        title="Lembur"
        subtitle="Pengajuan dan persetujuan lembur dari aplikasi. Lembur yang disetujui langsung dipakai untuk menghitung gaji."
    >
        <x-slot:actions>
            <a href="{{ route('overtime.create') }}" class="btn btn-primary">
                <x-icon name="plus" :size="16" />
                Ajukan lembur
            </a>
        </x-slot:actions>
    </x-ui.page-header>

    @if ($items->isEmpty())
        <x-ui.card>
            <x-ui.empty
                icon="timer"
                title="Belum ada pengajuan lembur"
                description="Pengajuan lembur yang dikirim karyawan akan muncul di sini beserta status persetujuannya."
            >
                <x-slot:actions>
                    <a href="{{ route('overtime.create') }}" class="btn btn-primary btn-sm">Ajukan sekarang</a>
                </x-slot:actions>
            </x-ui.empty>
        </x-ui.card>
    @else
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Karyawan</th>
                        <th>Tanggal</th>
                        <th>Jam lembur</th>
                        <th>Alasan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($items as $overtime)
                        <tr>
                            <td class="cell-title">{{ $overtime->employee->name }}</td>
                            <td class="whitespace-nowrap">{{ $overtime->date->translatedFormat('d M Y') }}</td>
                            <td class="num whitespace-nowrap">
                                {{ \Carbon\Carbon::parse($overtime->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($overtime->end_time)->format('H:i') }}
                                <p class="text-[12px] text-subtle">{{ $overtime->minutes() }} menit</p>
                            </td>
                            <td class="max-w-[240px]"><span class="text-[13px]">{{ Str::limit($overtime->reason, 80) }}</span></td>
                            <td>
                                <x-ui.status :status="$overtime->status" />
                                @if ($overtime->approval_note)
                                    <p class="mt-1 text-[11.5px] text-subtle">{{ $overtime->approval_note }}</p>
                                @endif
                            </td>
                            <td>
                                @if (auth()->user()->isAdmin() && $overtime->status === 'menunggu')
                                    <div class="flex flex-wrap gap-2">
                                        <form method="POST" action="{{ route('overtime.approve', $overtime) }}">
                                            @csrf
                                            <button type="submit" class="btn btn-success btn-sm">Setujui</button>
                                        </form>
                                        <form method="POST" action="{{ route('overtime.reject', $overtime) }}" onsubmit="return confirm('Tolak pengajuan lembur ini?')">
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
        {{ $items->links() }}
    @endif
</x-layouts.app>
