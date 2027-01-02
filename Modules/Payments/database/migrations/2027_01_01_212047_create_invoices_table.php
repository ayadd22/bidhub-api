<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('winner_offer_id')->nullable()->unique();

            $table->unsignedBigInteger('auction_id');
            $table->unsignedBigInteger('buyer_id');
            $table->unsignedBigInteger('seller_id');

            $table->decimal('final_price', 18, 2);
            $table->decimal('commission_rate', 7, 4);
            $table->decimal('commission', 18, 2);
            $table->decimal('deposit_deduction', 18, 2)->default(0);
            $table->decimal('amount_due', 18, 2);

            $table->string('status', 32);

            $table->dateTime('issued_at');
            $table->dateTime('due_at');

            $table->timestamp('paid_at')->nullable();
            $table->timestamp('delivery_confirmed_at')->nullable();
            $table->timestamp('receipt_confirmed_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
