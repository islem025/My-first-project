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
            $table->string('name'); // Nom du category
            $table->text('description')->nullable(); // Description du category
            $table->text('image')->nullable(); // Image du category
            $table->timestamps(); // Dates de création et mise à jour
            $table->softDeletes(); // Suppression douce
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
