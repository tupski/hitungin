@props([
    'title' => null,
    'value' => null,
    'icon' => null,
    'color' => 'primary',
    'change' => null,
    'changeType' => 'increase', // increase, decrease, neutral
])

<div {{ $attributes->merge(['class' => 'col-sm-6 col-lg-3']) }}>
    <div class="card">
        <div class="card-body">
            <div class="d-flex align-items-center">
                <div class="subheader">{{ $title }}</div>
                @if($change)
                <div class="ms-auto lh-1">
                    <div class="dropdown">
                        <span class="badge badge-sm bg-{{ $changeType === 'increase' ? 'green' : ($changeType === 'decrease' ? 'red' : 'secondary') }}">
                            @if($changeType === 'increase')
                            <i class="ti ti-trending-up"></i>
                            @elseif($changeType === 'decrease')
                            <i class="ti ti-trending-down"></i>
                            @endif
                            {{ $change }}
                        </span>
                    </div>
                </div>
                @endif
            </div>
            <div class="d-flex align-items-baseline">
                <div class="h1 mb-0 me-2">{{ $value }}</div>
                @if($icon)
                <div class="ms-auto">
                    <i class="ti ti-{{ $icon }} text-{{ $color }} icon-lg"></i>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
