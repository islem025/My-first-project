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
        Schema::create('products', function (Blueprint $table) {
                $table->id(); // Clé primaire
                $table->string('name'); // Nom du produit
                $table->text('description')->nullable(); // Description du produit
                $table->decimal('price', 10, 3); // Prix
                $table->decimal('discount', 5, 3)->default(0); // Remise
                $table->integer('stock')->default(0); // Quantité en stock
                $table->text('image')->nullable(); // Image du produit
                $table->string('sku')->unique(); // Référence unique
<<<<<<< HEAD
                $table->string('status')->nullable(); 
=======
                $table->foreignId('active')->constrained('status')->onDelete('cascade'); // Status
>>>>>>> 62ee64e7cc72707499b974bf8c0d06e54fc5f136
                $table->foreignId('category_id')->constrained('categories')->onDelete('cascade'); // Catégorie
                $table->foreignId('brand_id')->constrained('brands')->onDelete('cascade'); // Marque
                $table->timestamps(); // Dates de création et mise à jour
                $table->softDeletes(); // Suppression douce
         });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
