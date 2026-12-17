<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Player extends Model
{
    protected $guarded = [];

    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    public function events()
    {
        return $this->hasMany(GameEvent::class);
    }

    public function votes()
    {
        return $this->hasMany(Vote::class);
    }

    /** Estatísticas reais, calculadas dos eventos e votos cadastrados. */
    public function scopeWithStats($query)
    {
        return $query->withCount([
            'events as goals' => fn ($q) => $q->where('type', 'goal'),
            'events as assists' => fn ($q) => $q->where('type', 'assist'),
            'events as yellows' => fn ($q) => $q->where('type', 'yellow'),
            'events as reds' => fn ($q) => $q->where('type', 'red'),
            'votes as votes_total',
        ]);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
