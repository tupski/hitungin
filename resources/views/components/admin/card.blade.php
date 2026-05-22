@props([
    'title' => null,
    'footer' => null,
    'noPadding' => false,
])

<div {{ $attributes->merge(['class' => 'card']) }}>
    @if($title)
    <div class="card-header">
        <h3 class="card-title">{{ $title }}</h3>
        @isset($actions)
        <div class="card-actions">
            {{ $actions }}
        </div>
        @endisset
    </div>
    @endif

    <div class="card-body {{ $noPadding ? 'p-0' : '' }}">
        {{ $slot }}
    </div>

    @if($footer)
    <div class="card-footer">
        {{ $footer }}
    </div>
    @endif
</div>
