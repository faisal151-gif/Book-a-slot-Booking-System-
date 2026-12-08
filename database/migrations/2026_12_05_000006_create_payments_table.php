<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('bookings')->restrictOnDelete();
            $table->string('tran_id', 64)->unique();
            $table->string('val_id', 64)->nullable();
            $table->string('bank_tran_id', 64)->nullable();
            $table->decimal('amount', 10, 2);
            $table->char('currency', 3)->default('BDT');
            $table->enum('status', ['initiated', 'paid', 'failed', 'cancelled', 'refunded'])->default('initiated');
            $table->string('payment_method', 40)->nullable();
            $table->json('gateway_response')->nullable();
            $table->dateTime('paid_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
