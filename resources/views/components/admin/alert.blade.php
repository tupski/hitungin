@props([
    'type' => 'info', // success, info, warning, danger
    'icon' => null,
    'dismissible' => true,
])

@php
$icons = [
    'success' => 'check',
    'info' => 'info-circle',
    'warning' => 'alert-triangle',
    'danger' => 'alert-circle',
];
$iconName = $icon ?? $icons[$type] ?? 'info-circle';
@endphp

<div {{ $attributes->merge(['class' => 'alert alert-' . $type . ($dismissible ? ' alert-dismissible' : '')]) }} role="alert">
    <div class="d-flex">
        <div>
            <i class="ti ti-{{ $iconName }} icon alert-icon"></i>
        </div>
        <div>
            {{ $slot }}
        </div>
    </div>
    @if($dismissible)
    <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
    @endif
</div>
