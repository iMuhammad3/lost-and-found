<header class="app-header">
        <a href="/items" style="display: flex; align-items:center;justify-content:center;">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search">
            <circle cx="11" cy="11" r="8"></circle>
            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
            </svg>

            <p style="margin-left: 5px;font-size:20px" >Lost & Found</p>
        </a>

        <div style="">
            @auth
                <a href="/">Home</a>
                <a href="/items/create">Report Item</a>
                <a href="/about">About</a>
                <a href="/contact">Contact</a>

                <form method="POST" action="/logout" style="display:inline;">
                    @csrf
                    <button type="submit">Logout</button>
                </form>
            @else
                <a href="/login">Login</a>
                <a href="/register">Register</a>
            @endauth
        </div>
    </header>