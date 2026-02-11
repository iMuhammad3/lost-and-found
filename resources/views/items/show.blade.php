@extends('layouts.app')

@section('content')
    <style>
        .detail-link{
            color: rgb(154, 162, 174);
            padding: 10px;
        }
    </style>
    
    <div style="margin: 30px">

        <h2>{{ $item->title }}</h2>

        <p>Status: <strong>{{ ucfirst($item->status) }}</strong></p>

        <img
             src="{{ $item->image
                ? asset('storage/' . $item->image)
                : asset('images/placeholder.jpg') }}"
            alt="Item image" width="300">

        <p><strong>Description:</strong> {{ $item->description }}</p>
        <p><strong>Category:</strong> {{ $item->category }}</p>
        <p><strong>Location:</strong> {{ $item->location }}</p>
        <p><strong>Reported by:</strong> {{ $item->user->name }}</p>

        @if(auth()->check() && auth()->id() === $item->user_id)
            <a class="detail-link" href="/items/{{ $item->id }}/edit">Edit Item</a>
        @endif

        <a class="detail-link" href="/items">Back to items</a>

    </div>

    @endsection