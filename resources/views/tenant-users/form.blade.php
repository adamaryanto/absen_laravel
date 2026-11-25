@php
    $editing = $user->exists;
    $selectedRoleId = old('role_id', $user->tenant_role_id ?? ($roles->first()?->id ?? '__custom__'));
    $selectedPermissions = old('permissions', $user->tenantRole?->permissions ?? []);
    $currentRoleName = old('role', $user->role ?? ($roles->first()?->name ?? 'Karyawan'));
    $isCustomRole = (string) $selectedRoleId === '__custom__';
    $scopeType = old('scope_type', $user->scope_type ?? 'all');
    $scopeId = old('scope_id', $user->scope_id);
@endphp

<x-layouts.app :title="$editing ? 'Ubah Pengguna' : 'Tambah Pengguna'">
    <x-ui.page-header
        eyebrow="Manajemen SDM"
        :title="$editing ? 'Ubah pengguna' : 'Tambah pengguna'"
        subtitle="Pilih peran, lalu tentukan hak aksesnya. Hak akses berlaku untuk semua pengguna dengan peran yang sama."
    >
        <x-slot:actions>
            <a href="{{ route('tenant-users.index') }}" class="btn btn-secondary">
                <x-icon name="arrow-left" :size="16" />
                Kembali
            </a>
        </x-slot:actions>
    </x-ui.page-header>

    <form method="POST" action="{{ $editing ? route('tenant-users.update', $user) : route('tenant-users.store') }}" class="max-w-2xl">
        @csrf
        @if ($editing)
            @method('PUT')
        @endif

        <x-ui.card>
            <div class="grid gap-4">
                <div class="grid gap-4 sm:grid-cols-2">
                    <x-ui.field label="Nama lengkap" name="name">
                        <input id="name" name="name" required value="{{ old('name', $user->name) }}" class="input">
                    </x-ui.field>
                    <x-ui.field label="Nomor WhatsApp" name="phone">
                        <input id="phone" name="phone" value="{{ old('phone', $user->phone) }}" class="input">
                    </x-ui.field>
                </div>
                <x-ui.field label="Email" name="email">
                    <input id="email" name="email" type="email" required value="{{ old('email', $user->email) }}" class="input">
                </x-ui.field>

                <div class="field">
                    <label class="field-label" for="role-id">Nama peran</label>
                    <select id="role-id" name="role_id" class="select" data-role-select>
                        @foreach ($roles as $role)
                            <option
                                value="{{ $role->id }}"
                                data-permissions="{{ json_encode($role->permissions ?? []) }}"
                                data-admin="{{ $role->is_admin ? '1' : '0' }}"
                                @selected((string) $selectedRoleId === (string) $role->id)
                            >{{ $role->name }}</option>
                        @endforeach
                        <option value="__custom__" data-permissions="[]" data-admin="0" @selected($isCustomRole)>Lainnya, tambah role baru</option>
                    </select>
                    <div class="mt-2" data-role-custom-wrap style="{{ $isCustomRole ? '' : 'display: none;' }}">
                        <input id="role-custom" type="text" class="input" placeholder="Tulis nama peran baru" value="{{ $isCustomRole ? $currentRoleName : '' }}" data-role-custom>
                    </div>
                    <input type="hidden" name="role" value="{{ $currentRoleName }}" data-role-name>
                    <p class="field-hint">Memilih peran yang ada akan mengubah hak akses peran tersebut untuk semua penggunanya.</p>
                    @error('role')
                        <p class="field-error" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <div class="field">
                    <label class="field-label" for="scope-type">Batasan data</label>
                    <select id="scope-type" name="scope_type" class="select" data-scope-select>
                        <option value="all" @selected($scopeType === 'all')>Semua data perusahaan</option>
                        <option value="branch" @selected($scopeType === 'branch')>Cabang tertentu</option>
                        <option value="department" @selected($scopeType === 'department')>Departemen tertentu</option>
                        <option value="supervisor" @selected($scopeType === 'supervisor')>Karyawan di bawah supervisi</option>
                    </select>
                    <p class="field-hint">Dipakai untuk Kepala Cabang, Kepala Departemen, dan Supervisi.</p>
                </div>

                <div class="field" data-scope-target="branch" style="{{ $scopeType === 'branch' ? '' : 'display: none;' }}">
                    <label class="field-label" for="scope-branch">Cabang</label>
                    <select id="scope-branch" name="scope_id" class="select" data-scope-input @disabled($scopeType !== 'branch')>
                        @foreach ($branches as $branch)
                            <option value="{{ $branch->id }}" @selected($scopeType === 'branch' && $scopeId == $branch->id)>{{ $branch->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="field" data-scope-target="department" style="{{ $scopeType === 'department' ? '' : 'display: none;' }}">
                    <label class="field-label" for="scope-department">Departemen</label>
                    <select id="scope-department" name="scope_id" class="select" data-scope-input @disabled($scopeType !== 'department')>
                        @foreach ($departments as $department)
                            <option value="{{ $department->id }}" @selected($scopeType === 'department' && $scopeId == $department->id)>{{ $department->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="field" data-scope-target="supervisor" style="{{ $scopeType === 'supervisor' ? '' : 'display: none;' }}">
                    <label class="field-label" for="scope-supervisor">Atasan supervisi</label>
                    <select id="scope-supervisor" name="scope_id" class="select" data-scope-input @disabled($scopeType !== 'supervisor')>
                        @foreach ($supervisors as $supervisor)
                            <option value="{{ $supervisor->id }}" @selected($scopeType === 'supervisor' && $scopeId == $supervisor->id)>{{ $supervisor->name }}</option>
                        @endforeach
                    </select>
                </div>

                <fieldset class="field">
                    <legend class="field-label">Hak akses peran ini</legend>
                    <div class="grid gap-2 sm:grid-cols-2">
                        @foreach ($permissions as $key => $label)
                            <label class="checkbox-row">
                                <input type="checkbox" name="permissions[]" value="{{ $key }}" data-permission-checkbox @checked(in_array($key, $selectedPermissions, true))>
                                <span>{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                    <p class="field-hint">Centang menu yang boleh diakses. Peran dengan akses admin biasanya mendapat semua menu.</p>
                </fieldset>

                <label class="checkbox-row">
                    <input id="is-admin" type="checkbox" name="is_admin" value="1" data-admin-checkbox @checked(old('is_admin', $user->is_admin))>
                    Beri akses admin tenant
                </label>
            </div>

            <div class="divider"></div>

            <p class="section-title">{{ $editing ? 'Ganti kata sandi' : 'Kata sandi awal' }}</p>
            <div class="grid gap-4 sm:grid-cols-2">
                <x-ui.field label="Kata sandi" name="password" hint="Minimal 8 karakter.">
                    <input id="password" name="password" type="password" @required(! $editing) autocomplete="new-password" class="input">
                </x-ui.field>
                <x-ui.field label="Ulangi kata sandi" name="password_confirmation">
                    <input id="password_confirmation" name="password_confirmation" type="password" @required(! $editing) autocomplete="new-password" class="input">
                </x-ui.field>
            </div>

            <div class="mt-5 flex flex-wrap items-center gap-2">
                <button type="submit" class="btn btn-primary">
                    <x-icon name="check" :size="16" />
                    Simpan pengguna
                </button>
                <a href="{{ route('tenant-users.index') }}" class="btn btn-ghost">Batal</a>
            </div>
        </x-ui.card>
    </form>
</x-layouts.app>
