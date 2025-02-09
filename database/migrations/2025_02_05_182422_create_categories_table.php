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
    Schema::create('categories', function (Blueprint $table) {
        $table->id(); // Clé primaire
        $table->string('name')->default('Nom par défaut'); // Nom de la catégorie avec valeur par défaut
        $table->text('description')->nullable(); // Description de la catégorie, peut être nulle
        $table->text('image')->nullable(); // Image de la catégorie, peut être nulle
        $table->timestamps(); // Ajoute les colonnes created_at et updated_at
        $table->softDeletes(); // Ajoute la colonne deleted_at pour la suppression douce
    });
}

    

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
