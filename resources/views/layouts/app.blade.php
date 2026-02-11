<!DOCTYPE html>
<html>
<head>
    <title>Lost & Found System</title>
    <link rel="stylesheet" href="/css/app.css">
</head>

<body>

    <div id="toast-container">
    </div>


    <div class="app-wrapper">
        <!-- HEADER -->
        <x-header />

        <!-- PAGE CONTENT -->
        <main class="app-content">
            @yield('content')
        </main>
        <!-- FOOTER -->
        <x-footer/>
    </div>


    <script>
    window.toastMessages = [];

    @if (session('success'))
        window.toastMessages.push({ message: "{{ session('success') }}", type: "success" });
    @endif

    @if (session('error'))
        window.toastMessages.push({
            message: @json(session('error')),
            type: "error"
        });
    @endif

    @if ($errors->any())
        @foreach ($errors->all() as $error)
            window.toastMessages.push({ message: "{{ $error }}", type: "error" });
        @endforeach
    @endif
</script>
<script src="/js/toast.js"></script>
</body>
</html>
