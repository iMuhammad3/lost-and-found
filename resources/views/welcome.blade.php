@extends('layouts.app')

@section('content')
<style>
    h1 {
        margin: 0;
    }
    .info {
        text-align: center;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        align-items:center; 
        gap: 20px;
        padding: 60px 0;
    }
    .info a{
        padding: 10px 15px;
        border: 1px solid #4FA3FF;
        border-radius: 7px;
    }
    .info a:hover{
        text-decoration: none;
        background-color: #4FA3FF;
    }
    .card-container{
        margin: 0 50px;
        display: flex;
        gap: 40px
    }
    .card {
        padding: 40px 20px;
        border-radius: 8px;
        background-color: #151515;
        box-shadow: 0 2px 4px rgba(0,0,0,0.5);
    }
    .card h3{
        font-size: 25px;
    }
    .card p {
        color: #dadada;
        font-size: 15px
    }
</style>
    <div style="background-color: #19191b;" class="info">
        <h1>Welcome to the Lost and Found <br>System</h1>
        <p>The easiest way to report lost items and find what you're looking for</p>
        <div style="display: flex; gap:20px;">
            <a href="/items/create">Report an item</a>
            <a href="/items">Find lost items</a>
        </div>
    </div>
    <div class="info">
        <h1>How it works</h1>
        <p>Our system makes it easy to report and find lost items</p>
        <div class="card-container">
            <div class="card">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-alert-circle">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="8" x2="12" y2="12"></line>
                    <line x1="12" y1="16" x2="12" y2="16"></line>
                    </svg>
                <h3>Report Lost Items</h3>
                <p>Quickly report any items you've lost with detailed descriptions and images</p>
            </div>
            <div class="card">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                <h3>Find Items</h3>
                <p>Browse through reported items to see if someone has found what you're looking for</p>
            </div>
            <div class="card">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-bell">
                    <path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"></path>
                    <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                    </svg>
                <h3>Get Notified</h3>
                <p>Recieve notifications when items matching your description are found</p>
            </div>
        </div>
    </div>

@endsection