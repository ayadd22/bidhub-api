<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('proxy_bids', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('auction_id');
            $table->unsignedBigInteger('buyer_id');

            $table->decimal('maximum_bid', 18, 2);

            $table->boolean('is_active')->default(true);

            $table->dateTime('limit_set_at');

            $table->timestamps();

            $table->unique(['auction_id', 'buyer_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('proxy_bids');
    }
};
