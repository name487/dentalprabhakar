@foreach (['frequencies', 'durations', 'timings'] as $list)
  <datalist id="{{ $list }}">@foreach (config("clinic.{$list}") as $option)<option value="{{ $option }}">@endforeach</datalist>
@endforeach
