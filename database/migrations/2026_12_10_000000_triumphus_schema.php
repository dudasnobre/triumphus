<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->string('role', 10)->default('user')->index(); // admin | user
        });
        Schema::create('championships', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('sport', 10);                    // futsal | volei
            $t->string('status', 10)->default('draft'); // draft | published | finished
            $t->date('starts_on')->nullable();
            $t->date('ends_on')->nullable();
            $t->timestamps();
        });
        Schema::create('teams', function (Blueprint $t) {
            $t->id();
            $t->foreignId('championship_id')->constrained()->cascadeOnDelete();
            $t->string('name');
            $t->string('shield_path')->nullable();
            $t->timestamps();
            $t->unique(['championship_id', 'name']);
        });
        Schema::create('players', function (Blueprint $t) {
            $t->id();
            $t->foreignId('team_id')->constrained()->cascadeOnDelete();
            $t->string('name');
            $t->unsignedTinyInteger('number')->nullable();
            $t->string('position', 20)->nullable();
            $t->string('photo_path')->nullable();
            $t->timestamps();
        });
        Schema::create('games', function (Blueprint $t) {
            $t->id();
            $t->foreignId('championship_id')->constrained()->cascadeOnDelete();
            $t->foreignId('home_team_id')->nullable()->constrained('teams')->nullOnDelete();
            $t->foreignId('away_team_id')->nullable()->constrained('teams')->nullOnDelete();
            $t->unsignedTinyInteger('round')->nullable(); // mata-mata: 1 = primeira fase
            $t->unsignedTinyInteger('slot')->nullable();
            $t->dateTime('scheduled_at')->nullable();
            $t->string('venue')->nullable();
            $t->string('status', 10)->default('scheduled'); // scheduled | live | finished
            $t->unsignedSmallInteger('home_score')->nullable(); // gols (futsal) ou sets (vôlei)
            $t->unsignedSmallInteger('away_score')->nullable();
            $t->json('set_scores')->nullable();                 // vôlei: [[25,20],[22,25],...]
            $t->timestamps();
            $t->index(['championship_id', 'status']);
        });
        Schema::create('game_events', function (Blueprint $t) {
            $t->id();
            $t->foreignId('game_id')->constrained()->cascadeOnDelete();
            $t->foreignId('team_id')->constrained()->cascadeOnDelete();
            $t->foreignId('player_id')->nullable()->constrained()->nullOnDelete();
            $t->string('type', 10); // goal | yellow | red
            $t->unsignedTinyInteger('minute')->default(0);
            $t->timestamps();
        });
        Schema::create('votes', function (Blueprint $t) {
            $t->id();
            $t->foreignId('game_id')->constrained()->cascadeOnDelete();
            $t->foreignId('player_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->timestamps();
            $t->unique(['game_id', 'user_id']); // 1 voto por pessoa por partida
        });
        Schema::create('gallery_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('championship_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->constrained();
            $t->string('path');
            $t->string('caption')->nullable();
            $t->timestamps();
        });
    }
    public function down(): void
    {
        foreach (['gallery_items','votes','game_events','games','players','teams','championships'] as $x) Schema::dropIfExists($x);
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn('role'));
    }
};
