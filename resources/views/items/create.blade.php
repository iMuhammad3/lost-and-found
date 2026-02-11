@extends('layouts.app')

@section('content')
    
<div style="margin:40px 0 0 60px">
    <h2>Report Lost / Found Item</h2>

    <form method="POST" action="/items" enctype="multipart/form-data">
        @csrf

        <input type="text" name="title" placeholder="Item title"><br><br>

        <textarea rows="4" cols="30" name="description" placeholder="Description"></textarea><br><br>

        <input type="text" name="category" placeholder="Category (Phone, ID, Bag)"><br><br>

        <input type="text" name="location" placeholder="Location"><br><br>

        <select name="status">
            <option value="lost">Lost</option>
            <option value="found">Found</option>
        </select><br><br>

        <input type="file" name="image"><br><br>

        <button type="submit">Submit</button>
    </form>
</div>
@endsection