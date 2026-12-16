<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Présence des utilisateurs (application mobile) :
 *  - last_login_at  : dernière connexion
 *  - last_logout_at : dernière déconnexion (bouton ou expiration après inactivité)
 *  - last_seen_at   : dernier signal de l'application (heartbeat toutes les 30 s)
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->timestamp('last_login_at')->nullable();
            $table->timestamp('last_logout_at')->nullable();
            $table->timestamp('last_seen_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['last_login_at', 'last_logout_at', 'last_seen_at']);
        });
    }
};
