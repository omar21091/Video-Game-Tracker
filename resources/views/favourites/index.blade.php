<x-layout title="Your Favorite Games">
    <h1 class="text-3xl">Your Favorite Games</h1>

    @if($favorites->isEmpty())
        <p>You haven't added any favorites yet.</p>
    @else
        <ul>
            @foreach($favorites as $game)
                <li>{{ $game->title }} - {{ $game->year }}</li>
            @endforeach
        </ul>
    @endif
</x-layout>
