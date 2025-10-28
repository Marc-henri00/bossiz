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
        Schema::create('biens', function (Blueprint $table) {
            $table->id();
            $table->string('titre'); // Ex : "Studio meublé à Dakar"
            $table->text('description')->nullable();
            $table->string('type'); // Ex : Appartement, Studio, Villa
            $table->string('adresse')->nullable();
            $table->integer('nombre_chambres')->nullable();
            $table->integer('nombre_salles_bain')->nullable();
            $table->decimal('prix_nuit', 10, 2)->nullable();
            $table->string('photo_principale')->nullable(); // pour stocker la photo
            $table->unsignedBigInteger('user_id'); // propriétaire (si tu veux gérer les comptes)
            $table->timestamps();

            // Relation clé étrangère
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('biens');
    }
};
