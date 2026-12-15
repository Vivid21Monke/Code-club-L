@extends('layout')

@section('content')
  <h1>Code Club</h1>
  <p>
    {{ $b->vards }} {{ $b->uzvards }}
    ({{ $b->loma === 'admins' ? 'admins' : 'biedrs' }})
  </p>
  <form method="POST" action="/logout">
    @csrf
    <button type="submit">Iziet</button>
  </form>

  @if(session('kluda'))<p>{{ session('kluda') }}</p>@endif

  @if($b->loma === 'admins')
    <h2>Pievienot pasākumu</h2>
    @if($errors->any())<p>{{ $errors->first() }}</p>@endif
    <form method="POST" action="/pasakumi">
      @csrf
      <p><input name="nosaukums" placeholder="Nosaukums"></p>
      <p><input name="datums" type="date"></p>
      <p><input name="vietu_skaits" type="number" placeholder="Vietu skaits"></p>
      <p><button type="submit">Pievienot</button></p>
    </form>
  @endif

  <h2>Pasākumi</h2>
  @foreach($pasakumi as $p)
    <section>
      <p>
        <strong>{{ $p->nosaukums }}</strong>
        - {{ $p->datums }}
        - Vietas: {{ $p->vietu_skaits }}
      </p>
      @if($p->vietu_skaits > 0)
        <form method="POST" action="/pieteikties/{{ $p->id }}">
          @csrf
          <button type="submit">Pieteikties</button>
        </form>
      @endif
      @if($b->loma === 'admins' && $pieteikumi->where('pasakuma_id', $p->id)->isNotEmpty())
        <ul>
          @foreach($pieteikumi->where('pasakuma_id', $p->id) as $s)
            <li>{{ $s->vards }} {{ $s->uzvards }} ({{ $s->datums }})</li>
          @endforeach
        </ul>
      @endif
    </section>
  @endforeach

  <h2>Abonements</h2>
  <p>
    {{ $plans->nosaukums }} - {{ $plans->cena }} EUR
    @if($abonements) - derīgs līdz {{ date('d.m.Y', strtotime($abonements->beigu_datums)) }}@endif
  </p>
  @if($plans->nosaukums === 'Bezmaksas')
    <form method="POST" action="/pirkt">
      @csrf
      <button type="submit">Pirkt {{ $premium->nosaukums }} ({{ $premium->cena }} EUR)</button>
    </form>
  @endif

  @if($b->loma === 'admins')
    <h2>Visi maksājumi</h2>
    <ul>
      @foreach($maksajumi as $m)
        <li>{{ $m->vards }} {{ $m->uzvards }} - {{ $m->summa }} EUR ({{ $m->datums }}, {{ $m->statuss }})</li>
      @endforeach
    </ul>
  @endif
@endsection
