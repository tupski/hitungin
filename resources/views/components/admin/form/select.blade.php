@props([
    'label' => null,
    'name' => null,
    'value' => null,
    'options' => [],
    'required' => false,
    'help' => null,
    'placeholder' => 'Pilih...',
])

<div class="mb-3">
    @if($label)
    <label class="form-label {{ $required ? 'required' : '' }}" for="{{ $name }}">
        {{ $label }}
    </label>
    @endif

    <select
        class="form-select @error($name) is-invalid @enderror"
        id="{{ $name }}"
        name="{{ $name }}"
        {{ $required ? 'required' : '' }}
        {{ $attributes }}
    >
        @if($placeholder)
        <option value="">{{ $placeholder }}</option>
        @endif

        @foreach($options as $optionValue => $optionLabel)
        <option value="{{ $optionValue }}" {{ old($name, $value) == $optionValue ? 'selected' : '' }}>
            {{ $optionLabel }}
        </option>
        @endforeach
    </select>

    @error($name)
    <div class="invalid-feedback">{{ $message }}</div>
    @enderror

    @if($help)
    <small class="form-hint">{{ $help }}</small>
    @endif
</div>
