@props(['title', 'description' => null, 'icon' => 'inbox'])

<div class="empty">
    <span class="empty-icon"><x-icon :name="$icon" :size="22" /></span>
    <p class="empty-title">{{ $title }}</p>
    @if ($description)
        <p class="empty-text">{{ $description }}</p>
    @endif
    @if (isset($actions) && $actions->isNotEmpty())
        <div class="mt-3 flex flex-wrap justify-center gap-2">{{ $actions }}</div>
    @endif
</div>
