@props([
    'label' => null,
    'name' => null,
    'value' => '1',
    'checked' => false,
    'help' => null,
])

<div class="mb-3">
    <label class="form-check form-switch">
        <input
            type="checkbox"
            class="form-check-input @error($name) is-invalid @enderror"
            id="{{ $name }}"
            name="{{ $name }}"
            value="{{ $value }}"
            {{ old($name, $checked) ? 'checked' : '' }}
            {{ $attributes }}
        >
        @if($label)
        <span class="form-check-label">{{ $label }}</span>
        @endif
    </label>

    @error($name)
    <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror

    @if($help)
    <small class="form-hint d-block">{{ $help }}</small>
    @endif
</div>
