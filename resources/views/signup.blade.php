@extends('layout')

@section('content')
  <h1>Code Club</h1>
  <p>Reģistrējies programmēšanas klubam</p>
  @if($errors->any())<p>{{ $errors->first() }}</p>@endif
  <form method="POST" action="/signup">
    @csrf
    <p><input name="vards" placeholder="Vārds" value="{{ old('vards') }}"></p>
    <p><input name="uzvards" placeholder="Uzvārds" value="{{ old('uzvards') }}"></p>
    <p><input name="epasts" placeholder="E-pasts" value="{{ old('epasts') }}"></p>
    <p><input name="parole" type="password" placeholder="Parole"></p>
    <p><button type="submit">Reģistrēties</button></p>
  </form>
  <p>Jau esi biedrs? <a href="/login">Ieiet</a></p>
@endsection
