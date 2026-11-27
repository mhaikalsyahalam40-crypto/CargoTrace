<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shipment_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('shipment_id')
                ->constrained('shipments')
                ->cascadeOnDelete();

            $table->string('item_name', 150);
            $table->text('description')->nullable();

            $table->unsignedInteger('quantity')->default(1);

            $table->decimal('weight', 12, 2)->nullable();
            $table->decimal('volume', 12, 2)->nullable();
            $table->decimal('declared_value', 15, 2)->nullable();

            $table->timestamps();

            $table->index('item_name');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipment_items');
    }
};
