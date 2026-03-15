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
    Schema::create('prets', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('user_id'); // clé étrangère vers users
        $table->integer('montant');
        $table->integer('trimestre');
        $table->integer('montant_total');
        $table->string('mode_paiement');
        $table->string('contact');
        $table->timestamps();
        $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prets');
    }
};
