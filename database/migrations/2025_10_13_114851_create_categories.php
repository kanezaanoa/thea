<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();      // Clé primaire
            $table->string('nom'); // Nom de la catégorie de thé
            $table->timestamps();     // created_at et updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
