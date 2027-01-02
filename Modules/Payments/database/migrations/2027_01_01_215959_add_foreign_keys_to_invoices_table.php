<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->foreign('winner_offer_id')
                ->references('id')->on('winner_offers');

            $table->foreign('auction_id')
                ->references('id')->on('auctions');

            $table->foreign('buyer_id')
                ->references('id')->on('users');

            $table->foreign('seller_id')
                ->references('id')->on('users');
        });
    }

    public function down(): void
    {
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropForeign(['winner_offer_id']);
            $table->dropForeign(['auction_id']);
            $table->dropForeign(['buyer_id']);
            $table->dropForeign(['seller_id']);
        });
    }
};
