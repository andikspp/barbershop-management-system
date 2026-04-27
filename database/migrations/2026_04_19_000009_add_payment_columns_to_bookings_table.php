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
        Schema::table('bookings', function (Blueprint $table) {
            $table->string('payment_status', 20)->default('unpaid')->after('status');
            $table->string('payment_method', 20)->nullable()->after('payment_status');
            $table->decimal('cash_received', 12, 2)->nullable()->after('payment_method');
            $table->decimal('change_amount', 12, 2)->default(0)->after('cash_received');
            $table->timestamp('paid_at')->nullable()->after('change_amount');

            $table->index(['payment_status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropIndex(['payment_status']);
            $table->dropColumn([
                'payment_status',
                'payment_method',
                'cash_received',
                'change_amount',
                'paid_at',
            ]);
        });
    }
};
