<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Review;
use App\Models\Platform;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // Method to display the profile page
    public function showProfile()
{
    $user = auth()->user(); // Get the authenticated user

    // Get the number of games owned by the user
    $gamesCount = $user->games->count();

    // Get the number of reviews made by the user
    $reviewsCount = Review::where('user_id', $user->id)->count();

    // Get the number of favorite games
    $favoriteGamesCount = $user->favoriteGames->count();

    // Get the platform distribution (how many games for each platform)
    $platformsCount = $user->games->flatMap(function ($game) {
        return $game->platforms;
    })->countBy('name');

    // Pass data to the view
    return view('profile.profile', compact('gamesCount', 'reviewsCount', 'favoriteGamesCount', 'platformsCount'));
}

}
