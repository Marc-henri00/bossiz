<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Utiliser une approche SQL brute pour supprimer la contrainte
        DB::statement('ALTER TABLE `biens` DROP FOREIGN KEY `biens_user_id_foreign`');
        
        // Rendre user_id nullable
        Schema::table('biens', function (Blueprint $table) {
            $table->bigInteger('user_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('biens', function (Blueprint $table) {
            // Revert user_id to not nullable
            $table->bigInteger('user_id')->nullable(false)->change();
            // Re-ajouter la contrainte de clé étrangère
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }
};
