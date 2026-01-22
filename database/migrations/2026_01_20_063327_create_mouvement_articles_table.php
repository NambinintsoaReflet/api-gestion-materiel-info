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
        Schema::create('mouvement_articles', function (Blueprint $table) {
            $table->id();
            // 1. Créer la colonne id_article (Indispensable !)
            $table->unsignedBigInteger('id_article');

            $table->unsignedBigInteger('demande_achat_id')->nullable();
            $table->integer('quantity');
            $table->date('dateReception');
            $table->string('site');
            $table->string('type');
            $table->string('affectation')->nullable(); // Retirer ->after() ici

            // 2. Définir la clé étrangère
            $table->foreign('id_article')->references('id')->on('articles')->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mouvement_articles');
    }
};
