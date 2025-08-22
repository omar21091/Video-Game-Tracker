<x-layout title="Your Games">
    <!-- Title with dark gradient -->
    <h1 class="text-4xl md:text-5xl font-extrabold text-center my-6 text-transparent bg-gradient-to-r from-black to-gray-800 bg-clip-text">
        Game Collection
    </h1>

    @auth
        <!-- Filter Dropdown -->
        <div class="mb-4 flex justify-between items-center">
            <form method="GET" action="{{ url('/games') }}">
                <select name="filter" id="filterSelect" class="border border-gray-300 rounded-md p-2 bg-gray-700 text-white w-full sm:w-auto" onchange="this.form.submit()">
                    <option value="all" {{ request('filter') === 'all' ? 'selected' : '' }}>Show All</option>
                    <option value="favorites" {{ request('filter') === 'favorites' ? 'selected' : '' }}>Show Favorites</option>
                </select>
            </form>
        </div>

        <!-- Informational Scroll Message for Smaller Devices -->
        <div class="text-center text-sm text-gray-500 mb-4 sm:hidden">
            <p>Hey Phone User!! just swipe right on the table to see the rest of the contents</p>
        </div>

        <!-- Games Table -->
        @if ($games->count())
            <div class="overflow-x-auto bg-black shadow-md rounded-lg">
                <!-- Ensure table takes full width and scrolls horizontally if needed -->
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
                        @foreach($games as $game)
                            <tr class="hover:bg-gray-700">
                                <td class="px-4 py-3">{{ $game->title }}</td>
                                <td class="px-4 py-3">{{ $game->year }}</td>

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

                                <!-- Actions Section -->
                                <td class="px-4 py-3 flex items-center space-x-2 justify-start sm:justify-center">
                                    <a href="{{ url('/games/' . $game->id) }}" class="text-blue-500 hover:text-blue-700">View</a>
                                    <span class="mx-2">|</span>
                                    <form action="{{ url('/games/' . $game->id) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-700">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination Links -->
            <div class="pagination mt-6 flex justify-center">
                {{ $games->links() }}
            </div>

        @else
            <p class="text-center text-lg text-gray-500 mt-6">
                You haven't added any games yet.
            </p>
        @endif
    @else
        <p class="text-center text-lg text-gray-500 mt-6">
            You need to 
            <a href="/login" class="text-blue-500 hover:text-blue-700">sign in</a> 
            to view your games.
        </p>
    @endauth
</x-layout>
