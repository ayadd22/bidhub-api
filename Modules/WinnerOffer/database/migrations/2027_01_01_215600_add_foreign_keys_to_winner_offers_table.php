<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('winner_offers', function (Blueprint $table) {
            $table->foreign('bid_id')
                ->references('id')->on('bids');

            $table->foreign('auction_id')
                ->references('id')->on('auctions');
        });
    }

    public function down(): void
    {
        Schema::table('winner_offers', function (Blueprint $table) {
            $table->dropForeign(['bid_id']);
            $table->dropForeign(['auction_id']);
        });
    }
};
