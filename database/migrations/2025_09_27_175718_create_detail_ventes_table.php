<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('detail_ventes', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('vente_id')->nullable();
            $table->string('nom')->nullable();
            $table->string('prenoms')->nullable();
            $table->string('contact')->nullable();
            $table->string('organisation')->nullable();
            $table->string('organisation_id')->nullable();

            $table->string('code')->nullable();
            $table->string('village')->nullable();
            $table->string('producteur_id')->nullable();

            $table->double('nombre_sac')->nullable();
            $table->double('poids_brut')->nullable();
            $table->double('poids_net')->nullable();
            $table->double('tare_sacs')->nullable();

            $table->bigInteger('montant')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_ventes');
    }
};
