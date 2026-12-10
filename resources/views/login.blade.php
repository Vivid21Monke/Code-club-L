@extends('layout')

@section('content')
  <h1>Code Club</h1>
  <h3>Ieiet</h3>
  @if(session('kluda'))<p>{{ session('kluda') }}</p>@endif
  <form method="POST" action="/login">
    @csrf
    <input name="epasts" placeholder="E-pasts" value="{{ old('epasts') }}">
    <input name="parole" type="password" placeholder="Parole">
    <button>Ieiet</button>
  </form>
  <p>Nav konta? <a href="/signup">Reģistrēties</a></p>
@endsection
