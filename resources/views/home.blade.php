<x-layout>
    <x-slot:title>
        Home
    </x-slot:title>

    <h1>Latest Posts</h1>
    <section class="flex flex-col gap-2">

        {{-- Blog Post Cards --}}
        @forelse ($posts as $post)
            <div class="card card-side bg-primary shadow-sm">
                <figure>
                    <img src="https://img.daisyui.com/images/stock/photo-1635805737707-575885ab0820.webp"
                        alt="Movie" />
                </figure>
                <div class="card-body text-secondary">
                    <span>{{ $post->created_at->diffForHumans() }}</span>
                    <h2 class="card-title">{{ $post->title }}</h2>
                    <p>{{ $post->content }}</p>
                    <div class="card-actions justify-end">
                        <button class="btn btn-primary">Watch</button>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-gray-500">No posts yet...</p>
        @endforelse

    </section>
</x-layout>
