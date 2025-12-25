<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('feed_id')->constrained();
            $table->foreignId('user_id')->constrained();
            $table->string('code')->unique();
            $table->string('title');
            $table->longText('content');
            $table->string('media_1')->nullable();
            $table->string('media_2')->nullable();
            $table->string('media_3')->nullable();
            $table->enum('status', ['open', 'onprogress', 'resolved', 'rejected'])->default('open');
            $table->string('target_institution');
            $table->string('target_department');
            $table->timestamps();
            $table->timestamp('completed_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
