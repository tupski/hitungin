@props([
    'label' => null,
    'name' => null,
    'value' => null,
    'placeholder' => null,
    'required' => false,
    'help' => null,
    'rows' => 3,
])

<div class="mb-3">
    @if($label)
    <label class="form-label {{ $required ? 'required' : '' }}" for="{{ $name }}">
        {{ $label }}
    </label>
    @endif

    <textarea
        class="form-control @error($name) is-invalid @enderror"
        id="{{ $name }}"
        name="{{ $name }}"
        rows="{{ $rows }}"
        placeholder="{{ $placeholder }}"
        {{ $required ? 'required' : '' }}
        {{ $attributes }}
    >{{ old($name, $value) }}</textarea>

    @error($name)
    <div class="invalid-feedback">{{ $message }}</div>
    @enderror

    @if($help)
    <small class="form-hint">{{ $help }}</small>
    @endif
</div>
