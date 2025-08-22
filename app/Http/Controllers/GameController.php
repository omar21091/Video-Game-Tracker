<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Game;
use App\Models\Platform;

class GameController extends Controller
{
    public function index(Request $request)
    {
        // Get the filter and search query from the request
        $filter = $request->get('filter', 'all'); // Default to 'all' if not set
        $query = $request->input('query');
    
        // Fetch games based on the filter and search query
        $gamesQuery = Game::where('user_id', auth()->id());
    
        if ($filter === 'favorites') {
            // Filter by favorites if the 'favorites' option is selected
            $gamesQuery->whereHas('favoritedBy', function ($query) {
                $query->where('user_id', auth()->id());
            });
        }
    
        if ($query) {
            // Filter games by title if a search query is provided
            $gamesQuery->where('title', 'LIKE', '%' . $query . '%');
        }
    
        $games = $gamesQuery->with('platforms')->paginate(10);
    
        // Fetch all platforms to display in the dropdown
        $platforms = Platform::all();
    
        // Pass the variables to the view
        return view('games.index', compact('games', 'platforms', 'filter', 'query'));
    }
    

    public function create()
    {
        
        return view('games.create');
    }


    // Store a new game
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',        // Title is required and should not exceed 255 characters
            'year' => 'required|integer|min:1980|max:'.date('Y'), // Year is required, must be an integer, and between 1980 and the current year
            'company' => 'required|max:255',      // Company is required and should not exceed 255 characters
            'description' => 'required|max:1000', // Description is required and should not exceed 1000 characters
        ], [
            'title.required' => 'Please fill this field',
            'year.required' => 'Please fill this field',
            'year.min' => 'The year must be at least 1980.',
            'year.max' => 'The year cannot be greater than the current year.',
            'company.required' => 'Please fill this field',
            'description.required' => 'Please fill this field',
        ]);

        $game = new Game();
        $game->title = $validated['title'];
        $game->year = $validated['year'];
        $game->company = $validated['company'];
        $game->description = $validated['description'];
        $game->user_id = auth()->id(); // Associate game with the logged-in user
        $game->save();

        return redirect('/games');
    }

    // Show details of a specific game
    public function show($id)
    {
        $game = Game::findOrFail($id);

        

        return view('games.show', ['game' => $game]);
    }

    // Show the form to edit a game
    public function edit($id)
    {
        $game = Game::findOrFail($id);

        return view('games.edit', ['game' => $game]);
    }

    public function update(Request $request)
    {
        // Custom validation messages
        $validated = $request->validate([
            'title' => 'required|max:255',        // Title is required and should not exceed 255 characters
            'year' => 'required|integer|min:1980|max:'.date('Y'), // Year is required, must be an integer, and between 1980 and the current year
            'company' => 'required|max:255',      // Company is required and should not exceed 255 characters
            'description' => 'required|max:1000', // Description is required and should not exceed 1000 characters
        ], [
            'title.required' => 'Please fill this field',
            'year.required' => 'Please fill this field',
            'year.min' => 'The year must be at least 1980.',
            'year.max' => 'The year cannot be greater than the current year.',
            'company.required' => 'Please fill this field',
            'description.required' => 'Please fill this field',
        ]);
    
        $gameId = $request->input('id');
        $game = Game::find($gameId);
        $game->title = $request->input('title');
        $game->year = $request->input('year');
        $game->company = $request->input('company');
        $game->description = $request->input('description');
        $game->save();
        return redirect('/games');
    }


    public function delete($id)
    {
        // Find the game by ID or fail if not found
        $game = Game::findOrFail($id);

        // Ensure the game belongs to the authenticated user
        if ($game->user_id !== auth()->id()) {
            return redirect('/games')->with('error', 'Unauthorized action.');
        }
        // Delete the game
        $game->delete();

        return redirect('/games');
    }

    // Search functionality
    public function search(Request $request)
    {
        $query = $request->input('query');
    
        // Fetch games filtered by title and eager load platforms
        $games = Game::where('user_id', auth()->id())
                    ->where('title', 'LIKE', '%' . $query . '%')
                    ->with('platforms') // Ensure we are eager loading the platforms
                    ->paginate(10);
    
        // Fetch all platforms
        $platforms = Platform::all();
    
        // Pass the results to the view
        return view('games.index', compact('games', 'platforms'));
    }
    public function favorite($gameId)
    {
        $game = Game::findOrFail($gameId);
        
        // Add the game to the user's favorites
        auth()->user()->favoriteGames()->attach($game);
    
        return back();
    }

    public function unfavorite($gameId)
    {
    $game = Game::findOrFail($gameId);
    
    // Remove the game from the user's favorites
    auth()->user()->favoriteGames()->detach($game);

    return back();
    }

    public function addToFavorites($gameId)
    {
        $game = Game::findOrFail($gameId);
        $user = auth()->user();

        // Check if the game is already favorited
        if (!$user->favoriteGames->contains($game)) {
            $user->favoriteGames()->attach($game);  // Add to favorites
        }

        return back();
    }

    public function removeFromFavorites($gameId)
    {
        $game = Game::findOrFail($gameId);
        $user = auth()->user();

        // Check if the game is in the favorites
        if ($user->favoriteGames->contains($game)) {
            $user->favoriteGames()->detach($game);  // Remove from favorites
        }

        return back();
    }
    // Update platforms for a game
    public function updatePlatforms(Request $request, $id)
    {
        $game = Game::findOrFail($id);

        // Validate the platform IDs
        $request->validate([
            'platforms' => 'array|exists:platforms,id', // Ensure selected platforms exist
        ]);

        // Sync the platforms for the game
        $game->platforms()->sync($request->input('platforms')); // This will add or remove platforms from the game

        return back();
    }

    // Store the platform for a game (just one platform)
    public function storePlatform(Request $request, $gameId)
    {
        // Find the game by ID
        $game = Game::findOrFail($gameId);

        // Validate the platform selection
        $request->validate([
            'platforms' => 'required|exists:platforms,id',  // Ensure a valid platform ID is selected
        ]);

        // Sync the platform (this ensures only one platform is assigned)
        $game->platforms()->sync([$request->input('platforms')]);

        return back();
    }


        

}
