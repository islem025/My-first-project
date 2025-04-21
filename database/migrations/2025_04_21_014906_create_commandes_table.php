<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCommandesTable extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('commandes')) {
            Schema::create('commandes', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->unsignedBigInteger('user_id');
                $table->decimal('total', 10, 2);
                $table->enum('statut', ['en_attente', 'payée', 'expédiée', 'livrée', 'annulée']);
                $table->string('mode_paiement', 50);
                $table->text('adresse_livraison');
                $table->dateTime('date_commande');
                $table->dateTime('date_livraison')->nullable();
                $table->timestamps();
    
                $table->foreign('user_id')->references('id')->on('users');
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('commandes');
    }
}
