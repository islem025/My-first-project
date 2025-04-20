<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->double('price')->change();
            $table->double('discount')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->decimal('price', 8, 2)->change(); // Remplacez selon le type d'origine
            $table->decimal('discount', 8, 2)->nullable(false)->change(); // Ajustez si nécessaire
        });
    }
};
