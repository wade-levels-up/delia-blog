<!DOCTYPE html>
<html data-theme="luxury" lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ isset($title) ? $title . " - Delia's Blog" : "Delia's Blog" }}</title>
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5/themes.css" rel="stylesheet" type="text/css" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-black text-white">

    {{-- Navigation Topbar --}}
    <nav class="navbar glass">
        <div class="navbar-start">
            <a href="/login" class="text-xl text-white">Delia's Blog</a>
        </div>
        <div class="navbar-end gap-2">
            @auth
                <a href="/posts/create" class="btn btn-outline-primary  btn-sm">Create New Post</a>
            @endauth
            <a href="/" class="btn btn-primary  btn-sm">Home</a>
            <a href="/about" class="btn btn-secondary btn-sm">About Me</a>
            @auth
                <form action="/logout" method="POST">
                    <button type="submit" class="btn btn-sm">Logout</button>
                </form>
            @endauth
        </div>
    </nav>

    {{-- Success Toast --}}
    @if (session('success'))
        <div class="toast toast-top toast-center hover:cursor-pointer" onclick="this.remove()">
            <div class="alert alert-success">
                <svg xmlns="<http://www.w3.org/2000/svg>" class="h-6 w-6 shrink-0 stroke-current" fill="none"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        </div>
    @endif

    {{-- Latest Posts --}}
    <main class="flex flex-col items-center gap-6 p-6">
        {{ $slot }}
    </main>
</body>

</html>
