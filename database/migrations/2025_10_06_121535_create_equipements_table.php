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
        Schema::create('equipements', function (Blueprint $table) {
            $table->id();

            // Relations
            $table->foreignId('demande_achat_id')->nullable()->constrained('demandes_achats')->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();

            // Données équipement
            $table->date('dateReception');
            $table->string('type');
            $table->string('marque')->nullable();
            $table->string('site');
            $table->string('model')->nullable();
            $table->string('numeroSerie')->nullable();
            $table->integer('quantity')->default(1);
            $table->text('description')->nullable();

                                                // Caractéristiques selon type (Ordinateur / Imprimante / Écran / Onduleur)
            $table->text('config')->nullable();
            $table->string('etat')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('equipements');
    }
};
