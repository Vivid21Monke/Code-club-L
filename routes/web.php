<?php

use App\Models\Abonements;
use App\Models\Biedrs;
use App\Models\DalibasPlans;
use App\Models\Maksajums;
use App\Models\Pasakums;
use App\Models\Pieteikums;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;

function currentMember(): ?Biedrs { return Biedrs::find(session('biedra_id')); }

Route::get('/', function () {
    $b = currentMember();
    if (!$b) return redirect('/login');
    $abonements = Abonements::where('biedra_id', $b->id)->first();
    $admin = $b->loma === 'admins';

    return view('home', [
        'b' => $b,
        'pasakumi' => Pasakums::orderBy('datums')->get(),
        'plans' => $abonements?->plans ?? DalibasPlans::where('nosaukums', 'Bezmaksas')->first(),
        'abonements' => $abonements,
        'premium' => DalibasPlans::where('nosaukums', 'Premium')->first(),
        'maksajumi' => $admin ? Maksajums::join('users', 'users.id', '=', 'payments.biedra_id')->orderBy('payments.datums')->get(['payments.*', 'users.vards', 'users.uzvards']) : collect(),
        'pieteikumi' => $admin ? Pieteikums::join('users', 'users.id', '=', 'event-signups.biedra_id')->orderBy('event-signups.datums')->get(['event-signups.*', 'users.vards', 'users.uzvards']) : collect(),
        'maniPieteikumi' => Pieteikums::join('events', 'events.id', '=', 'event-signups.pasakuma_id')
            ->where('event-signups.biedra_id', $b->id)
            ->orderBy('events.datums')
            ->get(['event-signups.id', 'event-signups.pasakuma_id', 'event-signups.datums as pieteikuma_datums', 'events.nosaukums', 'events.datums']),
    ]);
});

Route::view('/signup', 'signup');

Route::post('/signup', function (Request $r) {
    $data = $r->validate(['vards' => 'required|max:50', 'uzvards' => 'nullable|max:50', 'epasts' => 'required|email|max:100|unique:users,epasts', 'parole' => 'required|max:100']);
    $biedrs = Biedrs::create(array_merge($data, ['loma' => 'biedrs', 'parole' => Hash::make($data['parole'])]));
    session(['biedra_id' => $biedrs->id]);
    return redirect('/');
});

Route::view('/login', 'login');

Route::post('/login', function (Request $r) {
    $b = Biedrs::where('epasts', $r->input('epasts'))->first();
    if (!$b || !Hash::check($r->input('parole'), $b->parole)) return back()->with('kluda', 'Nepareizs e-pasts vai parole!');
    session(['biedra_id' => $b->id]);
    return redirect('/');
});

Route::post('/logout', function () { session()->forget('biedra_id'); return redirect('/login'); });

Route::post('/pasakumi', function (Request $r) {
    if (!currentMember()) return redirect('/login');
    Pasakums::create($r->validate(['nosaukums' => 'required|max:100', 'datums' => 'required|date', 'vietu_skaits' => 'required|integer|min:0']));
    return redirect('/');
});

Route::post('/pasakumi/{pasakums}/dzest', function (Pasakums $pasakums) {
    $b = currentMember();
    if (!$b) return redirect('/login');
    if ($b->loma !== 'admins') abort(403);
    DB::transaction(function () use ($pasakums) {
        Pieteikums::where('pasakuma_id', $pasakums->id)->delete();
        $pasakums->delete();
    });
    return redirect('/');
});

Route::post('/pieteikties/{pasakums}', function (Pasakums $pasakums) {
    $b = currentMember();
    if (!$b) return redirect('/login');
    try {
        DB::transaction(function () use ($b, $pasakums) {
            if ($pasakums->vietu_skaits <= 0) throw new \RuntimeException('Vietu vairs nav!');
            $pasakums->decrement('vietu_skaits');
            Pieteikums::create(['biedra_id' => $b->id, 'pasakuma_id' => $pasakums->id, 'datums' => now()->toDateString()]);
        });
    } catch (\Exception $e) {
        return redirect('/')->with('kluda', in_array((string) $e->getCode(), ['23000', '23505'], true) ? 'Tu jau esi pieteicies šim pasākumam!' : $e->getMessage());
    }
    return redirect('/');
});

Route::post('/pirkt', function () {
    $b = currentMember();
    if (!$b) return redirect('/login');
    $plans = DalibasPlans::where('nosaukums', 'Premium')->firstOrFail();
    $today = now()->toDateString();
    Abonements::create(['biedra_id' => $b->id, 'plana_id' => $plans->id, 'sakuma_datums' => $today, 'beigu_datums' => now()->addYear()->toDateString()]);
    Maksajums::create(['biedra_id' => $b->id, 'summa' => $plans->cena, 'datums' => $today, 'statuss' => 'Apmaksāts']);
    return redirect('/');
});
