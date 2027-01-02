<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            $table->foreign('reporter_id')
                ->references('id')->on('users');

            $table->foreign('reviewed_by')
                ->references('id')->on('users');
        });

        Schema::table('platform_settings', function (Blueprint $table) {
            $table->foreign('updated_by')
                ->references('id')->on('users');
        });

        Schema::table('audit_logs', function (Blueprint $table) {
            $table->foreign('actor_id')
                ->references('id')->on('users');
        });
    }

    public function down(): void
    {
        Schema::table('reports', function (Blueprint $table) {
            $table->dropForeign(['reporter_id']);
            $table->dropForeign(['reviewed_by']);
        });

        Schema::table('platform_settings', function (Blueprint $table) {
            $table->dropForeign(['updated_by']);
        });

        Schema::table('audit_logs', function (Blueprint $table) {
            $table->dropForeign(['actor_id']);
        });
    }
};
