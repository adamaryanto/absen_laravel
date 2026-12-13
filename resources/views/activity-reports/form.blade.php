<x-layouts.app title="Tulis Laporan Aktivitas">
    <x-ui.page-header
        eyebrow="Keuangan dan kinerja"
        title="Tulis laporan aktivitas"
        subtitle="Catat pekerjaan yang selesai dikerjakan pada tanggal tertentu."
    >
        <x-slot:actions>
            <a href="{{ route('activity-reports.index') }}" class="btn btn-secondary">
                <x-icon name="arrow-left" :size="16" />
                Kembali
            </a>
        </x-slot:actions>
    </x-ui.page-header>

    <form method="POST" action="{{ route('activity-reports.store') }}" class="max-w-xl">
        @csrf

        <x-ui.card>
            <div class="grid gap-4">
                @if ($employees->isNotEmpty())
                    <x-ui.field label="Karyawan" name="employee_id">
                        <select id="employee_id" name="employee_id" class="select" required>
                            @foreach ($employees as $employee)
                                <option value="{{ $employee->id }}" @selected(old('employee_id') == $employee->id)>{{ $employee->name }}</option>
                            @endforeach
                        </select>
                    </x-ui.field>
                @endif
                <x-ui.field label="Tanggal aktivitas" name="activity_date">
                    <input id="activity_date" name="activity_date" type="date" required value="{{ old('activity_date', now()->toDateString()) }}" class="input">
                </x-ui.field>
                <x-ui.field label="Judul aktivitas" name="title">
                    <input id="title" name="title" type="text" required maxlength="255" value="{{ old('title') }}" class="input" placeholder="Menyiapkan laporan bulanan">
                </x-ui.field>
                <x-ui.field label="Keterangan" name="description">
                    <textarea id="description" name="description" rows="4" maxlength="2000" required class="input" placeholder="Apa yang dikerjakan dan hasilnya">{{ old('description') }}</textarea>
                </x-ui.field>
                <x-ui.field label="Durasi (menit)" name="minutes" hint="Opsional. Isi bila durasinya tercatat.">
                    <input id="minutes" name="minutes" type="number" min="0" max="1440" value="{{ old('minutes') }}" class="input" placeholder="90">
                </x-ui.field>
            </div>

            <div class="mt-5 flex flex-wrap items-center gap-2">
                <button type="submit" class="btn btn-primary">
                    <x-icon name="check" :size="16" />
                    Simpan laporan
                </button>
                <a href="{{ route('activity-reports.index') }}" class="btn btn-ghost">Batal</a>
            </div>
        </x-ui.card>
    </form>
</x-layouts.app>
