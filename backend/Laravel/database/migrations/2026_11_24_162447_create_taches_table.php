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
        Schema::create('taches', function (Blueprint $table) {
            $table->id();                                   // id : entier auto-incrémenté, clé primaire
            $table->string('libelle');                      // libelle : texte (max 255 caractères)
            $table->boolean('terminee')->default(false);    // terminee : vrai/faux, faux par défaut
            $table->timestamps();                           // created_at et updated_at (automatiques)
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('taches');
    }
};
