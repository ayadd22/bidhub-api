<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('auctions', function (Blueprint $table) {
            $table->foreign('product_id')
                ->references('id')->on('products');

            $table->foreign('winner_id')
                ->references('id')->on('users');

            $table->foreign('cancelled_by')
                ->references('id')->on('users');
        });
    }

    public function down(): void
    {
        Schema::table('auctions', function (Blueprint $table) {
            $table->dropForeign(['product_id']);
            $table->dropForeign(['winner_id']);
            $table->dropForeign(['cancelled_by']);
        });
    }
};
