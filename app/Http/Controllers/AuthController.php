<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function index()
    {
      
        return view('auth.login');
    }
    function about()
    {
        return view('auth.about');
    }
  
    public function login(Request $request)
    {
        $userDetails = [
            "email" => $request->email,
            "password" => $request->password,
        ];

        if (Auth::attempt($userDetails)) {
            $request->session()->regenerate();
            return redirect('/games');
        }

        return back();
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
    public function showFavorites()
{
    // Fetch the authenticated user's favorite games
    $favorites = auth()->user()->favoriteGames;

    // Return the view with the favorites
    return view('user.favorites', compact('favorites'));
}
}
