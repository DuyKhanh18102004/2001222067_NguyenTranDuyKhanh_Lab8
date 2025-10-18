@props(['label', 'name', 'type' => 'text', 'value' => ''])

<div style="margin-bottom: 12px;">
    <label for="{{ $name }}" style="display:block; font-weight:bold;">{{ $label }}</label>
    <input type="{{ $type }}" name="{{ $name }}" id="{{ $name }}"
        value="{{ old($name, $value) }}"
        {{ $attributes->merge(['class' => 'border px-2 py-1 w-100']) }}>
    @error($name)
    <div style="color:red; font-size: 14px;">{{ $message }}</div>
    @enderror
</div>