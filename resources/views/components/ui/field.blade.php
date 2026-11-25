@props(['label', 'name', 'hint' => null])

<div class="field">
    <label class="field-label" for="{{ $attributes->get('id', $name) }}">{{ $label }}</label>
    {{ $slot }}
    @if ($hint)
        <p class="field-hint">{{ $hint }}</p>
    @endif
    @error($name)
        <p class="field-error" role="alert">{{ $message }}</p>
    @enderror
</div>
