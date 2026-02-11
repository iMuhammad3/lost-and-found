@extends('layouts.app')

@section('content')
    <div style="margin: 40px 10px 10px 40px">
        <h2>Lost & Found Items</h2>

        <form method="GET" action="/items" style="margin-bottom:20px;">
            <input type="text" name="search" placeholder="Search item name" value="{{ request('search') }}">

            <select name="status">
                <option value="">All</option>
                <option value="lost" {{ request('status') == 'lost' ? 'selected' : '' }}>Lost</option>
                <option value="found" {{ request('status') == 'found' ? 'selected' : '' }}>Found</option>
            </select>

            <button type="submit">Search</button>
        </form>

        @if (count($items) < 1)
            <p>No items found...</p>
        @endif
       <div class="items-grid">
            @foreach ($items as $item)
                <div class="item-card">

                    <div class="item-image">
                        <img
                            src="{{ $item->image
                                ? asset('storage/' . $item->image)
                                : asset('images/placeholder.jpg') }}"
                            alt="Item image">
                    </div>

                    <div class="item-body">
                        <h3>{{ $item->title }}</h3>

                        <p class="item-status {{ $item->status }}">
                            {{ ucfirst($item->status) }}
                        </p>

                        <p><strong>Category:</strong> {{ $item->category }}</p>
                        <p><strong>Location:</strong> {{ $item->location }}</p>

                        <a href="/items/{{ $item->id }}" class="item-link">
                            View Details →
                        </a>
                    </div>

                </div>
            @endforeach
            </div>

    </div>
@endsection

