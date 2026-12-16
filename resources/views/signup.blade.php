@extends('layout')

@section('content')
  <div class="auth-box">
    <h1 style="margin-top:0;">Code Club</h1>
    <p class="muted">Reģistrējies programmēšanas klubam</p>
    @if($errors->any())<div class="alert">{{ $errors->first() }}</div>@endif
    <form method="POST" action="/signup" class="form-stack">
      @csrf
      <input name="vards" placeholder="Vārds" value="{{ old('vards') }}">
      <input name="uzvards" placeholder="Uzvārds" value="{{ old('uzvards') }}">
      <input name="epasts" placeholder="E-pasts" value="{{ old('epasts') }}">
      <input name="parole" type="password" placeholder="Parole">
      <button type="submit" class="btn">Reģistrēties</button>
    </form>
    <p class="muted" style="margin-top:16px;">Jau esi biedrs? <a href="/login">Ieiet</a></p>
  </div>
@endsection
