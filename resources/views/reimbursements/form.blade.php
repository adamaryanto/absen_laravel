<x-layouts.app title="Ajukan Reimbursement">
    <x-ui.page-header
        eyebrow="Keuangan"
        title="Ajukan reimbursement"
        subtitle="Isi sesuai bukti pengeluaran yang Anda miliki."
    >
        <x-slot:actions>
            <a href="{{ route('reimbursements.index') }}" class="btn btn-secondary">
                <x-icon name="arrow-left" :size="16" />
                Kembali
            </a>
        </x-slot:actions>
    </x-ui.page-header>

    <form method="POST" action="{{ route('reimbursements.store') }}" enctype="multipart/form-data" class="max-w-xl">
        @csrf

        <x-ui.card>
            <div class="grid gap-4">
                @if ($canApprove)
                    <x-ui.field label="Karyawan" name="employee_id">
                        <select id="employee_id" name="employee_id" class="select" required>
                            @foreach ($employees as $employee)
                                <option value="{{ $employee->id }}" @selected(old('employee_id') == $employee->id)>{{ $employee->name }}</option>
                            @endforeach
                        </select>
                    </x-ui.field>
                @endif
                <x-ui.field label="Kategori biaya" name="category">
                    <select id="category" name="category" class="select" required>
                        <option value="">Pilih kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category }}" @selected(old('category') === $category)>{{ ucfirst($category) }}</option>
                        @endforeach
                    </select>
                </x-ui.field>
                <x-ui.field label="Nominal" name="amount" hint="Angka tanpa titik atau koma.">
                    <input id="amount" name="amount" type="number" min="1" required value="{{ old('amount') }}" class="input" placeholder="150000">
                </x-ui.field>
                <x-ui.field label="Tanggal pengeluaran" name="expense_date">
                    <input id="expense_date" name="expense_date" type="date" required value="{{ old('expense_date', now()->toDateString()) }}" class="input">
                </x-ui.field>
                <x-ui.field label="Keterangan" name="description">
                    <textarea id="description" name="description" rows="3" maxlength="1000" required class="input" placeholder="Tuliskan keperluan pengeluaran ini">{{ old('description') }}</textarea>
                </x-ui.field>
                <x-ui.field label="Bukti" name="receipt" hint="Opsional. JPG, PNG, atau PDF, maksimal 2 MB.">
                    <input id="receipt" name="receipt" type="file" accept=".jpg,.jpeg,.png,.pdf" class="input">
                </x-ui.field>
            </div>

            <div class="mt-5 flex flex-wrap items-center gap-2">
                <button type="submit" class="btn btn-primary">
                    <x-icon name="check" :size="16" />
                    Kirim pengajuan
                </button>
                <a href="{{ route('reimbursements.index') }}" class="btn btn-ghost">Batal</a>
            </div>
        </x-ui.card>
    </form>
</x-layouts.app>
