@extends('layout')

@section('content')
  <div class="auth-box">
    <h1 style="margin-top:0;">Code Club</h1>
    <p class="muted">Ieiet savā kontā</p>
    @if(session('kluda'))<div class="alert">{{ session('kluda') }}</div>@endif
    <form method="POST" action="/login" class="form-stack">
      @csrf
      <input name="epasts" placeholder="E-pasts" value="{{ old('epasts') }}">
      <input name="parole" type="password" placeholder="Parole">
      <button type="submit" class="btn">Ieiet</button>
    </form>
    <p class="muted" style="margin-top:16px;">Nav konta? <a href="/signup">Reģistrēties</a></p>
  </div>
@endsection
