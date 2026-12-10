@extends('layout')

@section('content')
  <h1>Code Club</h1>
  <p><b>{{ $b->vards }} {{ $b->uzvards }} ({{ $b->loma }})</b>
  <form method="POST" action="/logout" style="display:inline">@csrf<button>Iziet</button></form></p>

  @if(session('kluda'))<p>{{ session('kluda') }}</p>@endif

  @if($b->loma === 'admins')
    <h3>Pievienot pasākumu</h3>
    @if($errors->any())<p>{{ $errors->first() }}</p>@endif
    <form method="POST" action="/pasakumi">
      @csrf
      <input name="nosaukums" placeholder="Nosaukums">
      <input name="datums" type="date">
      <input name="vietu_skaits" type="number" placeholder="Vietas">
      <button>Pievienot</button>
    </form>
  @endif

  <h3>Pasākumi</h3>
  <ul>
    @foreach($pasakumi as $p)
      <li>{{ $p->nosaukums }} ({{ $p->datums }}) - Vietas: {{ $p->vietu_skaits }}
        @if($p->vietu_skaits > 0)
          <form method="POST" action="/pieteikties/{{ $p->id }}" style="display:inline">@csrf<button>Pieteikties</button></form>
        @endif
      </li>
    @endforeach
  </ul>

  <h3>Abonements: {{ $plans->nosaukums }} ({{ $plans->cena }} EUR)</h3>
  @if($plans->nosaukums === 'Bezmaksas')
    <form method="POST" action="/pirkt">@csrf<button>Pirkt {{ $premium->nosaukums }} ({{ $premium->cena }} EUR)</button></form>
  @endif

  <h3>Mani maksājumi</h3>
  <ul>
    @foreach($maksajumi as $m)
      <li>{{ $m->datums }}: {{ $m->summa }} EUR ({{ $m->statuss }})</li>
    @endforeach
  </ul>
@endsection
