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
        Schema::create('brands', function (Blueprint $table) {
            $table->id(); // Clé primaire
            $table->string('name'); // Nom du brand
            $table->text('description')->nullable(); // Description du brand
            $table->text('image')->nullable(); // Image du brand
            $table->timestamps(); // Dates de création et mise à jour
            $table->softDeletes(); // Suppression douce
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('brands');
    }
};
