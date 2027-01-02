<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('actor_id')->nullable();
            $table->string('actor_type', 20);

            $table->string('action', 100);

            // Polymorphic relation: auditable_type + auditable_id
            $table->string('auditable_type', 100);
            $table->unsignedBigInteger('auditable_id');

            $table->json('changes')->nullable();

            $table->timestamp('created_at')->useCurrent();

            $table->index(['auditable_type', 'auditable_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};
