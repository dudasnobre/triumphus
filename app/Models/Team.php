<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    protected $guarded = [];

    public function championship()
    {
        return $this->belongsTo(Championship::class);
    }

    public function followers()
    {
        return $this->belongsToMany(User::class, 'favorite_teams')->withTimestamps();
    }

    public function players()
    {
        return $this->hasMany(Player::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
