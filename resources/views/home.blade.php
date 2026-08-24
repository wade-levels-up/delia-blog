@use('Illuminate\Support\Str')

<x-layout>
    <x-slot:title>
        Home
    </x-slot:title>

    <h1>Latest Posts</h1>
    <section class="flex gap-2 max-w-full flex-wrap justify-center">

        {{-- Blog Post Cards --}}
        @forelse ($posts as $post)
            <div class="card bg-primary shadow-sm w-[45%]">
                <div class="card-body text-secondary">
                    <span>{{ $post->created_at->diffForHumans() }}</span>
                    <h2 class="card-title">{{ $post->title }}</h2>
                    <p>{{ Str::limit($post->content, 80) }}</p>
                    <div class="card-actions justify-end">
                        <a href="{{ route('posts.show', $post->id) }}">Read More</a>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-gray-500">No posts yet...</p>
        @endforelse
    </section>
</x-layout>
