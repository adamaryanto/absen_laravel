@props(['label', 'name', 'value' => null, 'hint' => null, 'required' => false])

@php
    $raw = old($name, $value);
    $display = ($raw !== null && $raw !== '' && is_numeric($raw))
        ? number_format((int) $raw, 0, ',', '.')
        : '';
@endphp

<div class="field">
    <label class="field-label" for="{{ $name }}">{{ $label }}</label>
    <div data-rupiah-wrap>
        <input id="{{ $name }}" type="text" inputmode="numeric" autocomplete="off" class="input num" value="{{ $display }}" data-rupiah-display @if ($required) data-swal-required data-swal-label="{{ $label }}" @endif>
        <input type="hidden" name="{{ $name }}" value="{{ $raw }}" data-rupiah-value>
    </div>
    @if ($hint)
        <p class="field-hint">{{ $hint }}</p>
    @endif
    @error($name)
        <p class="field-error" role="alert">{{ $message }}</p>
    @enderror
</div>
