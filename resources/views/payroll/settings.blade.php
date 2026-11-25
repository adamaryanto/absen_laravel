<x-layouts.app title="Pengaturan Payroll">
    <x-ui.page-header
        eyebrow="Payroll otomatis"
        title="Pengaturan Payroll"
        subtitle="Atur potongan telat, tarif lembur, dan opsi perhitungan yang dipakai saat gaji dihitung."
    >
        <x-slot:actions>
            <a href="{{ route('payroll.index') }}" class="btn btn-secondary">
                <x-icon name="arrow-left" :size="16" />
                Kembali ke payroll
            </a>
        </x-slot:actions>
    </x-ui.page-header>

    <form method="POST" action="{{ route('payroll.settings.update') }}" class="max-w-3xl space-y-5">
        @csrf

        <x-ui.card title="Potongan dan lembur">
            <div class="grid gap-4 md:grid-cols-2">
                <x-ui.field label="Potongan telat per menit (Rp)" name="late_deduction_per_minute">
                    <input id="late_deduction_per_minute" name="late_deduction_per_minute" type="number" min="0" required value="{{ old('late_deduction_per_minute', $settings->late_deduction_per_minute) }}" class="input num">
                </x-ui.field>
                <x-ui.field label="Pembagi tarif lembur per jam" name="overtime_rate_divisor" hint="Tarif lembur per jam = gaji pokok dibagi angka ini. Standar 173.">
                    <input id="overtime_rate_divisor" name="overtime_rate_divisor" type="number" min="1" required value="{{ old('overtime_rate_divisor', $settings->overtime_rate_divisor) }}" class="input num">
                </x-ui.field>
            </div>
        </x-ui.card>

        <x-ui.card title="BPJS dan PPh 21">
            <div class="muted-box">
                <p class="font-semibold" style="color: var(--text);">Belum dihitung di versi ini</p>
                <p class="mt-1">Kolom dan pengaturannya sudah disiapkan, tetapi nilai BPJS dan PPh 21 tetap Rp 0 sampai modul perpajakan dibangun. Jangan menganggap slip sudah termasuk BPJS atau pajak.</p>
            </div>

            <label class="checkbox-row mt-4">
                <input type="checkbox" name="bpjs_enabled" value="1" @checked(old('bpjs_enabled', $settings->bpjs_enabled))>
                Aktifkan perhitungan BPJS (akan aktif setelah modul BPJS tersedia)
            </label>

            <div class="mt-4 grid gap-4 md:grid-cols-2">
                <x-ui.field label="BPJS Kesehatan (%)" name="bpjs_health_percent">
                    <input id="bpjs_health_percent" name="bpjs_health_percent" type="number" step="0.01" min="0" max="20" value="{{ old('bpjs_health_percent', $settings->bpjs_health_percent) }}" class="input num">
                </x-ui.field>
                <x-ui.field label="BPJS Ketenagakerjaan (%)" name="bpjs_employment_percent">
                    <input id="bpjs_employment_percent" name="bpjs_employment_percent" type="number" step="0.01" min="0" max="20" value="{{ old('bpjs_employment_percent', $settings->bpjs_employment_percent) }}" class="input num">
                </x-ui.field>
            </div>

            <label class="checkbox-row mt-4">
                <input type="checkbox" name="pph21_enabled" value="1" @checked(old('pph21_enabled', $settings->pph21_enabled))>
                Aktifkan perhitungan PPh 21 (akan aktif setelah modul pajak tersedia)
            </label>
        </x-ui.card>

        <x-ui.card title="Absen pulang otomatis">
            <label class="checkbox-row">
                <input type="checkbox" name="auto_checkout_enabled" value="1" @checked(old('auto_checkout_enabled', $settings->auto_checkout_enabled))>
                Aktifkan absen pulang otomatis
            </label>
            <div class="mt-4 max-w-xs">
                <x-ui.field label="Jam absen pulang otomatis" name="auto_checkout_time">
                    <input id="auto_checkout_time" name="auto_checkout_time" type="time" value="{{ old('auto_checkout_time', $settings->auto_checkout_time ? \Carbon\Carbon::parse($settings->auto_checkout_time)->format('H:i') : '') }}" class="input num">
                </x-ui.field>
            </div>
        </x-ui.card>

        <div class="flex flex-wrap items-center gap-2">
            <button type="submit" class="btn btn-primary">
                <x-icon name="check" :size="16" />
                Simpan pengaturan
            </button>
            <a href="{{ route('payroll.index') }}" class="btn btn-ghost">Batal</a>
        </div>
    </form>
</x-layouts.app>
