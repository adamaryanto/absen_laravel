<x-layouts.app title="Ajukan Cuti atau Izin">
    <x-ui.page-header
        eyebrow="Cuti dan izin"
        title="Ajukan cuti atau izin"
        subtitle="Isi tanggal dan alasan. Pengajuan akan menunggu persetujuan atasan atau HR."
    >
        <x-slot:actions>
            <a href="{{ route('leaves.index') }}" class="btn btn-secondary">
                <x-icon name="arrow-left" :size="16" />
                Kembali
            </a>
        </x-slot:actions>
    </x-ui.page-header>

    <form method="POST" action="{{ route('leaves.store') }}" class="max-w-2xl">
        @csrf
        <x-ui.card>
            <div class="muted-box mb-4">
                Sisa cuti tahunan Anda: <span class="num font-semibold" style="color: var(--text);">{{ $employee->annual_leave_balance }} hari</span>. Cuti yang disetujui akan mengurangi saldo ini.
            </div>

            <div class="grid gap-4">
                <x-ui.field label="Jenis pengajuan" name="type">
                    <select id="type" name="type" class="select">
                        <option value="cuti" @selected(old('type') === 'cuti')>Cuti</option>
                        <option value="izin" @selected(old('type') === 'izin')>Izin</option>
                        <option value="sakit" @selected(old('type') === 'sakit')>Sakit</option>
                    </select>
                </x-ui.field>

                <div class="grid gap-4 sm:grid-cols-2">
                    <x-ui.field label="Dari tanggal" name="start_date">
                        <input id="start_date" name="start_date" type="date" required value="{{ old('start_date') }}" class="input">
                    </x-ui.field>
                    <x-ui.field label="Sampai tanggal" name="end_date">
                        <input id="end_date" name="end_date" type="date" required value="{{ old('end_date') }}" class="input">
                    </x-ui.field>
                </div>

                <x-ui.field label="Alasan" name="reason">
                    <textarea id="reason" name="reason" required rows="4" class="textarea" placeholder="Tuliskan alasan pengajuan">{{ old('reason') }}</textarea>
                </x-ui.field>
            </div>

            <div class="mt-5 flex flex-wrap items-center gap-2">
                <button type="submit" class="btn btn-primary">
                    <x-icon name="check" :size="16" />
                    Kirim pengajuan
                </button>
                <a href="{{ route('leaves.index') }}" class="btn btn-ghost">Batal</a>
            </div>
        </x-ui.card>
    </form>
</x-layouts.app>
