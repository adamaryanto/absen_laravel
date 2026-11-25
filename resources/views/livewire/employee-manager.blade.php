<div>
    <div class="card card-pad mb-5">
        <div class="grid gap-3 md:grid-cols-3">
            <div class="field">
                <label class="field-label" for="emp-search">Cari karyawan</label>
                <input id="emp-search" type="text" wire:model.live.debounce.300ms="search" placeholder="Nama atau nomor karyawan" class="input">
            </div>
            <div class="field">
                <label class="field-label" for="emp-department">Bagian</label>
                <select id="emp-department" wire:model.live="departmentId" class="select">
                    <option value="">Semua bagian</option>
                    @foreach ($departments as $department)
                        <option value="{{ $department->id }}">{{ $department->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label class="field-label" for="emp-branch">Cabang</label>
                <select id="emp-branch" wire:model.live="branchId" class="select">
                    <option value="">Semua cabang</option>
                    @foreach ($branches as $branch)
                        <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <p wire:loading class="text-muted mt-3 text-[13px]" role="status">Memuat hasil.</p>
    </div>

    @if ($employees->isEmpty())
        <x-ui.card>
            <x-ui.empty
                icon="users"
                title="Tidak ada karyawan yang cocok"
                description="Ubah kata kunci atau filter, atau tambah karyawan baru."
            >
                <x-slot:actions>
                    <a href="{{ route('employees.create') }}" class="btn btn-primary btn-sm">Tambah karyawan</a>
                </x-slot:actions>
            </x-ui.empty>
        </x-ui.card>
    @else
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Karyawan</th>
                        <th>Jabatan</th>
                        <th>Bagian</th>
                        <th>Shift</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($employees as $employee)
                        <tr>
                            <td>
                                <div class="flex items-center gap-3">
                                    <span class="avatar">{{ mb_strtoupper(mb_substr($employee->name, 0, 1)) }}</span>
                                    <div>
                                        <a href="{{ route('employees.show', $employee) }}" class="row-link">{{ $employee->name }}</a>
                                        <p class="num text-[12px] text-subtle">{{ $employee->employee_no }}</p>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $employee->position ?? '-' }}</td>
                            <td>{{ $employee->department?->name ?? '-' }}</td>
                            <td>{{ $employee->shift?->name ?? '-' }}</td>
                            <td><x-ui.status :status="$employee->status" /></td>
                            <td>
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('employees.show', $employee) }}" class="btn btn-secondary btn-icon btn-sm" aria-label="Detail {{ $employee->name }}" title="Detail">
                                        <x-icon name="eye" :size="16" />
                                    </a>
                                    @if (auth()->user()->hasPermission('employees.manage'))
                                        <button type="button" wire:click="delete({{ $employee->id }})" wire:confirm="Hapus karyawan {{ $employee->name }}?" class="btn btn-danger btn-icon btn-sm" aria-label="Hapus {{ $employee->name }}" title="Hapus">
                                            <x-icon name="trash" :size="16" />
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $employees->links() }}
    @endif
</div>
