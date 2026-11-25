@props(['name', 'size' => 20, 'stroke' => 1.7])

@php
    $paths = [
        'home' => '<path d="M4 10.6 12 4l8 6.6"/><path d="M6.2 9.6V20h11.6V9.6"/><path d="M10 20v-5h4v5"/>',
        'clock' => '<circle cx="12" cy="12" r="8"/><path d="M12 7.5V12l3 1.8"/>',
        'timer' => '<circle cx="12" cy="13.5" r="7"/><path d="M12 13.5V10"/><path d="M9.5 3h5"/><path d="M12 3v3"/>',
        'calendar' => '<rect x="4" y="5.5" width="16" height="15" rx="2.5"/><path d="M8 3.5v4M16 3.5v4M4 10h16"/>',
        'megaphone' => '<path d="M4 10v4a1 1 0 0 0 1 1h2l2.2 4.2a1 1 0 0 0 1.8-.4V4.2a1 1 0 0 0-1.8-.4L7 8H5a1 1 0 0 0-1 1Z"/><path d="M15 8.5a4 4 0 0 1 0 7"/><path d="M17.5 6a7 7 0 0 1 0 12"/>',
        'users' => '<circle cx="9" cy="8.5" r="3.2"/><path d="M3.5 20a5.5 5.5 0 0 1 11 0"/><path d="M16 5.8a3 3 0 0 1 0 5.6"/><path d="M17 14.5a5 5 0 0 1 3.5 5.5"/>',
        'user' => '<circle cx="12" cy="8.5" r="3.6"/><path d="M5 20a7 7 0 0 1 14 0"/>',
        'briefcase' => '<rect x="3.5" y="7.5" width="17" height="12" rx="2.5"/><path d="M9 7.5V6a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v1.5"/><path d="M3.5 12.5h17"/>',
        'refresh' => '<path d="M4.5 9a8 8 0 0 1 13-2.2L20 9"/><path d="M20 4.5V9h-4.5"/><path d="M19.5 15a8 8 0 0 1-13 2.2L4 15"/><path d="M4 19.5V15h4.5"/>',
        'pin' => '<path d="M12 21s6.5-5.6 6.5-11a6.5 6.5 0 1 0-13 0C5.5 15.4 12 21 12 21Z"/><circle cx="12" cy="10" r="2.4"/>',
        'wallet' => '<rect x="3.5" y="6.5" width="17" height="13" rx="2.5"/><path d="M3.5 9.5h13a3 3 0 0 1 0 6h-2"/><path d="M17 12.5h.01"/>',
        'receipt' => '<path d="M6 3.5h12v17l-2-1.4-2 1.4-2-1.4-2 1.4-2-1.4-2 1.4Z"/><path d="M9 8h6M9 12h6"/>',
        'chart' => '<path d="M4 20V4"/><path d="M4 20h16"/><rect x="7.5" y="12" width="3" height="5"/><rect x="12.5" y="8.5" width="3" height="8.5"/><rect x="17" y="5.5" width="3" height="11.5"/>',
        'activity' => '<path d="M3 12.5h4l2.5-6 4.5 12 2.5-6h4.5"/>',
        'target' => '<circle cx="12" cy="12" r="8"/><circle cx="12" cy="12" r="4.2"/><circle cx="12" cy="12" r="1" fill="currentColor" stroke="none"/>',
        'shield' => '<path d="M12 3.5 5 6v5.2c0 4.3 2.9 7.6 7 9.3 4.1-1.7 7-5 7-9.3V6Z"/><path d="m9 12 2 2 4-4.2"/>',
        'list' => '<path d="M8.5 6.5h11M8.5 12h11M8.5 17.5h11"/><path d="M4.5 6.5h.01M4.5 12h.01M4.5 17.5h.01"/>',
        'file' => '<path d="M7 3.5h6l4 4V20H7Z"/><path d="M13 3.5V8h4"/><path d="M9.5 12h5M9.5 15.5h5"/>',
        'settings' => '<circle cx="12" cy="12" r="3"/><path d="M12 3.5v2M12 18.5v2M3.5 12h2M18.5 12h2M6 6l1.4 1.4M16.6 16.6 18 18M18 6l-1.4 1.4M7.4 16.6 6 18"/>',
        'pencil' => '<path d="M4 20h4l10.5-10.5a2.1 2.1 0 0 0-3-3L5 17Z"/><path d="m14.5 7.5 3 3"/>',
        'trash' => '<path d="M4.5 7h15"/><path d="M9.5 7V4.5h5V7"/><path d="M6.5 7l1 12.5h9L17.5 7"/><path d="M10 10.5v6M14 10.5v6"/>',
        'check' => '<path d="m5 12.5 4.5 4.5L19 7"/>',
        'check-circle' => '<circle cx="12" cy="12" r="8"/><path d="m8.5 12 2.5 2.5 4.5-5"/>',
        'x' => '<path d="M6 6l12 12M18 6 6 18"/>',
        'x-circle' => '<circle cx="12" cy="12" r="8"/><path d="m9 9 6 6M15 9l-6 6"/>',
        'alert' => '<path d="M12 4 3.5 19.5h17Z"/><path d="M12 9.5v4.5"/><path d="M12 17h.01"/>',
        'info' => '<circle cx="12" cy="12" r="8"/><path d="M12 11v5"/><path d="M12 8h.01"/>',
        'menu' => '<path d="M4 7h16M4 12h16M4 17h16"/>',
        'sun' => '<circle cx="12" cy="12" r="4"/><path d="M12 2.5v2M12 19.5v2M2.5 12h2M19.5 12h2M5.3 5.3l1.4 1.4M17.3 17.3l1.4 1.4M18.7 5.3l-1.4 1.4M6.7 17.3l-1.4 1.4"/>',
        'moon' => '<path d="M20 14.5A8 8 0 0 1 9.5 4a8.2 8.2 0 1 0 10.5 10.5Z"/>',
        'logout' => '<path d="M14 8V5.5A1.5 1.5 0 0 0 12.5 4h-6A1.5 1.5 0 0 0 5 5.5v13A1.5 1.5 0 0 0 6.5 20h6a1.5 1.5 0 0 0 1.5-1.5V16"/><path d="M10 12h10"/><path d="m17 9 3 3-3 3"/>',
        'plus' => '<path d="M12 5v14M5 12h14"/>',
        'search' => '<circle cx="10.5" cy="10.5" r="6"/><path d="m15 15 4.5 4.5"/>',
        'download' => '<path d="M12 4v11"/><path d="m7.5 11 4.5 4.5L16.5 11"/><path d="M4.5 20h15"/>',
        'camera' => '<path d="M4 8.5A1.5 1.5 0 0 1 5.5 7h2L9 5h6l1.5 2h2A1.5 1.5 0 0 1 20 8.5v9A1.5 1.5 0 0 1 18.5 19h-13A1.5 1.5 0 0 1 4 17.5Z"/><circle cx="12" cy="13" r="3.4"/>',
        'lock' => '<rect x="5" y="10.5" width="14" height="9" rx="2"/><path d="M8 10.5V8a4 4 0 0 1 8 0v2.5"/>',
        'arrow-left' => '<path d="M19 12H5"/><path d="m11 6-6 6 6 6"/>',
        'eye' => '<path d="M2.5 12S6 5.5 12 5.5 21.5 12 21.5 12 18 18.5 12 18.5 2.5 12 2.5 12Z"/><circle cx="12" cy="12" r="3"/>',
        'print' => '<path d="M7 8V4h10v4"/><rect x="4" y="8" width="16" height="8" rx="1.5"/><path d="M7 13h10v7H7Z"/>',
        'inbox' => '<path d="M4 13.5 6 5h12l2 8.5V19H4Z"/><path d="M4 13.5h4l1.5 2h5L16 13.5h4"/>',
        'bell' => '<path d="M6 17V11a6 6 0 0 1 12 0v6"/><path d="M4.5 17h15"/><path d="M10 20a2 2 0 0 0 4 0"/>',
        'chevron-down' => '<path d="m6 9.5 6 6 6-6"/>',
        'spark' => '<path d="M12 4v16M4 12h16"/>',
    ];
    $path = $paths[$name] ?? $paths['info'];
@endphp

<svg {{ $attributes->merge(['class' => 'shrink-0']) }} width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="{{ $stroke }}" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
    {!! $path !!}
</svg>
