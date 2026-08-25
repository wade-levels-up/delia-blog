@use('Illuminate\Support\Str')

<x-layout>
    <x-slot:title>
        Home
    </x-slot:title>

    <h1>Latest Posts</h1>
    <section class="flex gap-2 w-[500px] flex-wrap justify-center">

        {{-- Blog Post Cards --}}
        {{-- @forelse ($posts as $post)
            <div class="card bg-primary shadow-sm w-[45%]">
                <div class="card-body text-secondary">
                    <span>{{ $post->created_at->diffForHumans() }}</span>
                    <h2 class="card-title">{{ $post->title }}</h2>
                    <p>{{ Str::limit($post->content, 80) }}</p>
                    <div class="card-actions justify-end">
                        @auth
                            <a class="btn btn-secondary btn-sm" href="{{ route('posts.edit', $post->id) }}">Edit Post</a>
                        @endauth
                        <a class="btn btn-secondary btn-sm" href="{{ route('posts.show', $post->id) }}">Read More</a>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-gray-500">No posts yet...</p>
        @endforelse --}}

        <div class="carousel rounded-box h-128">
            @forelse ($posts as $post)
                <div id="{{ $loop->iteration }}"
                    class="carousel-item rounded-box flex flex-col w-[500px] h-full glass p-2 text-white mx-4">
                    <span class="w-full text-right text-xs">{{ $post->created_at->diffForHumans() }}</span>
                    <h2 class="card-title">{{ $post->title }}</h2>
                    <p class="flex-1 mt-2">{{ Str::limit($post->content, 2000) }}</p>
                    <div class="card-actions justify-end">
                        @auth
                            <a class="btn btn-secondary btn-sm" href="{{ route('posts.edit', $post->id) }}">Edit</a>
                        @endauth
                        <a class="btn btn-secondary btn-sm" href="{{ route('posts.show', $post->id) }}">View</a>
                    </div>
                </div>
            @empty
                No Posts
            @endforelse
        </div>

        @forelse ($posts as $post)
            <a href="#{{ $loop->iteration }}" class="btn btn-xs">{{ $loop->iteration }}</a>
        @empty
            No Posts
        @endforelse
    </section>
</x-layout>
