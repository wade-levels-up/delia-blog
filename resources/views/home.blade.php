<x-layout>
    <x-slot:title>
        Home
    </x-slot:title>

    <h1>Latest Posts</h1>
    <section class="flex flex-col">

        {{-- Blog Post --}}
        <div class="card card-side bg-primary shadow-sm">
            <figure>
                <img src="https://img.daisyui.com/images/stock/photo-1635805737707-575885ab0820.webp" alt="Movie" />
            </figure>
            <div class="card-body text-secondary">
                <h2 class="card-title">How To Read Sea Shells</h2>
                <p>Click the button to watch on Jetflix app.</p>
                <div class="card-actions justify-end">
                    <button class="btn btn-primary">Watch</button>
                </div>
            </div>
        </div>

    </section>
</x-layout>
