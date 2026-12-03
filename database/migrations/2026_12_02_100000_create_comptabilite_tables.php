<?php

use App\Services\Comptabilite\PlanComptableParDefaut;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Module de comptabilité : plan comptable, journaux, schémas d'écritures,
 * écritures et lignes d'écritures. Installe aussi les données par défaut.
 *
 * ⚠️ Cette migration supprime puis recrée toutes les tables du module.
 * À n'utiliser qu'en développement / réinitialisation.
 */
return new class extends Migration
{
    public function up()
    {
        // --- Suppression préalable (ordre inverse des dépendances) ---
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('ecriture_lignes');
        Schema::dropIfExists('ecritures');
        Schema::dropIfExists('parametres_comptables');
        Schema::dropIfExists('journaux');
        Schema::dropIfExists('comptes');
        Schema::enableForeignKeyConstraints();

        // --- Recréation ---
        Schema::create('comptes', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('numero', 20)->unique();
            $table->string('libelle');
            $table->unsignedTinyInteger('classe');
            $table->string('type', 20)->default('mixte'); // actif, passif, charge, produit, mixte
            $table->boolean('actif')->default(true);
            $table->timestamps();
        });

        Schema::create('journaux', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code', 10)->unique();
            $table->string('libelle');
            $table->timestamps();
        });

        Schema::create('parametres_comptables', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('operation', 60)->unique();
            $table->string('libelle');
            $table->string('journal_code', 10);
            $table->string('compte_debit', 20);
            $table->string('compte_credit', 20);
            $table->boolean('actif')->default(true);
            $table->timestamps();
        });

        Schema::create('ecritures', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('journal_id');
            $table->foreign('journal_id')->references('id')->on('journaux');
            $table->string('numero', 40)->nullable()->unique();
            $table->date('date');
            $table->string('libelle');
            $table->string('reference')->nullable();
            $table->string('origine', 10)->default('manuel'); // auto | manuel
            $table->string('source_type', 60)->nullable();
            $table->unsignedBigInteger('source_id')->nullable();
            $table->string('groupe', 30)->nullable(); // ex. deblocage / perte pour un même crédit
            $table->unsignedBigInteger('user_id')->nullable();
            $table->timestamps();

            $table->index(['source_type', 'source_id', 'groupe']);
            $table->index('date');
        });

        Schema::create('ecriture_lignes', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('ecriture_id');
            $table->foreign('ecriture_id')->references('id')->on('ecritures')->onDelete('cascade');
            $table->unsignedBigInteger('compte_id');
            $table->foreign('compte_id')->references('id')->on('comptes');
            $table->string('libelle')->nullable();
            $table->unsignedBigInteger('debit')->default(0);
            $table->unsignedBigInteger('credit')->default(0);
            $table->timestamps();

            $table->index('compte_id');
        });

        // --- Données par défaut ---
        $now = now();

        DB::table('comptes')->insert(array_map(fn ($c) => [
            'numero' => $c[0], 'libelle' => $c[1], 'classe' => $c[2], 'type' => $c[3],
            'actif' => true, 'created_at' => $now, 'updated_at' => $now,
        ], PlanComptableParDefaut::COMPTES));

        DB::table('journaux')->insert(array_map(fn ($j) => [
            'code' => $j[0], 'libelle' => $j[1], 'created_at' => $now, 'updated_at' => $now,
        ], PlanComptableParDefaut::JOURNAUX));

        DB::table('parametres_comptables')->insert(array_map(fn ($p) => [
            'operation' => $p[0], 'libelle' => $p[1], 'journal_code' => $p[2],
            'compte_debit' => $p[3], 'compte_credit' => $p[4], 'actif' => $p[5],
            'created_at' => $now, 'updated_at' => $now,
        ], PlanComptableParDefaut::SCHEMAS));
    }

    public function down()
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('ecriture_lignes');
        Schema::dropIfExists('ecritures');
        Schema::dropIfExists('parametres_comptables');
        Schema::dropIfExists('journaux');
        Schema::dropIfExists('comptes');
        Schema::enableForeignKeyConstraints();
    }
};
