<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabelele aplicației Budget Tracker: categorii, tranzacții, bugete.
 */
return new class extends Migration
{
    public function up(): void
    {
        // Spec 3.6: categorii de venituri și de cheltuieli, proprii fiecărui utilizator.
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name', 30);
            $table->string('type', 10); // 'income' sau 'expense'
            // Cheia categoriei predefinite (ex. 'food'). Este NULL pentru categoriile proprii
            // ale utilizatorului. Spec 3.10: doar categoriile predefinite se traduc.
            $table->string('system_key', 30)->nullable();
            $table->timestamps();

            // Spec 3.6: numele este unic pentru același utilizator și același tip.
            $table->unique(['user_id', 'type', 'name']);
        });

        // Spec 3.5: tranzacții (venituri și cheltuieli).
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            // restrictOnDelete: o categorie care are tranzacții nu poate fi ștearsă (spec 3.6).
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->string('type', 10); // 'income' sau 'expense'
            $table->decimal('amount', 8, 2); // 0,01 – 999.999,99
            $table->date('date');
            $table->string('description', 100)->nullable();
            $table->timestamps();

            // Spec 3.11 (performanță): listele și rapoartele filtrează după utilizator și dată.
            $table->index(['user_id', 'date']);
        });

        // Spec 3.7: un buget pentru o categorie de cheltuieli și o lună.
        Schema::create('budgets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->char('month', 7); // format AAAA-LL, ex. 2026-12
            $table->decimal('amount', 8, 2); // 1,00 – 999.999,99
            $table->timestamps();

            // Spec 3.7: un singur buget pentru aceeași categorie și aceeași lună.
            $table->unique(['user_id', 'category_id', 'month']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('budgets');
        Schema::dropIfExists('transactions');
        Schema::dropIfExists('categories');
    }
};
