<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('wallet_transactions', function (Blueprint $table) {
            $table->foreign('wallet_id')
                ->references('id')->on('wallets');

            $table->foreign('auction_deposit_id')
                ->references('id')->on('auction_deposits');

            $table->foreign('invoice_id')
                ->references('id')->on('invoices');

            $table->foreign('reversal_of_id')
                ->references('id')->on('wallet_transactions');
        });

        Schema::table('wallets', function (Blueprint $table) {
            $table->foreign('user_id')
                ->references('id')->on('users');
        });
    }

    public function down(): void
    {
        Schema::table('wallet_transactions', function (Blueprint $table) {
            $table->dropForeign(['wallet_id']);
            $table->dropForeign(['auction_deposit_id']);
            $table->dropForeign(['invoice_id']);
            $table->dropForeign(['reversal_of_id']);
        });

        Schema::table('wallets', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
        });
    }
};
