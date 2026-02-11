@extends('layouts.app')

@section('content')
<div style="max-width:800px;margin:40px auto;line-height:1.7;">

    <h1>About This Project</h1>

    <p>
        This Lost and Found Reporting System is a web application designed to help users
        report, search for, and recover lost items within a community or institution.
    </p>

    <p>
        The system provides a centralized platform where users can report items they have
        lost or found, making it easier to reconnect items with their rightful owners.
    </p>

    <h3>Purpose</h3>
    <p>
        This project was developed as part of an academic requirement to demonstrate
        practical knowledge of full-stack web development using Laravel.
    </p>

    <h3>Key Features</h3>
    <ul>
        <li>User authentication (login and registration)</li>
        <li>Report lost and found items</li>
        <li>Upload images for item identification</li>
        <li>View, search, and filter reported items</li>
        <li>Update item status (lost, found, returned)</li>
    </ul>

    <h3>Future Improvements</h3>
    <ul>
        <li>Email notifications</li>
        <li>Admin dashboard</li>
        <li>Improved mobile responsiveness</li>
    </ul>

</div>
@endsection
