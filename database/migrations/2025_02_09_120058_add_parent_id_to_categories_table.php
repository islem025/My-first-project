<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            // Ajout de la colonne 'parent_id' pour la gestion des sous-catégories
            $table->foreignId('parent_id')
                ->nullable() // Permet à la catégorie principale de ne pas avoir de parent
                ->constrained('categories') // Référence à la même table
                ->onDelete('cascade'); // Supprime les sous-catégories lorsque la catégorie parente est supprimée
        });
    }

    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropForeign(['parent_id']);
            $table->dropColumn('parent_id');
        });
    }
};

