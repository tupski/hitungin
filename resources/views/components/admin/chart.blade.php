@props([
    'id' => 'chart-' . uniqid(),
    'height' => 300,
])

<div {{ $attributes->merge(['class' => 'chart']) }}>
    <div id="{{ $id }}" style="height: {{ $height }}px;"></div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        {{ $slot }}
    });
</script>
@endpush
