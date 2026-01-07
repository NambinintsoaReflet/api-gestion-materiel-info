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
        Schema::create('demande_achat_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('demande_achat_id')
                ->constrained('demandes_achat')
                ->cascadeOnDelete();

            $table->string('libelle');
            $table->integer('quantite');
            $table->string('unite');
            $table->string('emplacement');
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('demande_achat_items');
    }
};
