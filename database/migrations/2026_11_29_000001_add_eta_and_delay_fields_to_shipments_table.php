<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('shipments', function (Blueprint $table) {
            $table->dateTime('estimated_arrival_at')
                ->nullable()
                ->after('expected_arrival_at');

            $table->dateTime('delivered_at')
                ->nullable()
                ->after('estimated_arrival_at');

            $table->unsignedInteger('delay_minutes')
                ->default(0)
                ->after('current_status');

            $table->string('delay_severity', 20)
                ->nullable()
                ->after('delay_minutes');

            $table->string('delay_reason', 255)
                ->nullable()
                ->after('delay_severity');

            $table->index('estimated_arrival_at');
            $table->index('delay_severity');
        });
    }

    public function down(): void
    {
        Schema::table('shipments', function (Blueprint $table) {
            $table->dropIndex(['estimated_arrival_at']);
            $table->dropIndex(['delay_severity']);

            $table->dropColumn([
                'estimated_arrival_at',
                'delivered_at',
                'delay_minutes',
                'delay_severity',
                'delay_reason',
            ]);
        });
    }
};
