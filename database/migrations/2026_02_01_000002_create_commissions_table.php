<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('commissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->unsignedBigInteger('price')->default(0);
            $table->text('image')->nullable();            // JSON array path gambar
            $table->unsignedInteger('slots')->default(1);
            $table->unsignedInteger('slots_taken')->default(0);
            $table->string('status')->default('open');    // open | closed
            $table->timestamps();
        });

        Schema::create('commission_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('commission_id')->constrained()->cascadeOnDelete();
            $table->foreignId('from_user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('to_user_id')->constrained('users')->cascadeOnDelete();
            $table->text('description')->nullable();
            $table->text('reference_image')->nullable();  // JSON array path gambar
            $table->boolean('accepted_tos')->default(false);
            $table->string('status')->default('pending'); // pending | accepted | refused
            $table->boolean('is_read')->default(false);
            $table->text('rejection_reason')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('commission_requests');
        Schema::dropIfExists('commissions');
    }
};
