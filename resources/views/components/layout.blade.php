<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{$title}}</title>
    <meta http-equiv="content-type" content="text/html;charset=utf-8" />
    <link href="{{ asset('css/style.css') }}" type="text/css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@600&family=Roboto+Slab:wght@700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-blue-100">
    <!-- Navbar Section -->
    <nav class="flex justify-between items-center p-4 bg-gray-800 text-white">
        <!-- Logo -->
        <div class="flex items-center">
            <img src="{{ asset('images/game.png') }}" alt="Logo" class="h-10 mr-4">
            <ul class="hidden md:flex space-x-6">
                <li><a href="/games" class="hover:text-gray-300">Home</a></li>
                <li><a href="/games/create" class="hover:text-gray-300">Insert a New Game</a></li>
                <li><a href="/auth/about" class="hover:text-gray-300">About the website</a></li>
                <li><a href="/reviews" class="hover:text-gray-300">Reviews</a></li>
                <li><a href="/profile" class="hover:text-gray-300">Profile</a></li> 
            </ul>
        </div>

        <!-- Mobile Menu Button -->
        <div class="md:hidden">
            <button id="mobile-menu-toggle" class="text-white">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>
        </div>

        <!-- Authentication Section (Login / Logout) -->
        <div class="flex items-center space-x-4">
            @auth
                <div class="text-right">
                    <span>Logged in as <strong>{{ Auth::user()->username }}</strong></span>
                    <form method="POST" action="/logout" class="inline-block ml-4">
                        @csrf
                        <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded-md hover:bg-red-600">Logout</button>
                    </form>
                </div>
            @endauth

            @guest
                <a href="/login" class="bg-blue-500 text-white px-4 py-2 rounded-md hover:bg-blue-600">Sign In</a>
            @endguest
        </div>
    </nav>

    <!-- Mobile Menu (Hidden by default) -->
    <div id="mobile-menu" class="md:hidden bg-gray-800 text-white p-4 hidden">
        <ul class="space-y-4">
            <li><a href="/games" class="hover:text-gray-300">Home</a></li>
            <li><a href="/games/create" class="hover:text-gray-300">Insert a New Game</a></li>
            <li><a href="/auth/about" class="hover:text-gray-300">About the website</a></li>
            <li><a href="/reviews" class="hover:text-gray-300">Reviews</a></li>
            <li><a href="/profile" class="hover:text-gray-300">Profile</a></li>
        </ul>
    </div>

    <!-- Search Bar Section (Placed below the header) -->
    <div class="bg-gray-800 text-white py-4">
        <div class="container mx-auto flex justify-center items-center">
            <form method="GET" action="/search" class="flex items-center w-full sm:w-1/2 space-x-2">
                <input 
                    type="text" 
                    name="query" 
                    value="{{ old('query', request()->query('query')) }}" 
                    placeholder="Search..." 
                    class="px-3 py-2 w-full rounded-md border border-gray-300 text-black focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    required
                >
                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded-md hover:bg-blue-600">
                    Search
                </button>
            </form>
        </div>
    </div>

    <!-- Main Content Section -->
    <div class="content px-4 py-6">
        {{$slot}}
    </div>

    <script>
        // Toggle mobile menu visibility
        document.getElementById("mobile-menu-toggle").addEventListener("click", function() {
            const menu = document.getElementById("mobile-menu");
            menu.classList.toggle("hidden");
        });
    </script>
</body>
</html>
