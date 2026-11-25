<?php

namespace App\Livewire;

use App\Models\Attendance;
use App\Services\AttendanceService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithFileUploads;

class AttendanceCheckIn extends Component
{
    use WithFileUploads;

    public $latitude;

    public $longitude;

    public $photo;

    public $accuracy;

    public $speed;

    public $recordedAt;

    public $deviceId;

    public $message = '';

    public $error = '';

    public function checkIn(AttendanceService $service)
    {
        $employee = Auth::user()->employee;
        if (! $employee) {
            $this->error = 'Akun ini belum terhubung ke data karyawan.';

            return;
        }
        if (Attendance::where('employee_id', $employee->id)->where('date', Carbon::today())->exists()) {
            $this->error = 'Anda sudah absen masuk hari ini.';

            return;
        }
        if (! $this->latitude || ! $this->longitude) {
            $this->dispatch('absenku-error', message: 'GPS wajib diaktifkan. Tekan tombol Ambil lokasi saya terlebih dahulu.');

            return;
        }

        if (! $this->photo) {
            $this->dispatch('absenku-error', message: 'Foto wajib diambil dari kamera sebelum absen.');

            return;
        }

        $this->validate([
            'latitude' => ['required', 'numeric'],
            'longitude' => ['required', 'numeric'],
            'photo' => ['required', 'image', 'max:2048'],
            'accuracy' => ['nullable', 'numeric'],
            'speed' => ['nullable', 'numeric'],
            'recordedAt' => ['nullable', 'string', 'max:50'],
            'deviceId' => ['nullable', 'string', 'max:100'],
        ]);
        $photoPath = $this->photo ? $this->photo->store('attendance-photos', 'public') : null;
        $att = $service->checkIn($employee, Carbon::now(), $this->latitude, $this->longitude, $photoPath, $this->locationMeta());
        $this->message = $att->suspicious
            ? 'Absen masuk tercatat, tetapi ada catatan mencurigakan: '.$att->suspicious_reason.'. Admin akan meninjaunya.'
            : ($att->within_geofence === false
                ? 'Absen masuk tercatat, tetapi lokasi Anda di luar radius kantor. Admin akan meninjau catatan ini.'
                : 'Absen masuk tercatat.');
        $this->error = '';
    }

    public function checkOut(AttendanceService $service)
    {
        $employee = Auth::user()->employee;
        if (! $employee) {
            $this->error = 'Akun ini belum terhubung ke data karyawan.';

            return;
        }
        $att = Attendance::where('employee_id', $employee->id)->where('date', Carbon::today())->first();
        if (! $att || ! $att->check_in || $att->check_out) {
            $this->error = 'Belum ada absen masuk hari ini atau Anda sudah absen pulang.';

            return;
        }
        if (! $this->latitude || ! $this->longitude) {
            $this->dispatch('absenku-error', message: 'GPS wajib diaktifkan. Tekan tombol Ambil lokasi saya terlebih dahulu.');

            return;
        }

        if (! $this->photo) {
            $this->dispatch('absenku-error', message: 'Foto wajib diambil dari kamera sebelum absen.');

            return;
        }

        $this->validate([
            'latitude' => ['required', 'numeric'],
            'longitude' => ['required', 'numeric'],
            'photo' => ['required', 'image', 'max:2048'],
            'accuracy' => ['nullable', 'numeric'],
            'speed' => ['nullable', 'numeric'],
            'recordedAt' => ['nullable', 'string', 'max:50'],
            'deviceId' => ['nullable', 'string', 'max:100'],
        ]);
        $photoPath = $this->photo ? $this->photo->store('attendance-photos', 'public') : null;
        $updated = $service->checkOut($att, Carbon::now(), $this->latitude, $this->longitude, $photoPath, $this->locationMeta());
        $this->message = $updated->suspicious
            ? 'Absen pulang tercatat, tetapi ada catatan mencurigakan: '.$updated->suspicious_reason.'.'
            : 'Absen pulang tercatat.';
        $this->error = '';
    }

    private function locationMeta(): array
    {
        return [
            'accuracy' => $this->accuracy,
            'speed' => $this->speed,
            'recorded_at' => $this->recordedAt,
            'device_id' => $this->deviceId,
        ];
    }

    public function render()
    {
        $employee = Auth::user()->employee;
        $today = $employee
            ? Attendance::where('employee_id', $employee->id)->where('date', Carbon::today())->first()
            : null;

        return view('livewire.attendance-check-in', compact('employee', 'today'));
    }
}
