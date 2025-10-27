<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('historique_modifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('utilisateur_id')
                  ->constrained('utilisateurs')
                  ->onDelete('cascade'); // Si utilisateur supprimé, ses historiques aussi
            $table->string('table_nom'); // Nom de la table modifiée
            $table->string('action'); // create, update, delete
            $table->json('donnees_avant')->nullable(); // Contenu avant modification
            $table->json('donnees_apres')->nullable(); // Contenu après modification
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('historique_modifications');
    }
};
