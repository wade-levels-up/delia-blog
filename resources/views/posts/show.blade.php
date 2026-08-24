<x-layout>
    <x-slot:title>
        {{ $post->title }}
    </x-slot:title>
    <h1>{{ $post->title }}</h1>
    <p>{{ $post->content }}</p>
</x-layout>
