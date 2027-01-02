<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('winner_offers', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('bid_id');
            $table->unsignedBigInteger('auction_id');

            $table->string('status', 16);

            $table->dateTime('offered_at');
            $table->dateTime('expires_at');
            $table->timestamp('responded_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('winner_offers');
    }
};
