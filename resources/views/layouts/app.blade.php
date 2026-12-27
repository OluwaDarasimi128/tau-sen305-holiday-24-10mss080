<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'The Campus Journal')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="{{ asset('css/blog.css') }}" rel="stylesheet">
</head>
<body>
    <header class="site-header">
        <nav class="site-wrap topbar" aria-label="Main navigation">
            <a class="brand" href="{{ route('home') }}"><span class="brand-mark">CJ.</span> Campus Journal</a>
            <div class="nav-links">
                <a href="{{ route('home') }}">Explore</a>
                @auth
                    @if (Route::has('my-posts.index'))
                        <a href="{{ route('my-posts.index') }}">My posts</a>
                    @endif
                    @if (Route::has('logout'))
                        <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-sm btn-outline-secondary">Sign out</button></form>
                    @endif
                @else
                    @if (Route::has('login')) <a href="{{ route('login') }}">Sign in</a> @endif
                    @if (Route::has('register')) <a class="btn btn-dark btn-sm" href="{{ route('register') }}">Join the journal</a> @endif
                @endauth
            </div>
        </nav>
    </header>
    <main class="site-wrap main-area">
        @if (session('success'))
            <div class="alert alert-success" role="status">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
        @endif
        @yield('content')
    </main>
    <footer class="site-footer"><div class="site-wrap footer-inner"><span>Campus Journal.</span><span>A space to learn, share and connect.</span></div></footer>
</body>
</html>
