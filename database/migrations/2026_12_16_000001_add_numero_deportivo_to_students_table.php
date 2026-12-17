<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->unsignedInteger('numero_deportivo')->nullable()->after('Categoria');
            $table->unique(['club_id', 'numero_deportivo'], 'students_club_numero_deportivo_unique');
        });
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropUnique('students_club_numero_deportivo_unique');
            $table->dropColumn('numero_deportivo');
        });
    }
};
