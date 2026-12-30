@props(['label', 'name', 'values' => [], 'options' => [], 'tone' => '', 'placeholder' => 'Type and press Enter'])
@php($current = array_values(array_filter((array) (old() ? old($name, []) : $values), is_string(...))))
<div class="tag-input" data-tag-input="{{ $name }}" data-tone="{{ $tone }}" data-values="{{ json_encode($current) }}">
  <div class="tag-input-label">{{ $label }}</div>
  <div class="tag-input-box"><input type="text" maxlength="200" aria-label="{{ $label }}" placeholder="{{ $placeholder }}"></div>
  <div class="tag-input-quick"><span class="small muted">Quick add:</span>
    @foreach ($options as $option)<button type="button" class="chip" data-quick="{{ $option }}">+ {{ $option }}</button>@endforeach</div>
</div>
