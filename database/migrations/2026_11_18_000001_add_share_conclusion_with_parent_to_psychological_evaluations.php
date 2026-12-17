<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('psychological_evaluations', function (Blueprint $table) {
            $table->boolean('share_conclusion_with_parent')->default(false);
        });
    }

    public function down(): void
    {
        Schema::table('psychological_evaluations', function (Blueprint $table) {
            $table->dropColumn('share_conclusion_with_parent');
        });
    }
};
