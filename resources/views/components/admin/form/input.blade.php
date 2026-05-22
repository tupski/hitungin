@props([
    'label' => null,
    'name' => null,
    'type' => 'text',
    'value' => null,
    'placeholder' => null,
    'required' => false,
    'help' => null,
])

<div class="mb-3">
    @if($label)
    <label class="form-label {{ $required ? 'required' : '' }}" for="{{ $name }}">
        {{ $label }}
    </label>
    @endif

    <input
        type="{{ $type }}"
        class="form-control @error($name) is-invalid @enderror"
        id="{{ $name }}"
        name="{{ $name }}"
        value="{{ old($name, $value) }}"
        placeholder="{{ $placeholder }}"
        {{ $required ? 'required' : '' }}
        {{ $attributes }}
    >

    @error($name)
    <div class="invalid-feedback">{{ $message }}</div>
    @enderror

    @if($help)
    <small class="form-hint">{{ $help }}</small>
    @endif
</div>
