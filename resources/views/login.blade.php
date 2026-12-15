@extends('layout')

@section('content')
  <h1>Code Club</h1>
  <p>Ieiet savā kontā</p>
  @if(session('kluda'))<p>{{ session('kluda') }}</p>@endif
  <form method="POST" action="/login">
    @csrf
    <p><input name="epasts" placeholder="E-pasts" value="{{ old('epasts') }}"></p>
    <p><input name="parole" type="password" placeholder="Parole"></p>
    <p><button type="submit">Ieiet</button></p>
  </form>
  <p>Nav konta? <a href="/signup">Reģistrēties</a></p>
@endsection
