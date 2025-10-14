<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fertilisants', function (Blueprint $table) {
            $table->id();         // Clé primaire
            $table->string('nom');    // Nom du fertilisant
            $table->date('dateExpiration')->nullable(); // Date d’expiration (optionnelle)
            $table->integer('quantite')->default(0);    // Quantité disponible
            $table->timestamps();               // created_at et updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fertilisant');
    }
};
