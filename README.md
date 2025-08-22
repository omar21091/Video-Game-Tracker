# Assignment 2 - Omar Ali U2066752

## Table of Contents
- [Introduction](#introduction)
- [How to Run the Website](#how-to-run-the-website)
  - [Test Logins](#test-logins)
- [Features](#features)
  - [Review Feature](#review-feature)
  - [Favourites Feature](#favourites-feature)
  - [Platforms Feature](#platforms-feature)
  - [User Profile Feature](#user-profile-feature)
- [Additional Features](#additional-features)
  - [Responsive Design And Tailwind](#responsive-design-and-tailwind)
  - [Authorisation](#authorisation)
- [Evaluation](#evaluation)

## Introduction

The website has been further developed to enable users to store their games and engage with them in meaningful ways. Users can:
- Write reviews for their games.
- Track the number of games they own on various platforms and mark favourites.
- View game statistics on their user profile.

The website is built using the Laravel framework with PHP for backend development. On the frontend, Tailwind CSS and JavaScript have been utilised to create a modern and responsive design..

## How to Run the Website

Once the GitHub repository has been cloned, follow the steps below to set up and access the website:

1.  Check the env file and make sure it matches the env code below and Start the local server on xampp.

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=game
DB_USERNAME=root
DB_PASSWORD=
```


2. Navigate to the login page by visiting: [http://localhost/login](http://localhost/login).
3. Use the test credentials provided below to log in.

### Test Logins

#### Admin Login
- **Username**: john@example.com  
- **Password**: password123  

#### User Login
- **Username**: jane@example.com  
- **Password**: securepass  

## Features

### Review Feature

**Purpose**  
The Review feature allows users to add reviews for games they own. This helps users track their thoughts, experiences, and ratings for each game. Additionally, it provides users with a personalised record of their feedback on the games they have played.

**Controller**

The review page features a table that allows users to create and delete reviews while displaying the details of each review

```php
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

```

**Eloquent relationship**  

In the Review model, the code below uses Eloquent relationships, specifically a belongsTo relationship, to associate reviews with both users and games.


```php
// Review Model
public function game()
{
    return $this->belongsTo(Game::class);
}

public function user()
{
    return $this->belongsTo(User::class);
}

```

In the Game model, the code below defines the inverse relationship, indicating that a game can have multiple reviews.

```php
public function reviews()
    {
        return $this->hasMany(Review::class);
    }
```
The code below defines the inverse relationship in the User model, indicating that a user can write multiple reviews
```php
public function reviews()
  {
    return $this->hasMany(Review::class);
}
```
The table below, called reviews, links users to games by storing the user and game data. It helps connect everything together. I also implemented code to ensure that if a user is deleted, their reviews are removed, and if a game is deleted, the reviews for that specific game are also deleted.
```php
 Schema::create('reviews', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Links to users table
        $table->foreignId('game_id')->constrained()->onDelete('cascade'); // Links to games table
        $table->integer('rating')->unsigned();
        $table->text('review_text');
        $table->timestamps();
    });

```

### Favourites Feature
**Purpose**

The purpose of the favourites feature is to give users the option to like the games they own, allowing them to highlight the ones they are most fond of. This is important as it establishes a connection between the user and the game. Additionally, it simplifies navigating a large list of games, making it easier to locate specific ones.

**Eloquent Relationship**

The User model defines a many-to-many relationship with the Game model through the favouriteGames method

```php
// User Model
public function favoriteGames()
{
    return $this->belongsToMany(Game::class, 'favorites');
}

```
Similarly, the Game model defines the inverse of this many-to-many relationship through the favoritedBy method, which connects to the User model via the favourites table.

```php
public function favoritedBy()
{
    return $this->belongsToMany(User::class, 'favorites');
}

```
The favourite_game_user table is used to store the relationship between users and games. It contains the foreign keys from both models (user_id and game_id) to establish the connection.


```php
Schema::create('favorite_game_user', function (Blueprint $table) {
            $table->id();
            $table->foreignId('game_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->timestamps();

            // Ensure that a user can't favorite the same game multiple times
            $table->unique(['game_id', 'user_id']);
        });

```
**View**

The view below demonstrates how the favourites section is implemented, including the actions for favouriting and unfavouriting a game

```php
<!-- Favorites Section -->
<td class="px-4 py-3">
    @if(auth()->user()->favoriteGames->contains($game))
        <form action="/games/{{ $game->id }}/unfavorite" method="POST">
            @csrf
            <button type="submit" class="text-yellow-500">
                ★ Unfavorite
            </button>
        </form>
    @else
        <form action="/games/{{ $game->id }}/favorite" method="POST">
            @csrf
            <button type="submit" class="text-gray-500">
                ☆ Add to Favorites
            </button>
        </form>
    @endif
</td>

```
**Filtering Logic**

The code below creates a dropdown filter for a list of games. It uses HTML and JavaScript to automatically submit the form when the user selects an option, displaying either all games or only favourites based on the selection
```php
<!-- Filter Dropdown -->
<div class="mb-4 flex justify-between items-center">
    <form method="GET" action="{{ url('/games') }}">
        <select name="filter" id="filterSelect" class="border border-gray-300 rounded-md p-2 bg-gray-700 text-white w-full sm:w-auto" onchange="this.form.submit()">
            <option value="all" {{ request('filter') === 'all' ? 'selected' : '' }}>Show All</option>
            <option value="favorites" {{ request('filter') === 'favorites' ? 'selected' : '' }}>Show Favorites</option>
        </select>
    </form>
</div>
```

### Platforms Feature

**Purpose**

The purpose of the platform feature is to identify which game belongs to which console. This helps users determine the platform required for a game, ensuring they know which console is needed. This is important as users may not own the console required for a specific game

**Eloquent Relationship**

The platforms method in the Game model defines a many-to-many relationship between Game and Platform
```php
public function platforms()
{
    return $this->belongsToMany(Platform::class, 'game_platform');
}
```
In the platform model, the games method defines the inverse of this relationship, indicating that a platform can host multiple games
```php
    public function games()
    {
        return $this->belongsToMany(Game::class, 'game_platform');
    }
```
It utilises the schema below to maintain these records, establishing a connection with the table that links platforms to games
```php
Schema::create('platforms', function (Blueprint $table) {
        $table->id();
        $table->string('name')->unique(); // Platform name (e.g., PC, PS5, Xbox)
        $table->timestamps();
    });
```

**View**

This is the view used for creating a platform and the logic executed when a platform is selected.
```php
 <!-- Platform Section -->
<td class="px-4 py-3">
    <form action="{{ url('/games/' . $game->id . '/store-platform') }}" method="POST" class="flex items-center">
        @csrf
        <label for="platforms" class="mr-2 text-gray-300">Select Platform:</label>
        <select name="platforms" id="platforms" class="p-2 rounded bg-gray-700 text-white">
            <option value="">Select a Platform</option>
            @foreach($platforms as $platform)
                <option value="{{ $platform->id }}" @if($game->platforms->contains($platform)) selected @endif>
                    {{ $platform->name }}
                </option>
            @endforeach
        </select>
        <button type="submit" class="ml-2 mt-2 bg-blue-500 text-white p-2 rounded">Update</button>
    </form>
</td>
```
**Controller**

Below is the logic for storing and updating platforms.
```php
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
```

### User Profile Feature

**Purpose**

The purpose of the user profile is to display users' statistics, helping them track their collection log to instantly see how many games they own, along with other details. This is important as it keeps users informed at every step about what they have included or favourited in their game collection

**Eloquent Relationships**

The code below demonstrates a one-to-many relationship, where one user can own multiple games
```php
public function games()
{
    return $this->hasMany(Game::class); // Each user has many games
}
```

The code below has a Many-to-Many relationship. As, one user can favor many games, and one game can also be favorited by many users.
```php
// User Model
public function favoriteGames()
{
    return $this->belongsToMany(Game::class, 'user_game', 'user_id', 'game_id'); 
   
}
```
The code demonstrates a one-to-many relationship, where a user can create multiple reviews. A user is able to review several games
```php
// User Model
public function reviews()
{
    return $this->hasMany(Review::class); // A user has many reviews
}
```
The code below uses a many-to-many relationship, which is essential for the user profile to gather data and record the results.
```php
// Game Model
public function platforms()
{
    return $this->belongsToMany(Platform::class, 'game_platform', 'game_id', 'platform_id');
   
}
```

**Controller**

The code below takes the numbers and updates the profiles accordingly.

```php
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
```

**View**

Below is the code where I customised the page using Tailwind and JavaScript to enhance the appearance of the graphs. I utilised a library called ApexCharts to create modern, visually appealing graphs. An example of a chart implemented with JavaScript is shown below
```Javascript
    <!-- Add JavaScript for ApexCharts -->
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
     var optionsGamesOwned = {
                chart: {
                    type: 'bar',
                    height: 350
                },
                series: [{
                    name: 'Games Owned',
                    data: [{{ $gamesCount }}], // User's owned games count
                }],
                xaxis: {
                    categories: ['Games'],
                },
                yaxis: {
                    title: {
                        text: 'Number of Games'
                    },
                    min: 0,
                },
                plotOptions: {
                    bar: {
                        borderRadius: 4,
                        horizontal: false,
                    }
                },
                theme: {
                    mode: 'light',
                    palette: 'palette1',
                    monochrome: {
                        enabled: true,
                        color: '#1E40AF',
                        shadeTo: 'light',
                        shadeIntensity: 0.65
                    }
                }
            };

```

## Additional Features

### Responsive Design and Tailwind 

**Responsive Design**

I used overflow-x-auto to allow tables to scroll horizontally on smaller devices, ensuring no data is cut off.

```html
<div class="overflow-x-auto bg-gray-800 shadow-md rounded-lg">
    <table class="min-w-full table-auto text-sm text-gray-100">
        <thead class="bg-gray-900">
            <tr>
                <th class="px-4 py-3 text-left font-medium text-gray-200">Title</th>
                <th class="px-4 py-3 text-left font-medium text-gray-200">Year</th>
                <th class="px-4 py-3 text-left font-medium text-gray-200">Platform</th>
                <th class="px-4 py-3 text-left font-medium text-gray-200">Favorites</th>
                <th class="px-4 py-3 text-left font-medium text-gray-200">Actions</th>
            </tr>
        </thead>
        <tbody class="bg-gray-800">
```

Here, I used an SVG with a link to a container box that holds the top contents and transforms them into a dropdown menu, making them accessible on smaller devices.
```html
   <!-- Mobile Menu Button -->
        <div class="md:hidden">
            <button id="mobile-menu-toggle" class="text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>
        </div>
```

```html
<nav class="flex justify-between items-center p-4 bg-gray-800 text-white">
    <div class="flex items-center">
        <img src="{{ asset('images/game.png') }}" alt="Logo" class="h-10 mr-4">
        <ul class="flex space-x-4">
            <li><a href="/games" class="hover:text-gray-300">Home</a></li>
            <li><a href="/games/create" class="hover:text-gray-300">Insert a New Game</a></li>
            <li><a href="/auth/about" class="hover:text-gray-300">About the website</a></li>
            <li><a href="/reviews" class="hover:text-gray-300">Reviews</a></li>
            <li><a href="/profile" class="hover:text-gray-300">Profile</a></li>
        </ul>
    </div>
</nav>
```
This code utilises flex, justify-between, and items-center to ensure that the contents of the navigation bar are evenly spaced and properly aligned across all screen sizes

**Tailwind**

I have used Tailwind CSS in most of my files, with references to it called view to demonstrate how each page was styled using Tailwind. Additionally, I added a src link in the layout page to ensure Tailwind is applied to every Blade file.

TailwindCSS makes it easy to implement responsive designs using its built-in breakpoints. The main breakpoints used are:
- `sm:` for small screens (mobile devices)
- `md:` for medium screens (tablets)
- `lg:` for large screens (desktops)
- `xl:` for extra-large screens (larger desktops)



Javascript and librarys used:
```
<script src="https://cdn.tailwindcss.com"></script>
```
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600&family=Roboto+Slab:wght@700&display=swap" rel="stylesheet">

### Authorisation

**Login page**

The code ensures that users must log in before accessing the website

**Routing and Controller**
```php
// Authentication Routes
Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);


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
```

**view**

Login page:

```html
<x-layout title="Sign In">
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-2xl font-bold mb-4">Sign In</h1>
        <form method="POST" action="/login" class="space-y-4">
            @csrf
            <div>
                <label for="email" class="block font-bold">Email:</label>
                <input type="text" id="email" name="email" class="border px-3 py-2 w-full rounded" />
            </div>
            <div>
                <label for="password" class="block font-bold">Password:</label>
                <input type="password" id="password" name="password" class="border px-3 py-2 w-full rounded" />
            </div>
            <div>
                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                    Sign in
                </button>
            </div>
        </form>
    </div>
</x-layout>
```

**User Games page**

The code below uses a one-to-many relationship to ensure that users have access only to their own games and cannot access games belonging to others. This is achieved through the games function defined in the User model

```php
public function games()
{
    return $this->hasMany(Game::class);
}
```

The method below uses auth()->id() to ensure that the query fetches only the games associated with the logged-in user. The where('user_id', auth()->id()) clause restricts the results to games owned by the currently logged-in user

```php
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
    

```

**Review section**

The code below demonstrates how authorisation is handled for viewing reviews. Admin users are permitted to see every review, while normal users are restricted to viewing only their own reviews

``` php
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

```

## Evaluation 

What could be improved on this website is the addition of more authorisation features. Currently, I have not implemented a 403 error page for unauthorised access, password reset functionality, account creation functionality, or login throttling. Adding these features would significantly enhance the website's security. I plan to achieve this in the future by using Laravel's built-in password reset, authorisation, and exception handling features. 

Additionally, the review page requires an update functionality to allow users to modify their reviews, which would improve the overall user experience.




















