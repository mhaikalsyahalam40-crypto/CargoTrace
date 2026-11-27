<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shipments', function (Blueprint $table) {
            $table->id();

            $table->string('shipment_number', 50)->unique();

            $table->foreignId('customer_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('carrier_id')
                ->nullable()
                ->constrained('carriers')
                ->nullOnDelete();

            $table->foreignId('origin_location_id')
                ->constrained('locations')
                ->restrictOnDelete();

            $table->foreignId('destination_location_id')
                ->constrained('locations')
                ->restrictOnDelete();

            $table->string('cargo_type', 100);
            $table->decimal('weight', 12, 2)->nullable();
            $table->decimal('volume', 12, 2)->nullable();

            $table->dateTime('expected_departure_at')->nullable();
            $table->dateTime('expected_arrival_at')->nullable();

            $table->string('current_status', 30)->default('created');

            $table->timestamps();

            $table->index('current_status');
            $table->index('expected_arrival_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipments');
    }
};
