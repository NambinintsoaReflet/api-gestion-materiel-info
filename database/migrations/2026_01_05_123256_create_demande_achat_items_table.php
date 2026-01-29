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
            $table->string('projet');
            $table->string('status');
            $table->text('motif_refus')->nullable();
            $table->date('date_facture')->nullable();
            $table->date('date_bc')->nullable();
            $table->string('num_bc')->nullable();
            $table->string('categorie');
            $table->decimal('prix_unitaire', 15, 2)->nullable();
            $table->decimal('remise', 5, 2)->nullable();
            $table->decimal('tva', 5, 2)->nullable();
            $table->decimal('frais_livraison', 10, 2)->nullable();
            $table->string('fournisseur')->nullable();
            $table->string('etat_materiel')->nullable();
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
