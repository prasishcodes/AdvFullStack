@props([
    'name',
    'label',
    'type' => 'text',
    'value' => '',
    'min' => null,
])

<div>
    <label for="{{ $name }}">{{ $label }}</label>
    <input
        type="{{ $type }}"
        id="{{ $name }}"
        name="{{ $name }}"
        value="{{ old($name, $value) }}"
        @if(!is_null($min)) min="{{ $min }}" @endif
    >
</div>
