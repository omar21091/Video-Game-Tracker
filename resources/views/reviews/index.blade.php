<x-layout title="All Reviews">
    <div class="container mx-auto px-4 py-8">
        <!-- Header Section -->
            <h1 class="text-5xl font-extrabold text-center my-6 text-transparent bg-gradient-to-r from-black to-gray-800 bg-clip-text">
                All Reviews
            </h1>
            <div class="flex items-center space-x-4">
                <a href="/games" 
                   class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 transition focus:outline-none focus:ring-2 focus:ring-blue-400 focus:ring-offset-2 text-xs sm:text-sm">
                    ➕ Browse Games
                </a>
                <a href="/reviews/create" 
                   class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600 transition focus:outline-none focus:ring-2 focus:ring-green-400 focus:ring-offset-2 text-xs sm:text-sm">
                    ➕ Create a Review
                </a>
            </div>
        
        <!-- Informational Scroll Message for Smaller Devices -->
        <div class="text-center text-sm text-gray-500 mb-4 sm:hidden">
            <p>Hey Phone User!! Just swipe right on the table to see the rest of the contents.</p>
        </div>

        <!-- Reviews Table Section -->
        @if ($reviews->count())
            <div class="overflow-x-auto bg-gray-800 shadow-md rounded-lg mt-8 border border-gray-700">
                <!-- Table that will scroll horizontally on smaller screens -->
                <table class="min-w-full table-auto text-white text-xs sm:text-sm">
                    <thead class="bg-gray-700">
                        <tr>
                            <th class="border border-gray-600 px-3 py-2 sm:px-6 sm:py-3 text-left font-semibold text-gray-300">#</th>

                            <!-- Show "User" column only if the user is admin -->
                            @can('view-all-reviews')
                                <th class="border border-gray-600 px-3 py-2 sm:px-6 sm:py-3 text-left font-semibold text-gray-300">User</th>
                            @endcan

                            <th class="border border-gray-600 px-3 py-2 sm:px-6 sm:py-3 text-left font-semibold text-gray-300">Game</th>
                            <th class="border border-gray-600 px-3 py-2 sm:px-6 sm:py-3 text-left font-semibold text-gray-300">Rating</th>
                            <th class="border border-gray-600 px-3 py-2 sm:px-6 sm:py-3 text-left font-semibold text-gray-300">Review</th>
                            <th class="border border-gray-600 px-3 py-2 sm:px-6 sm:py-3 text-left font-semibold text-gray-300">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-gray-800">
                        @foreach ($reviews as $index => $review)
                            <tr class="hover:bg-gray-700">
                                <td class="border border-gray-600 px-3 py-2 sm:px-6 sm:py-3 text-gray-300">{{ $index + 1 }}</td>

                                <!-- Show "User" column only if the user is admin -->
                                @can('view-all-reviews')
                                    <td class="border border-gray-600 px-3 py-2 sm:px-6 sm:py-3 text-gray-300">{{ $review->user->username }}</td>
                                @endcan

                                <td class="border border-gray-600 px-3 py-2 sm:px-6 sm:py-3 text-gray-300">{{ $review->game->title }}</td>
                                <td class="border border-gray-600 px-3 py-2 sm:px-6 sm:py-3 text-yellow-500">⭐ {{ $review->rating }}/5</td>
                                <td class="border border-gray-600 px-3 py-2 sm:px-6 sm:py-3 text-gray-300">{{ $review->review_text }}</td>
                                <td class="border border-gray-600 px-3 py-2 sm:px-6 sm:py-3">
                                    <form action="/reviews/{{ $review->id }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this review?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 transition focus:outline-none focus:ring-2 focus:ring-red-400 focus:ring-offset-2 text-xs sm:text-sm">
                                            🗑️ Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-6 flex justify-center">
                {{ $reviews->links('pagination::tailwind') }}
            </div>

        @else
            <p class="text-gray-500 text-lg">No reviews available.</p>
        @endif
    </div>
</x-layout>
