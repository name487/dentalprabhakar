@if ($errors->any())
  <div class="alertbar" role="alert"><div>
    @foreach (array_unique($errors->all()) as $message)
      <div>{{ $message }}</div>
    @endforeach
  </div></div>
@endif
