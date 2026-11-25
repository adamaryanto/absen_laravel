<x-layouts.app title="Ajukan Lembur">
    <x-ui.page-header
        eyebrow="Jam lembur"
        title="Ajukan lembur"
        subtitle="Lembur yang disetujui masuk ke perhitungan gaji periode yang sama."
    >
        <x-slot:actions>
            <a href="{{ route('overtime.index') }}" class="btn btn-secondary">
                <x-icon name="arrow-left" :size="16" />
                Kembali
            </a>
        </x-slot:actions>
    </x-ui.page-header>

    <form method="POST" action="{{ route('overtime.store') }}" class="max-w-2xl">
        @csrf
        <x-ui.card>
            <div class="muted-box mb-4">
                Lembur dari absensi (pulang lewat jam shift) dihitung otomatis dan tidak perlu diajukan di sini. Form ini untuk lembur yang direncanakan.
            </div>

            <div class="grid gap-4">
                <x-ui.field label="Tanggal" name="date">
                    <input id="date" name="date" type="date" required value="{{ old('date') }}" class="input">
                </x-ui.field>

                <div class="grid gap-4 sm:grid-cols-2">
                    <x-ui.field label="Mulai" name="start_time">
                        <input id="start_time" name="start_time" type="time" required value="{{ old('start_time') }}" class="input num">
                    </x-ui.field>
                    <x-ui.field label="Selesai" name="end_time">
                        <input id="end_time" name="end_time" type="time" required value="{{ old('end_time') }}" class="input num">
                    </x-ui.field>
                </div>

                <x-ui.field label="Alasan" name="reason">
                    <textarea id="reason" name="reason" required rows="4" class="textarea" placeholder="Tuliskan pekerjaan yang dikerjakan saat lembur">{{ old('reason') }}</textarea>
                </x-ui.field>
            </div>

            <div class="mt-5 flex flex-wrap items-center gap-2">
                <button type="submit" class="btn btn-primary">
                    <x-icon name="check" :size="16" />
                    Kirim pengajuan
                </button>
                <a href="{{ route('overtime.index') }}" class="btn btn-ghost">Batal</a>
            </div>
        </x-ui.card>
    </form>
</x-layouts.app>
