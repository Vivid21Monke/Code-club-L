<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('vards', 50);
            $table->string('uzvards', 50)->nullable();
            $table->string('epasts', 100)->unique();
            $table->string('parole', 255);
            $table->string('loma', 20)->default('biedrs');
        });

        Schema::create('subscription-plans', function (Blueprint $table) {
            $table->id();
            $table->string('nosaukums', 50)->unique();
            $table->decimal('cena', 10, 2);
        });

        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('nosaukums', 100);
            $table->date('datums');
            $table->unsignedInteger('vietu_skaits');
        });

        Schema::create('event-signups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('biedra_id')->constrained('users');
            $table->foreignId('pasakuma_id')->constrained('events');
            $table->date('datums');
            $table->unique(['biedra_id', 'pasakuma_id']);
        });

        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('biedra_id')->constrained('users');
            $table->foreignId('plana_id')->constrained('subscription-plans');
            $table->date('sakuma_datums');
            $table->date('beigu_datums');
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('biedra_id')->constrained('users');
            $table->decimal('summa', 10, 2);
            $table->date('datums');
            $table->string('statuss', 30);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
        Schema::dropIfExists('subscriptions');
        Schema::dropIfExists('event-signups');
        Schema::dropIfExists('events');
        Schema::dropIfExists('subscription-plans');
        Schema::dropIfExists('users');
    }
};
