@php($editing = $employee->exists)

<x-layouts.app :title="$editing ? 'Ubah Karyawan' : 'Tambah Karyawan'">
    <x-ui.page-header
        eyebrow="HRIS"
        :title="$editing ? 'Ubah data karyawan' : 'Tambah karyawan'"
        subtitle="Data ini dipakai bersama oleh absensi, cuti, shift, dan payroll."
    >
        <x-slot:actions>
            <a href="{{ route('employees.index') }}" class="btn btn-secondary">
                <x-icon name="arrow-left" :size="16" />
                Kembali
            </a>
        </x-slot:actions>
    </x-ui.page-header>

    @if ($branches->isEmpty() || $departments->isEmpty())
        <div class="alert alert-info mb-5" role="status">
            <x-icon name="info" :size="18" />
            <span>Lengkapi kantor cabang dan bagian terlebih dahulu agar karyawan bisa ditempatkan. <a href="{{ route('branches.index') }}" class="underline font-semibold">Kelola cabang</a> atau <a href="{{ route('departments.index') }}" class="underline font-semibold">kelola bagian</a>.</span>
        </div>
    @endif

    <form method="POST" action="{{ $editing ? route('employees.update', $employee) : route('employees.store') }}" class="space-y-5">
        @csrf
        @if ($editing)
            @method('PUT')
        @endif

        <x-ui.card title="Identitas">
            <div class="grid gap-4 md:grid-cols-2">
                <x-ui.field label="Nama lengkap" name="name">
                    <input id="name" name="name" required value="{{ old('name', $employee->name) }}" class="input">
                </x-ui.field>
                <x-ui.field label="Nomor karyawan" name="employee_no" hint="Kosongkan untuk dibuat otomatis.">
                    <input id="employee_no" name="employee_no" value="{{ old('employee_no', $employee->employee_no) }}" class="input num" placeholder="EMP-001">
                </x-ui.field>
                <x-ui.field label="Email" name="email" hint="Jika diisi, akun login karyawan dibuat otomatis.">
                    <input id="email" name="email" type="email" value="{{ old('email', $employee->email) }}" class="input" placeholder="nama@perusahaan.id">
                </x-ui.field>
                <x-ui.field label="Telepon" name="phone">
                    <input id="phone" name="phone" value="{{ old('phone', $employee->phone) }}" class="input">
                </x-ui.field>
            </div>
        </x-ui.card>

        <x-ui.card title="Akun login">
            <x-slot:actions>
                @if (auth()->user()->hasPermission('tenant_roles'))
                    <a href="{{ route('tenant-roles.index') }}" class="btn btn-secondary">
                        <x-icon name="users" :size="16" />
                        Kelola peran
                    </a>
                @endif
            </x-slot:actions>

            @php($scope = old('scope_type', $employee->user?->scope_type ?? 'all'))
            <p class="text-muted text-[13px]">Isi email untuk membuat atau mengubah akun login. Kata sandi boleh dikosongkan saat menambah, atau saat mengedit jika tidak ingin mengganti.</p>
            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                <x-ui.field label="Peran" name="role_id" hint="Kosongkan untuk memakai peran Staff.">
                    <select id="role_id" name="role_id" class="select">
                        <option value="">Staff (default)</option>
                        @foreach ($roles as $role)
                            <option value="{{ $role->id }}" @selected(old('role_id', $employee->user?->tenant_role_id) == $role->id)>{{ $role->name }}</option>
                        @endforeach
                    </select>
                </x-ui.field>
                <x-ui.field label="Batasan data" name="scope_type" hint="Menentukan data mana saja yang bisa dilihat akun ini.">
                    <select id="scope_type" name="scope_type" class="select">
                        @foreach ($scopeTypes as $value => $label)
                            <option value="{{ $value }}" @selected($scope === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </x-ui.field>
                <div data-scope-group="branch" style="display: {{ $scope === 'branch' ? 'block' : 'none' }};">
                    <x-ui.field label="Cabang" name="scope_id">
                        <select id="scope_branch" name="scope_id" class="select" @disabled($scope !== 'branch')>
                            @foreach ($branches as $branch)
                                <option value="{{ $branch->id }}" @selected(old('scope_id', $employee->user?->scope_id) == $branch->id)>{{ $branch->name }}</option>
                            @endforeach
                        </select>
                    </x-ui.field>
                </div>
                <div data-scope-group="department" style="display: {{ $scope === 'department' ? 'block' : 'none' }};">
                    <x-ui.field label="Bagian" name="scope_id">
                        <select id="scope_department" name="scope_id" class="select" @disabled($scope !== 'department')>
                            @foreach ($departments as $department)
                                <option value="{{ $department->id }}" @selected(old('scope_id', $employee->user?->scope_id) == $department->id)>{{ $department->name }}</option>
                            @endforeach
                        </select>
                    </x-ui.field>
                </div>
                <div data-scope-group="supervisor" style="display: {{ $scope === 'supervisor' ? 'block' : 'none' }};">
                    <x-ui.field label="Atasan" name="scope_id">
                        <select id="scope_supervisor" name="scope_id" class="select" @disabled($scope !== 'supervisor')>
                            @foreach ($supervisors as $supervisor)
                                <option value="{{ $supervisor->id }}" @selected(old('scope_id', $employee->user?->scope_id) == $supervisor->id)>{{ $supervisor->name }}</option>
                            @endforeach
                        </select>
                    </x-ui.field>
                </div>
                <x-ui.field label="Kata sandi" name="password" hint="Kosongkan untuk kata sandi otomatis.">
                    <input id="password" name="password" type="password" autocomplete="new-password" class="input" placeholder="Minimal 8 karakter">
                </x-ui.field>
                <x-ui.field label="Ulangi kata sandi" name="password_confirmation">
                    <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" class="input">
                </x-ui.field>
            </div>
        </x-ui.card>

        <x-ui.card title="Penempatan">
            <div class="grid gap-4 md:grid-cols-2">
                <x-ui.field label="Nama jabatan" name="position" hint="Teks bebas yang tampil di data karyawan.">
                    <input id="position" name="position" value="{{ old('position', $employee->position) }}" class="input" placeholder="Staff Produksi">
                </x-ui.field>
                <x-ui.field label="Jabatan dalam struktur" name="position_id" hint="Opsional. Pilih dari daftar jabatan yang sudah dibuat.">
                    <select id="position_id" name="position_id" class="select">
                        <option value="">Belum dipetakan</option>
                        @foreach ($positions as $position)
                            <option value="{{ $position->id }}" @selected(old('position_id', $employee->position_id) == $position->id)>{{ $position->name }}</option>
                        @endforeach
                    </select>
                </x-ui.field>
                <x-ui.field label="Status kepegawaian" name="status">
                    <select id="status" name="status" class="select">
                        <option value="aktif" @selected(old('status', $employee->status ?? 'aktif') === 'aktif')>Aktif</option>
                        <option value="nonaktif" @selected(old('status', $employee->status) === 'nonaktif')>Nonaktif</option>
                    </select>
                </x-ui.field>
                <x-ui.field label="Cabang" name="branch_id">
                    <select id="branch_id" name="branch_id" required class="select">
                        @foreach ($branches as $branch)
                            <option value="{{ $branch->id }}" @selected(old('branch_id', $employee->branch_id) == $branch->id)>{{ $branch->name }}</option>
                        @endforeach
                    </select>
                </x-ui.field>
                <x-ui.field label="Bagian" name="department_id">
                    <select id="department_id" name="department_id" required class="select">
                        @foreach ($departments as $department)
                            <option value="{{ $department->id }}" @selected(old('department_id', $employee->department_id) == $department->id)>{{ $department->name }}</option>
                        @endforeach
                    </select>
                </x-ui.field>
                <x-ui.field label="Shift" name="shift_id" hint="Shift menentukan jam masuk, toleransi telat, dan lembur.">
                    <select id="shift_id" name="shift_id" class="select">
                        <option value="">Belum diatur</option>
                        @foreach ($shifts as $shift)
                            <option value="{{ $shift->id }}" @selected(old('shift_id', $employee->shift_id) == $shift->id)>{{ $shift->name }}</option>
                        @endforeach
                    </select>
                </x-ui.field>
                <x-ui.field label="Atasan langsung" name="supervisor_id" hint="Dipakai untuk hak akses peran Supervisi.">
                    <select id="supervisor_id" name="supervisor_id" class="select">
                        <option value="">Tidak ada</option>
                        @foreach ($supervisors as $supervisor)
                            <option value="{{ $supervisor->id }}" @selected(old('supervisor_id', $employee->supervisor_id) == $supervisor->id)>{{ $supervisor->name }}</option>
                        @endforeach
                    </select>
                </x-ui.field>
                <x-ui.field label="Tanggal masuk" name="join_date">
                    <input id="join_date" name="join_date" type="date" value="{{ old('join_date', $employee->join_date?->format('Y-m-d')) }}" class="input">
                </x-ui.field>
                <x-ui.field label="PIN absensi" name="pin">
                    <input id="pin" name="pin" value="{{ old('pin', $employee->pin) }}" class="input num" placeholder="Opsional">
                </x-ui.field>
            </div>
        </x-ui.card>

        <x-ui.card title="Kompensasi">
            <div class="grid gap-4 md:grid-cols-2">
                <x-ui.rupiah label="Gaji pokok per bulan (Rp)" name="basic_salary" :value="$employee->basic_salary" :required="true" />
                <x-ui.rupiah label="Tunjangan transport per bulan (Rp)" name="allowance_transport" :value="$employee->allowance_transport" />
                <x-ui.rupiah label="Tunjangan makan per bulan (Rp)" name="allowance_meal" :value="$employee->allowance_meal" />
                <x-ui.field label="Sisa cuti tahunan (hari)" name="annual_leave_balance">
                    <input id="annual_leave_balance" name="annual_leave_balance" type="number" min="0" value="{{ old('annual_leave_balance', $employee->annual_leave_balance ?? 12) }}" class="input num">
                </x-ui.field>
            </div>
        </x-ui.card>

        <div class="flex flex-wrap items-center gap-2">
            <button type="submit" class="btn btn-primary">
                <x-icon name="check" :size="16" />
                {{ $editing ? 'Simpan perubahan' : 'Simpan karyawan' }}
            </button>
            <a href="{{ route('employees.index') }}" class="btn btn-ghost">Batal</a>
        </div>
    </form>
</x-layouts.app>

<script>
    (function () {
        const select = document.getElementById('scope_type');
        if (! select) {
            return;
        }

        const groups = document.querySelectorAll('[data-scope-group]');

        function sync() {
            groups.forEach(function (group) {
                const active = group.dataset.scopeGroup === select.value;
                group.style.display = active ? 'block' : 'none';
                group.querySelector('select').disabled = ! active;
            });
        }

        select.addEventListener('change', sync);
        sync();
    })();
</script>
