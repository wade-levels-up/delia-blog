@use('Illuminate\Support\Str')

<x-layout>
    <x-slot:title>
        Home
    </x-slot:title>

    <h1>Latest Posts</h1>
    <section class="flex gap-2 w-screen max-w-[600px] flex-wrap justify-center px-2">

        {{-- Blog Post Carousel --}}
        <div class="carousel rounded-box h-128">
            @forelse ($posts as $post)
                <div id="{{ $loop->iteration }}"
                    class="carousel-item rounded-box flex flex-col w-full h-full glass p-4 text-white mx-4">
                    <span class="w-full text-right text-xs">{{ $post->created_at->diffForHumans() }}</span>
                    <h2 class="card-title">{{ $post->title }}</h2>
                    <article class="flex-1">
                        {{ Str::limit($post->content->toPlainText(), 1000) }}
                    </article>
                    <form action="/posts/{{ $post->id }}/delete" method="POST"
                        onsubmit="return confirm('Are you sure you want to delete this post?');"
                        class="card-actions justify-end align-middle">
                        @csrf
                        @method('DELETE')
                        @auth
                            <a class="btn btn-secondary btn-xs" href="{{ route('posts.edit', $post->id) }}">Edit</a>
                            <button class="btn btn-secondary btn-xs" type="submit">Delete</button>

                        @endauth
                        <a class="btn btn-secondary btn-xs" href="{{ route('posts.show', $post->id) }}">View</a>
                    </form>
                </div>
            @empty
                <div class="carousel-item rounded-box w-fit p-2 text-white">
                    No Posts Here...
                </div>
            @endforelse
        </div>

        @foreach ($posts as $post)
            <a href="#{{ $loop->iteration }}" class="btn btn-xs">{{ $loop->iteration }}</a>
        @endforeach
    </section>
</x-layout>
