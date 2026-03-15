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
        Schema::create('imageries', function (Blueprint $table) {
            $table->id();
              $table->unsignedBigInteger('actualite_id'); // clé étrangère vers users
              $table->string('fichier');
              $table->integer('statut');
              $table->foreign('actualite_id')->references('id')->on('actualites')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('imageries');
    }
};
