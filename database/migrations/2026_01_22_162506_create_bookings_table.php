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
           Schema::create('bookings', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->foreignId('service_id')->constrained()->onDelete('cascade');
        $table->date('event_date');                // Date de l'événement
        $table->time('start_time');                // Heure de début
        $table->time('end_time');                  // Heure de fin
        $table->string('event_type');              // Type: mariage, anniversaire, etc.
        $table->string('venue_name');              // Nom du lieu
        $table->text('venue_address');             // Adresse complète
        $table->integer('expected_guests');        // Nombre d'invités
        $table->text('special_requests')->nullable(); // Demandes spéciales
        $table->decimal('total_price', 10, 2);     // Prix total
        $table->enum('status', ['pending', 'confirmed', 'cancelled', 'completed'])
              ->default('pending');
        $table->timestamps();                      // created_at, updated_at


        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
