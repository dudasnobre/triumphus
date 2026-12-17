<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Championship extends Model {
    protected $guarded = [];
    protected $casts = ['starts_on' => 'date', 'ends_on' => 'date'];
    public function teams() { return $this->hasMany(Team::class); }
    public function games() { return $this->hasMany(Game::class); }
    public function gallery() { return $this->hasMany(GalleryItem::class); }
    public function scopePublic($q) { return $q->whereIn('status', ['published', 'finished']); }
}
