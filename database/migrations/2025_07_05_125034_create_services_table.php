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
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('code');
            $table->string('libelle');
            $table->string('couleur');
            $table->boolean('isActive')->default(1);
            $table->boolean('localite')->default(0);
            $table->integer('user_id');
            $table->integer('user_id_update');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
   public function down(): void
{
    Schema::table('services', function (Blueprint $table) {
        $table->dropColumn(['isActive', 'localite']);
    });
}
};
