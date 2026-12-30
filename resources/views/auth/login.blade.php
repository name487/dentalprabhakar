<x-layout title="Sign in">
<div class="auth-screen"><form class="auth-card panel" method="post" action="{{ route('login') }}">
  @csrf
  <div><h1>Sign in</h1><p class="small muted">{{ config('clinic.name') }}</p></div>
  <x-errors />
  <x-field label="Email" name="email" type="email" autocomplete="username" required autofocus />
  <label class="field"><span>Password</span><input name="password" type="password" autocomplete="current-password" required></label>
  <button class="btn primary">Sign in</button></form></div>
</x-layout>
