@extends('layouts.app')

@section('content')
<h2>Edit Item</h2>

<form method="POST" action="/items/{{ $item->id }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <input type="text" name="title" value="{{ $item->title }}"><br><br>

    <textarea rows="7" cols="35" name="description">{{ $item->description }}</textarea><br><br>

    <input type="text" name="category" value="{{ $item->category }}"><br><br>

    <input type="text" name="location" value="{{ $item->location }}"><br><br>

    <select name="status">
        <option value="lost" {{ $item->status == 'lost' ? 'selected' : '' }}>Lost</option>
        <option value="found" {{ $item->status == 'found' ? 'selected' : '' }}>Found</option>
        <option value="returned" {{ $item->status == 'returned' ? 'selected' : '' }}>Returned</option>
    </select><br><br>

    <input type="file" name="image"><br><br>

    <button type="submit">Update</button>
</form>

@endsection