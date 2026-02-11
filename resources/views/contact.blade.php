@extends('layouts.app')

@section('content')
<div style="max-width:700px;margin:40px auto;line-height:1.7;">

    <h1>Contact Us</h1>

    <p>
        If you have any questions, suggestions, or issues regarding the Lost and Found
        Reporting System, feel free to reach out using the information below.
    </p>

    <h3>Contact Information</h3>
    <ul>
        <li><strong>Email:</strong> support@lostandfound.com</li>
        <li><strong>Phone:</strong> +234 816 809 0687</li>
        <li><strong>Location:</strong> Campus Administration Office</li>
    </ul>

    <h3>Send a Message</h3>

    <form method="POST" action="#">
        @csrf

        <div style="margin-bottom:15px;">
            <label>Name</label><br>
            <input type="text" name="name" required style="width:100%;padding:8px;">
        </div>

        <div style="margin-bottom:15px;">
            <label>Email</label><br>
            <input type="email" name="email" required style="width:100%;padding:8px;">
        </div>

        <div style="margin-bottom:15px;">
            <label>Message</label><br>
            <textarea name="message" rows="5" required style="width:100%;padding:8px;"></textarea>
        </div>

        <button type="submit" style="padding:10px 20px;">
            Send Message
        </button>
    </form>

</div>
@endsection
