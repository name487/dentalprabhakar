<x-layout title="Sign in">
<div class="auth-screen"><form class="auth-card panel" method="post" action="{{ route('login') }}">
  @csrf
  <div class="auth-brand"><x-logo /><div><b>{{ config('clinic.name') }}</b><small>{{ collect([config('clinic.doctor'), config('clinic.qualification')])->filter()->implode(' · ') }}</small></div></div>
  <div><h1>Sign in</h1><p class="small muted">Enter your email and password to open patient records.</p></div>
  <x-errors />
  <x-field label="Email" name="email" type="email" autocomplete="username" required autofocus />
  <label class="field"><span>Password</span><div class="pw-wrap"><input id="password" name="password" type="password" autocomplete="current-password" required>
    <button type="button" class="pw-toggle" onclick="const field = document.getElementById('password'); field.type = field.type === 'password' ? 'text' : 'password'; this.textContent = field.type === 'password' ? 'Show' : 'Hide'">Show</button></div></label>
  <button class="btn primary" style="justify-content:center">Sign in</button>
  <p class="auth-foot">Patient records are private to this clinic.</p></form></div>
</x-layout>
