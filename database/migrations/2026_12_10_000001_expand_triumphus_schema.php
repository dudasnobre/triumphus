<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('teams', function (Blueprint $table) {
            $table->string('acronym', 10)->nullable()->after('name');
            $table->string('category', 30)->nullable()->after('acronym');
            $table->string('sport', 10)->nullable()->after('category');
            $table->string('coach', 80)->nullable()->after('sport');
            $table->string('color', 7)->nullable()->after('coach');
            $table->string('status', 10)->default('active')->after('shield_path');
        });

        Schema::table('players', function (Blueprint $table) {
            $table->string('nickname', 60)->nullable()->after('name');
            $table->string('role', 30)->nullable()->after('position');
            $table->string('status', 10)->default('active')->after('role');
        });

        Schema::table('games', function (Blueprint $table) {
            $table->string('period', 30)->nullable()->after('status');
            $table->unsignedSmallInteger('minute')->nullable()->after('period');
        });

        Schema::table('game_events', function (Blueprint $table) {
            $table->string('type', 30)->change();
            $table->string('detail', 120)->nullable()->after('minute');
        });
    }

    public function down(): void
    {
        Schema::table('game_events', function (Blueprint $table) {
            $table->dropColumn('detail');
            $table->string('type', 10)->change();
        });

        Schema::table('games', function (Blueprint $table) {
            $table->dropColumn(['period', 'minute']);
        });

        Schema::table('players', function (Blueprint $table) {
            $table->dropColumn(['nickname', 'role', 'status']);
        });

        Schema::table('teams', function (Blueprint $table) {
            $table->dropColumn(['acronym', 'category', 'sport', 'coach', 'color', 'status']);
        });
    }
};
