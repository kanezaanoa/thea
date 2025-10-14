<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('production_fertilisant', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_production');   // FK vers productions
            $table->unsignedBigInteger('id_fertilisant');  // FK vers fertilisants
            $table->timestamps();

            // Définition des clés étrangères
            $table->foreign('id_production')->references('id')->on('productions')->onDelete('cascade');
            $table->foreign('id_fertilisant')->references('id')->on('fertilisants')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('production_fertilisant');
    }
};
