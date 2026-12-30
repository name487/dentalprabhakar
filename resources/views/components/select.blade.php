@props(['label', 'name', 'options', 'value' => null])
<label class="field"><span>{{ $label }}</span><select name="{{ $name }}" {{ $attributes }}>
  @foreach ($options as $option)
    <option value="{{ $option }}" @selected(old($name, $value) === $option)>{{ str_replace('_', '-', $option) }}</option>
  @endforeach
</select></label>
