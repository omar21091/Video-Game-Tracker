<?php
namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Game;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class ReviewController extends Controller
{
    /**
     * Display a listing of reviews.
     * Admins see all reviews; regular users see only their reviews.
     */
    public function index()
    {
        if (Gate::allows('view-all-reviews')) {
            // Admin sees all reviews
            $reviews = Review::with('game', 'user')->paginate(10);
        } else {
            // Regular user sees only their reviews
            $reviews = Review::where('user_id', Auth::id())->with('game')->paginate(10);
        }

        return view('reviews.index', compact('reviews'));
    }

    /**
     * Show the form for creating a new review.
     */
    public function create()
    {
        // Check if the user is an admin
        if (Gate::allows('view-all-reviews')) {
            // Admin sees all games
            $games = Game::all();
        } else {
            // Regular user sees only their games
            $games = Game::where('user_id', Auth::id())->get();
        }
    
        return view('reviews.create', compact('games'));
    }
    

    /**
     * Store a newly created review in the database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'game_id' => 'required|exists:games,id',
            'rating' => 'required|integer|min:1|max:5',
            'review_text' => 'required|string|max:1000',
        ]);

        Review::create([
            'user_id' => Auth::id(), // Tie review to the logged-in user
            'game_id' => $validated['game_id'],
            'rating' => $validated['rating'],
            'review_text' => $validated['review_text'],
        ]);

        return redirect()->route('reviews.index')->with('success', 'Review added successfully.');
    }

    /**
     * Display the specified review.
     * Only allow users to view their own reviews or allow admins to view any review.
     */
    public function show($id)
    {
        $review = Review::findOrFail($id);

        if (Gate::denies('view-own-reviews', $review)) {
            abort(403, 'You are not authorized to view this review.');
        }

        return view('reviews.show', compact('review'));
    }

    /**
     * Remove the specified review from the database.
     * Allow only the review owner or an admin to delete it.
     */
    public function destroy($id)
    {
        $review = Review::findOrFail($id);

        // Allow only admins or the review owner to delete
        if (Gate::denies('view-all-reviews') && $review->user_id !== Auth::id()) {
            abort(403, 'You are not authorized to delete this review.');
        }

        $review->delete();

        return redirect()->route('reviews.index')->with('success', 'Review deleted successfully.');
    }
}
