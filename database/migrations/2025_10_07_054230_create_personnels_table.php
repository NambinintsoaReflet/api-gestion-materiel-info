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
        Schema::create('personnels', function (Blueprint $table) {
            $table->id();

            // Champs principaux
            $table->string('matricule');
            $table->string('nom_personnel');
            $table->string('prenom_personnel')->nullable();
            $table->string('fonction_personnel');
            
            // Infos professionnelles
            $table->string('service')->nullable();
            $table->string('poste')->nullable();

            // Localisation
            $table->string('site');

            // Contact
            $table->string('telephone')->nullable();
            $table->string('email')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('personnels');
    }
};
