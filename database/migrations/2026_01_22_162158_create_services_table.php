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
        $table->string('name');                    // Nom de la prestation
        $table->text('description');               // Description
        $table->decimal('price', 10, 2);          // Prix en euros
        $table->integer('duration_hours');         // Durée en heures
        $table->json('features')->nullable();      // Liste des équipements inclus
        $table->string('image')->nullable();       // URL de l'image
        $table->boolean('is_active')->default(true); // Actif/Inactif
        $table->timestamps();                      // created_at, updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
