@extends('layout')

@section('content')
  <header class="topbar">
    <a href="/" class="brand">Code Club</a>
    <nav class="nav">
      <button type="button" class="tab-btn active" id="btn-pasakumi" onclick="showTab('pasakumi')">Pasākumi</button>
      <button type="button" class="tab-btn" id="btn-mani" onclick="showTab('mani')">Mani pieteikumi</button>
      <span class="muted">{{ $b->vards }} {{ $b->uzvards }} ({{ $b->loma === 'admins' ? 'admins' : 'biedrs' }})</span>
      <form method="POST" action="/logout" style="margin:0;">
        @csrf
        <button type="submit" class="btn-ghost">Iziet</button>
      </form>
    </nav>
  </header>

  @if(session('kluda'))<div class="alert">{{ session('kluda') }}</div>@endif
  @if($errors->any())<div class="alert">{{ $errors->first() }}</div>@endif

  <h1>Kluba kalendārs.</h1>
  <p class="muted" style="margin-top:0;">Darbnīcas, koda vakari un laba kompānija. Atrodi nākamo pasākumu un piesakies.</p>

  @php $nakamais = $pasakumi->first(); @endphp
  @if($nakamais)
    <section class="banner">
      <div>
        <div class="mono">NĀKAMAIS PASĀKUMS / {{ date('d.m.Y', strtotime($nakamais->datums)) }} / VIETAS: {{ $nakamais->vietu_skaits }}</div>
        <h3>{{ $nakamais->nosaukums }}</h3>
      </div>
      @if($maniPieteikumi->contains('pasakuma_id', $nakamais->id))
        <span style="font-weight:600;">Jau pieteicies</span>
      @elseif($nakamais->vietu_skaits > 0)
        <form method="POST" action="/pieteikties/{{ $nakamais->id }}" style="margin:0;">
          @csrf
          <button type="submit" class="link-btn">Pieteikties pasākumam ↗</button>
        </form>
      @endif
    </section>
  @endif

  <div id="tab-pasakumi">
    <div style="display:flex; justify-content:space-between; align-items:baseline;">
      <h2>Tuvākie pasākumi</h2>
      <span class="mono muted">{{ $pasakumi->count() }} PASĀKUMI</span>
    </div>

    @forelse($pasakumi as $p)
      <div class="row">
        <div class="mono muted">{{ date('d.m.Y', strtotime($p->datums)) }}</div>
        <div>
          <strong>{{ $p->nosaukums }}</strong>
          @if($b->loma === 'admins' && $pieteikumi->where('pasakuma_id', $p->id)->isNotEmpty())
            <div class="muted" style="margin-top:4px; font-size:0.82rem;">
              Dalībnieki:
              @foreach($pieteikumi->where('pasakuma_id', $p->id) as $s)
                {{ $s->vards }} {{ $s->uzvards }}@if(!$loop->last), @endif
              @endforeach
            </div>
          @endif
        </div>
        <div class="muted">Vietas: {{ $p->vietu_skaits }}</div>
        <div style="display:flex; gap:12px; align-items:center;">
          @if($maniPieteikumi->contains('pasakuma_id', $p->id))
            <span class="muted">Jau pieteicies</span>
          @elseif($p->vietu_skaits > 0)
            <form method="POST" action="/pieteikties/{{ $p->id }}" style="margin:0;">
              @csrf
              <button type="submit" class="link-btn" style="color:#b8a9ff;">Pieteikties ↗</button>
            </form>
          @else
            <span class="muted">Vietu nav</span>
          @endif
          @if($b->loma === 'admins')
            <form method="POST" action="/pasakumi/{{ $p->id }}/dzest" style="margin:0;">
              @csrf
              <button type="submit" class="link-btn" style="color:#f87171;">Dzēst</button>
            </form>
          @endif
        </div>
      </div>
    @empty
      <p class="muted">Pašlaik nav pievienotu pasākumu.</p>
    @endforelse
  </div>

  <div id="tab-mani" hidden>
    <h2>Mani pieteikumi</h2>
    @forelse($maniPieteikumi as $mp)
      <div class="row">
        <div class="mono muted">{{ date('d.m.Y', strtotime($mp->datums)) }}</div>
        <div><strong>{{ $mp->nosaukums }}</strong></div>
        <div class="muted">Pieteicies: {{ $mp->pieteikuma_datums }}</div>
        <div style="color:#b8a9ff;">Jau pieteicies</div>
      </div>
    @empty
      <p class="muted">Tu vēl neesi pieteicies nevienam pasākumam.</p>
    @endforelse
  </div>

  <h2>Abonements</h2>
  <p>
    {{ $plans?->nosaukums ?? 'Bezmaksas' }} — {{ $plans?->cena ?? 0 }} EUR
    @if($abonements) <span class="muted">(derīgs līdz {{ date('d.m.Y', strtotime($abonements->beigu_datums)) }})</span>@endif
  </p>
  @if(($plans?->nosaukums ?? 'Bezmaksas') === 'Bezmaksas' && $premium)
    <form method="POST" action="/pirkt">
      @csrf
      <button type="submit" class="btn">Pirkt {{ $premium->nosaukums }} ({{ $premium->cena }} EUR)</button>
    </form>
  @endif

  @if($b->loma === 'admins')
    <h2>Pievienot pasākumu</h2>
    <form method="POST" action="/pasakumi" class="form-stack">
      @csrf
      <input name="nosaukums" placeholder="Nosaukums">
      <input name="datums" type="date">
      <input name="vietu_skaits" type="number" placeholder="Vietu skaits">
      <div><button type="submit" class="btn">Pievienot</button></div>
    </form>

    <h2>Visi maksājumi</h2>
    @forelse($maksajumi as $m)
      <div class="row">
        <div class="mono muted">{{ $m->datums }}</div>
        <div><strong>{{ $m->vards }} {{ $m->uzvards }}</strong></div>
        <div>{{ $m->summa }} EUR</div>
        <div class="muted">{{ $m->statuss }}</div>
      </div>
    @empty
      <p class="muted">Nav maksājumu.</p>
    @endforelse
  @endif

  <footer class="footer">
    <span class="brand" style="font-size:0.95rem;">Code Club</span>
  </footer>

  <script>
    function showTab(name) {
      document.getElementById('tab-pasakumi').hidden = name !== 'pasakumi';
      document.getElementById('tab-mani').hidden = name !== 'mani';
      document.getElementById('btn-pasakumi').classList.toggle('active', name === 'pasakumi');
      document.getElementById('btn-mani').classList.toggle('active', name === 'mani');
    }
  </script>
@endsection
