<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('playlists', function (Blueprint $table) {
            $table->integer('lesson_count')->default(0);
            $table->string('total_duration')->nullable();
            $table->string('views_count')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('playlists', function (Blueprint $table) {
            $table->dropColumn(['lesson_count', 'total_duration', 'views_count']);
        });
    }
};
