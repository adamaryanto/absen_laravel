@props(['label', 'value', 'hint' => null, 'icon' => null, 'tone' => 'default'])

<div class="stat">
    <div class="stat-top">
        <span class="stat-label">{{ $label }}</span>
        @if ($icon)
            <span class="stat-icon {{ $tone !== 'default' ? 'tone-'.$tone : '' }}">
                <x-icon :name="$icon" :size="16" />
            </span>
        @endif
    </div>
    <p class="stat-value">{{ $value }}</p>
    @if ($hint)
        <p class="stat-hint">{{ $hint }}</p>
    @endif
</div>
