<!DOCTYPE html>
<html data-theme="luxury" lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ isset($title) ? $title . " - Delia's Blog" : "Delia's Blog" }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Playwrite+DE+SAS+Guides&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5/themes.css" rel="stylesheet" type="text/css" />
    <x-rich-text::styles />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body
    class="min-h-screen bg-[url(https://images.unsplash.com/photo-1526996233918-d7059afc59bf?q=80&w=1740&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D)] bg-cover bg-center text-white">

    {{-- Navigation Topbar --}}
    <nav class="navbar glass flex flex-col gap-3 align-middle w-full md:flex-row">
        <div class="flex">
            <a href="/login" class="text-2xl text-white font-brand">Delia's Blog</a>
        </div>
        <div class="flex gap-2 w-full justify-around md:justify-end">
            @auth
                <a href="/posts/create" class="btn btn-outline-primary btn-xs md:btn-sm">+ New Post</a>
            @endauth
            <a href="/" class="btn btn-outline-primary btn-xs md:btn-sm">Home</a>
            <a href="/about" class="btn btn-outline-primary btn-xs md:btn-sm">About Me</a>
            @auth
                <form action="/logout" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-primary btn-xs md:btn-sm">Logout</button>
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
