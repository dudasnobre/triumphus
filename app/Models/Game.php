<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Game extends Model {
    protected $guarded = [];
    protected $casts = ['scheduled_at' => 'datetime', 'set_scores' => 'array'];
    public function championship() { return $this->belongsTo(Championship::class); }
    public function home() { return $this->belongsTo(Team::class, 'home_team_id'); }
    public function away() { return $this->belongsTo(Team::class, 'away_team_id'); }
    public function events() { return $this->hasMany(GameEvent::class); }
    public function votes() { return $this->hasMany(Vote::class); }
    public function winnerId(): ?int {
        if ($this->home_score === $this->away_score) return null;
        return $this->home_score > $this->away_score ? $this->home_team_id : $this->away_team_id;
    }
}
