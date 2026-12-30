@props(['label', 'name', 'value' => null])
<label class="field"><span>{{ $label }}</span><input name="{{ $name }}" value="{{ old(str_replace(['[', ']'], ['.', ''], $name), $value) }}" {{ $attributes }}></label>
