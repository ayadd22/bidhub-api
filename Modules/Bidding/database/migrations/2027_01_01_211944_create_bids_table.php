<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bids', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('auction_id');
            $table->unsignedBigInteger('buyer_id');

            $table->decimal('amount', 18, 2);

            $table->decimal('min_bid', 18, 2)->nullable();
            $table->decimal('max_bid', 18, 2)->nullable();

            $table->string('bid_type', 32);

            // Used only for sealed bids to allow one bid per buyer per auction.
            $table->unsignedBigInteger('sealed_buyer_id')
                ->nullable()
                ->storedAs("CASE WHEN bid_type = 'sealed' THEN buyer_id ELSE NULL END");

            $table->unique(['auction_id', 'sealed_buyer_id']);

            $table->dateTime('placed_at');

            $table->index(['auction_id', 'buyer_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bids');
    }
};
