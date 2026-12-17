<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('championships', function (Blueprint $t) {
            $t->string('gender', 10)->default('masculino')->after('sport'); // masculino | feminino
        });
        Schema::table('teams', function (Blueprint $t) {
            $t->string('gender', 10)->default('masculino')->after('sport');
            $t->foreignId('championship_id')->nullable()->change();       // time próprio, sem campeonato ainda
        });
    }

    public function down(): void
    {
        Schema::table('teams', fn (Blueprint $t) => $t->dropColumn('gender'));
        Schema::table('championships', fn (Blueprint $t) => $t->dropColumn('gender'));
    }
};
