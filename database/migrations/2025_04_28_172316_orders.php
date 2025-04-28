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
        Schema::dropIfExists('order_lines');

        Schema::dropIfExists('orders');
        Schema::create('orders', function (Blueprint $table) {
            $table->id(); // clé primaire auto-incrémentée
            $table->foreignId('user_id'); // Utilise foreignId pour correspondre au type de clé primaire
            $table->enum('status', ['pending', 'confirmed', 'paid', 'cancelled'])->default('pending');
            $table->double('total_amount', 10, 2)->default(0);
            $table->string('shipping_address')->nullable();
            $table->string('payment_method')->nullable();
            $table->string('full_name');
            $table->string('city');
            $table->string('phone');
            $table->timestamps();
        
            // Removed as foreignId already handles the foreign key constraint
        });
        
    }
    

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
