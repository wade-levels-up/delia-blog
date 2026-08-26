<x-layout>
    <x-slot:title>
        {{ $post->title }}
    </x-slot:title>
    <article class="prose-primrose max-w-[55ch] mx-auto">
        <h1>{{ $post->title }}</h1>

        {!! app(\Symfony\Component\HtmlSanitizer\HtmlSanitizerInterface::class)->sanitize((string) $post->content) !!}
    </article>
</x-layout>
