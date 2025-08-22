<x-layout title="Show the details for a game">
    <div class="game-details">
        <h1>{{ $game->title }}</h1>
        <p><strong>Year:</strong> {{ $game->year }}</p>
        <p><strong>Company:</strong> {{ $game->company }}</p>
        <p><strong>Description:</strong> {{ $game->description }}</p>

        <div class="actions">
            <a href='/games/{{ $game->id }}/edit'>
                <button class="edit-btn">Edit</button>
            </a>

            <form method="POST" action="/games/{{ $game->id }}">
    @csrf
    @method('DELETE')
    <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded-md hover:bg-red-600">Delete</button>
</form>
        </div>
    </div>
</x-layout>
