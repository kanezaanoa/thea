<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('productions', function (Blueprint $table) {
            $table->id();           // Clé primaire
            $table->unsignedBigInteger('id_utilisateur'); // FK vers utilisateurs
            $table->unsignedBigInteger('id_periode');     // FK vers periodes
            $table->unsignedBigInteger('id_parcelle');    // FK vers parcelles
            $table->unsignedBigInteger('id_categorie');   // FK vers categories ou categorie_thes
            $table->integer('quantite')->default(0);     // Quantité prévue
            $table->date('dateRecolte')->nullable();     // Date de récolte
            $table->integer('quantiteRecolte')->nullable(); // Quantité récoltée
            $table->timestamps();

            // Définition des clés étrangères
            $table->foreign('id_utilisateur')->references('id')->on('utilisateurs')->onDelete('cascade');
            $table->foreign('id_periode')->references('id')->on('periodes')->onDelete('cascade');
            $table->foreign('id_parcelle')->references('id')->on('parcelles')->onDelete('cascade');
            $table->foreign('id_categorie')->references('id')->on('categories')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('productions');
    }
};
