<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('biedri', function (Blueprint $t) {
            $t->id();
            $t->string('vards', 50);
            $t->string('uzvards', 50)->nullable();
            $t->string('epasts', 100)->unique();
            $t->string('parole', 100);
            $t->string('loma', 20)->default('biedrs');
        });

        Schema::create('pasakumi', function (Blueprint $t) {
            $t->id();
            $t->string('nosaukums', 100);
            $t->date('datums');
            $t->integer('vietu_skaits');
        });

        Schema::create('pieteikumi', function (Blueprint $t) {
            $t->id();
            $t->foreignId('biedra_id')->constrained('biedri');
            $t->foreignId('pasakuma_id')->constrained('pasakumi');
            $t->date('datums');
            $t->unique(['biedra_id', 'pasakuma_id']);
        });

        Schema::create('dalibas_plani', function (Blueprint $t) {
            $t->id();
            $t->string('nosaukums', 50);
            $t->decimal('cena', 10, 2);
        });

        Schema::create('abonementi', function (Blueprint $t) {
            $t->id();
            $t->foreignId('biedra_id')->constrained('biedri');
            $t->foreignId('plana_id')->constrained('dalibas_plani');
            $t->date('sakuma_datums');
            $t->date('beigu_datums');
        });

        Schema::create('maksajumi', function (Blueprint $t) {
            $t->id();
            $t->foreignId('biedra_id')->constrained('biedri');
            $t->decimal('summa', 10, 2);
            $t->date('datums');
            $t->string('statuss', 30);
        });

        DB::table('dalibas_plani')->insert([
            ['nosaukums' => 'Bezmaksas', 'cena' => 0.00],
            ['nosaukums' => 'Premium', 'cena' => 10.00],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('maksajumi');
        Schema::dropIfExists('abonementi');
        Schema::dropIfExists('dalibas_plani');
        Schema::dropIfExists('pieteikumi');
        Schema::dropIfExists('pasakumi');
        Schema::dropIfExists('biedri');
    }
};
