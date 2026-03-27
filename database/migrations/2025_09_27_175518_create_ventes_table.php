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
        Schema::create('ventes', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('order_number')->nullable();
            $table->string('numero_connaissement')->nullable();
            $table->string('immatriculation')->nullable();

            $table->double('nombre_sac')->nullable();
            $table->double('poids_brut')->nullable();
            $table->double('poids_net')->nullable();
            $table->double('tare_sacs')->nullable();

            $table->bigInteger('montant')->nullable();
            $table->integer('prix_unitaire')->nullable();

            $table->tinyInteger('status')->nullable();
            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ventes');
    }
};
