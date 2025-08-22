@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Reviews for {{ $game->title }}</h1>

    @if ($game->reviews->count())
        <ul>
            @foreach ($game->reviews as $review)
                <li>
                    <strong>{{ $review->user->username }}</strong> rated it {{ $review->rating }}/5:
                    <p>{{ $review->review_text }}</p>
                </li>
            @endforeach
        </ul>
    @else
        <p>No reviews for this game yet.</p>
    @endif
</div>
@endsection
