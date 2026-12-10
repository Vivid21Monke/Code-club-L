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

function b(): ?Biedrs
{
    return session('biedra_id') ? Biedrs::find(session('biedra_id')) : null;
}

Route::get('/', function () {
    if (!$b = b()) return redirect('/login');
    $abonements = Abonements::where('biedra_id', $b->id)->first();
    return view('home', [
        'b' => $b,
        'pasakumi' => Pasakums::orderBy('datums')->get(),
        'plans' => $abonements ? $abonements->plans : DalibasPlans::where('nosaukums', 'Bezmaksas')->first(),
        'premium' => DalibasPlans::where('nosaukums', 'Premium')->first(),
        'maksajumi' => Maksajums::where('biedra_id', $b->id)->orderBy('datums')->get(),
    ]);
});

Route::view('/signup', 'signup');

Route::post('/signup', function (Request $r) {
    $d = $r->validate([
        'vards' => 'required|max:50',
        'uzvards' => 'nullable|max:50',
        'epasts' => 'required|email|max:100|unique:biedri,epasts',
        'parole' => 'required|max:100',
    ]);
    $biedrs = Biedrs::create($d + ['loma' => 'biedrs', 'parole' => Hash::make($d['parole'])]);
    session(['biedra_id' => $biedrs->id]);
    return redirect('/');
});

Route::view('/login', 'login');

Route::post('/login', function (Request $r) {
    $b = Biedrs::where('epasts', $r->input('epasts'))->first();
    if (!$b || !Hash::check($r->input('parole'), $b->parole)) {
        return back()->with('kluda', 'Nepareizs e-pasts vai parole!');
    }
    session(['biedra_id' => $b->id]);
    return redirect('/');
});

Route::post('/logout', function () {
    session()->forget('biedra_id');
    return redirect('/login');
});

Route::post('/pasakumi', function (Request $r) {
    $b = b();
    if (!$b || $b->loma !== 'admins') return redirect('/');
    $d = $r->validate([
        'nosaukums' => 'required|max:100',
        'datums' => 'required|date',
        'vietu_skaits' => 'required|integer|min:0',
    ]);
    Pasakums::create($d);
    return redirect('/');
});

Route::post('/pieteikties/{pasakums}', function (Pasakums $pasakums) {
    $b = b();
    if (!$b) return redirect('/login');
    try {
        DB::transaction(function () use ($b, $pasakums) {
            if ($pasakums->vietu_skaits <= 0) throw new \Exception('Vietu vairs nav!');
            $pasakums->decrement('vietu_skaits');
            Pieteikums::create([
                'biedra_id' => $b->id,
                'pasakuma_id' => $pasakums->id,
                'datums' => now()->toDateString(),
            ]);
        });
    } catch (\Exception $e) {
        $msg = $e->getCode() == 23000 ? 'Tu jau esi pieteicies šim pasākumam!' : $e->getMessage();
        return redirect('/')->with('kluda', $msg);
    }
    return redirect('/');
});

Route::post('/pirkt', function () {
    $b = b();
    if (!$b) return redirect('/login');
    $pl = DalibasPlans::where('nosaukums', 'Premium')->first();
    Abonements::create([
        'biedra_id' => $b->id,
        'plana_id' => $pl->id,
        'sakuma_datums' => now()->toDateString(),
        'beigu_datums' => now()->addYear()->toDateString(),
    ]);
    Maksajums::create([
        'biedra_id' => $b->id,
        'summa' => $pl->cena,
        'datums' => now()->toDateString(),
        'statuss' => 'Apmaksāts',
    ]);
    return redirect('/');
});
