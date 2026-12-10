@extends('layout')

@section('content')
  <h1>Code Club</h1>
  <h3>Reģistrēties</h3>
  @if($errors->any())<p>{{ $errors->first() }}</p>@endif
  <form method="POST" action="/signup">
    @csrf
    <input name="vards" placeholder="Vārds" value="{{ old('vards') }}">
    <input name="uzvards" placeholder="Uzvārds" value="{{ old('uzvards') }}">
    <input name="epasts" placeholder="E-pasts" value="{{ old('epasts') }}">
    <input name="parole" type="password" placeholder="Parole">
    <button>Reģistrēties</button>
  </form>
  <p>Jau esi biedrs? <a href="/login">Ieiet</a></p>
@endsection
