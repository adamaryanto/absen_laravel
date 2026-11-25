@props(['title' => null, 'subtitle' => null, 'padded' => true])

<section {{ $attributes->merge(['class' => 'card']) }}>
    @if ($title || (isset($actions) && $actions->isNotEmpty()))
        <header class="card-head">
            <div>
                @if ($title)
                    <h2 class="card-title">{{ $title }}</h2>
                @endif
                @if ($subtitle)
                    <p class="card-sub">{{ $subtitle }}</p>
                @endif
            </div>
            @if (isset($actions) && $actions->isNotEmpty())
                <div class="flex flex-wrap items-center gap-2">{{ $actions }}</div>
            @endif
        </header>
    @endif
    <div class="{{ $padded ? 'card-pad' : '' }}">{{ $slot }}</div>
</section>
