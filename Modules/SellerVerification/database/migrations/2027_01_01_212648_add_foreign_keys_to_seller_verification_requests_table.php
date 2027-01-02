<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('seller_verification_requests', function (Blueprint $table) {
            $table->foreign('user_id')
                ->references('id')->on('users');

            $table->foreign('identity_document_media_id')
                ->references('id')->on('media');

            $table->foreign('selfie_media_id')
                ->references('id')->on('media');

            $table->foreign('reviewed_by')
                ->references('id')->on('users');
        });
    }

    public function down(): void
    {
        Schema::table('seller_verification_requests', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropForeign(['identity_document_media_id']);
            $table->dropForeign(['selfie_media_id']);
            $table->dropForeign(['reviewed_by']);
        });
    }
};
