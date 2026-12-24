<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('club_gallery_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('club_id')->constrained()->cascadeOnDelete();
            $table->string('title', 120)->nullable();
            $table->text('caption')->nullable();
            $table->string('media_type', 16);
            $table->string('file_path')->nullable();
            $table->string('file_mime', 100)->nullable();
            $table->string('embed_provider', 16)->nullable();
            $table->text('embed_url')->nullable();
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['club_id', 'is_active', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('club_gallery_items');
    }
};
