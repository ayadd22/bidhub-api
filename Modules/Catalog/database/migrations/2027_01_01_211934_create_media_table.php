<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('product_id')->nullable();

            $table->string('purpose', 32);
            $table->string('storage_key', 512)->unique();
            $table->string('visibility', 32);
            $table->boolean('is_primary')->default(false);
            $table->string('mime_type', 160);
            $table->unsignedInteger('file_size');

            $table->timestamps();

            $table->foreign('product_id')
                ->references('id')
                ->on('products')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media');
    }
};
