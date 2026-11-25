@php($editing = $shift->exists)

<x-layouts.app :title="$editing ? 'Ubah Shift' : 'Tambah Shift'">
    <x-ui.page-header
        eyebrow="Shift dan jam kerja"
        :title="$editing ? 'Ubah shift' : 'Tambah shift'"
        subtitle="Tentukan jam masuk, jam pulang, istirahat, dan toleransi keterlambatan."
    >
        <x-slot:actions>
            <a href="{{ route('shifts.index') }}" class="btn btn-secondary">
                <x-icon name="arrow-left" :size="16" />
                Kembali
            </a>
        </x-slot:actions>
    </x-ui.page-header>

    <form method="POST" action="{{ $editing ? route('shifts.update', $shift) : route('shifts.store') }}" class="max-w-2xl">
        @csrf
        @if ($editing)
            @method('PUT')
        @endif

        <x-ui.card>
            <div class="grid gap-4">
                <x-ui.field label="Nama shift" name="name">
                    <input id="name" name="name" required value="{{ old('name', $shift->name) }}" class="input" placeholder="Shift pagi">
                </x-ui.field>

                <div class="grid gap-4 sm:grid-cols-2">
                    <x-ui.field label="Jam masuk" name="start_time">
                        <input id="start_time" name="start_time" type="time" required value="{{ old('start_time', $shift->start_time ? \Carbon\Carbon::parse($shift->start_time)->format('H:i') : '') }}" class="input num">
                    </x-ui.field>
                    <x-ui.field label="Jam pulang" name="end_time">
                        <input id="end_time" name="end_time" type="time" required value="{{ old('end_time', $shift->end_time ? \Carbon\Carbon::parse($shift->end_time)->format('H:i') : '') }}" class="input num">
                    </x-ui.field>
                    <x-ui.field label="Istirahat mulai" name="break_start">
                        <input id="break_start" name="break_start" type="time" value="{{ old('break_start', $shift->break_start ? \Carbon\Carbon::parse($shift->break_start)->format('H:i') : '') }}" class="input num">
                    </x-ui.field>
                    <x-ui.field label="Istirahat selesai" name="break_end">
                        <input id="break_end" name="break_end" type="time" value="{{ old('break_end', $shift->break_end ? \Carbon\Carbon::parse($shift->break_end)->format('H:i') : '') }}" class="input num">
                    </x-ui.field>
                </div>

                <x-ui.field label="Toleransi telat (menit)" name="grace_late_minutes">
                    <input id="grace_late_minutes" name="grace_late_minutes" type="number" min="0" max="60" value="{{ old('grace_late_minutes', $shift->grace_late_minutes ?? 10) }}" class="input num" style="max-width: 180px;">
                </x-ui.field>

                <label class="checkbox-row">
                    <input type="checkbox" name="is_night" value="1" @checked(old('is_night', $shift->is_night))>
                    Shift malam (melewati tengah malam)
                </label>
            </div>

            <div class="mt-5 flex flex-wrap items-center gap-2">
                <button type="submit" class="btn btn-primary">
                    <x-icon name="check" :size="16" />
                    Simpan shift
                </button>
                <a href="{{ route('shifts.index') }}" class="btn btn-ghost">Batal</a>
            </div>
        </x-ui.card>
    </form>
</x-layouts.app>
