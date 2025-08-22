<x-layout title="Create a Review">
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-5xl font-extrabold text-center my-6 text-transparent bg-gradient-to-r from-black to-gray-800 bg-clip-text">
            Write a Review
        </h1>

        <form action="/reviews" method="POST" class="space-y-6">
            @csrf

            <!-- Select Game -->
            <div>
                <label for="game_id" class="block text-sm font-medium text-gray-300">Select Game</label>
                <select name="game_id" id="game_id" class="w-full bg-gray-700 border-gray-600 text-white p-3 rounded-md focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    @foreach ($games as $game)
                        <option value="{{ $game->id }}">{{ $game->title }}</option>
                    @endforeach
                </select>
                @error('game_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <!-- Rating -->
            <div>
                <label for="rating" class="block text-sm font-medium text-gray-300">Rating</label>
                <select name="rating" id="rating" class="w-full bg-gray-700 border-gray-600 text-white p-3 rounded-md focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    @for ($i = 1; $i <= 5; $i++)
                        <option value="{{ $i }}">{{ $i }}</option>
                    @endfor
                </select>
                @error('rating') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <!-- Review Text -->
            <div>
                <label for="review_text" class="block text-sm font-medium text-gray-300">Review</label>
                <textarea name="review_text" id="review_text" rows="5" class="w-full bg-gray-700 border-gray-600 text-white p-3 rounded-md focus:ring-2 focus:ring-blue-500 focus:outline-none"></textarea>
                @error('review_text') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <!-- Submit Button -->
            <div class="flex justify-center">
                <button type="submit" class="w-full px-6 py-3 bg-blue-600 text-white rounded-lg shadow-lg hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-300 transform transition-all duration-300">
                    Submit Review
                </button>
            </div>
        </form>
    </div>
</x-layout>
