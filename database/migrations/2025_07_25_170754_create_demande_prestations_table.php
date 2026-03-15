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
        Schema::create('demande_prestations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('type_prestation_id'); // clé étrangère vers users
            $table->unsignedBigInteger('user_id'); // clé étrangère vers users
            $table->string('fichier');
            $table->integer('statut');
            $table->foreign('type_prestation_id')->references('id')->on('type_prestations')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('demande_prestations');
    }
};
