<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Game;
use Illuminate\Support\Facades\Auth;

class FavoritesController extends Controller
{
    // Show user's favorite games
    public function index()
    {
        // Fetch the games that the user has favorited
        $favorites = auth()->user()->favoriteGames;
        return view('favorites.index', compact('favorites'));
    }

    // Add a game to favorites
    public function addToFavorites($gameId)
    {
        $game = Game::findOrFail($gameId);
        $user = auth()->user();

        // Attach the game to the user's favorites
        $user->favoriteGames()->attach($game);

        return redirect()->back()->with('success', 'Game added to favorites.');
    }

    // Remove a game from favorites
    public function removeFromFavorites($gameId)
    {
        $game = Game::findOrFail($gameId);
        $user = auth()->user();

        // Detach the game from the user's favorites
        $user->favoriteGames()->detach($game);

        return redirect()->back()->with('success', 'Game removed from favorites.');
    }
}
