<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('auctions', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('product_id');

            $table->string('auction_type', 32);

            $table->decimal('start_price', 18, 2);
            $table->decimal('minimum_increment', 18, 2)->nullable();
            $table->decimal('reserve_price', 18, 2)->nullable();
            $table->decimal('buy_now_price', 18, 2)->nullable();
            $table->decimal('deposit_amount', 18, 2)->default(0);

            $table->decimal('current_price', 18, 2)->nullable();

            $table->decimal('price_drop_amount', 18, 2)->nullable();
            $table->unsignedInteger('drop_interval_seconds')->nullable();
            $table->decimal('floor_price', 18, 2)->nullable();

            $table->dateTime('start_time');
            $table->dateTime('original_end_time');
            $table->dateTime('end_time');

            $table->unsignedTinyInteger('extension_count')->default(0);

            $table->string('status', 32);

            $table->unsignedBigInteger('winner_id')->nullable();
            $table->unsignedBigInteger('cancelled_by')->nullable();

            $table->text('cancellation_reason')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamp('ended_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('auctions');
    }
};
