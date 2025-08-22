<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Game extends Model
{
    protected $fillable = ['title', 'year', 'company', 'description', 'user_id'];

    // Relationship to User
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // You can also define a relationship to reviews
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function favoritedBy()
{
    return $this->belongsToMany(User::class, 'favorite_game_user', 'game_id', 'user_id');
}

public function platforms()
{
    return $this->belongsToMany(Platform::class, 'game_platform');
}

}
