<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('auction_deposits', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('auction_id');
            $table->unsignedBigInteger('buyer_id');

            $table->decimal('amount', 18, 2);

            $table->string('status', 32);

            $table->timestamp('resolved_at')->nullable();

            $table->timestamps();

            $table->unique(['auction_id', 'buyer_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('auction_deposits');
    }
};
