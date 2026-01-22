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
         Schema::create('payments', function (Blueprint $table) {
        $table->id();
        $table->foreignId('booking_id')->constrained()->onDelete('cascade');
        $table->decimal('amount', 10, 2);          // Montant payé
        $table->enum('status', ['pending', 'completed', 'failed', 'refunded'])
              ->default('pending');
        $table->string('payment_method');          // Carte, PayPal, etc.
        $table->string('transaction_id')->nullable(); // ID de transaction
        $table->timestamp('paid_at')->nullable();  // Date du paiement
        $table->timestamps();                      // created_at, updated_at


        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
