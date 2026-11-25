@props(['status'])

@php
    $map = [
        'hadir' => ['badge-success', 'Hadir'],
        'telat' => ['badge-warning', 'Telat'],
        'izin' => ['badge-info', 'Izin'],
        'sakit' => ['badge-info', 'Sakit'],
        'cuti' => ['badge-info', 'Cuti'],
        'alfa' => ['badge-danger', 'Alfa'],
        'menunggu' => ['badge-warning', 'Menunggu'],
        'disetujui' => ['badge-success', 'Disetujui'],
        'ditolak' => ['badge-danger', 'Ditolak'],
        'draft' => ['badge-neutral', 'Draft'],
        'dibayar' => ['badge-success', 'Dibayar'],
        'aktif' => ['badge-success', 'Aktif'],
        'nonaktif' => ['badge-neutral', 'Nonaktif'],
    ];
    [$class, $label] = $map[$status] ?? ['badge-neutral', ucfirst((string) $status)];
@endphp

<span {{ $attributes->merge(['class' => 'badge '.$class]) }}>{{ $label }}</span>
