<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('club_gallery_items', function (Blueprint $table) {
            $table->unsignedSmallInteger('embed_width')->nullable();
            $table->unsignedSmallInteger('embed_height')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('club_gallery_items', function (Blueprint $table) {
            $table->dropColumn(['embed_width', 'embed_height']);
        });
    }
};
