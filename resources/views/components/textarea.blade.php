@props(['label', 'name'])
<label class="field"><span>{{ $label }}</span><textarea name="{{ $name }}" {{ $attributes }}>{{ old($name) }}</textarea></label>
