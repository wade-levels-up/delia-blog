<x-layout>
    <x-slot:title>
        Update Post
    </x-slot:title>
    <form action="/posts/{{ $post->id }}" method="POST" class="flex flex-col gap-2">
        @csrf
        @method('PUT')

        {{-- Title --}}
        <label for="title">Title</label>
        <input type="text" name="title" value="{{ old('title', $post->title) }}"
            class="input @error('title') input-error @enderror">

        @error('title')
            <div class="label">
                {{-- $message here represents the error message NOT a message variable I defined --}}
                <span class="label-text-alt text-error">{{ $message }}</span>
            </div>
        @enderror

        {{-- Content --}}
        <label for="content">Content</label>
        <x-rich-text::trix id="content" name="content" :value="old('content', $post->content)" />

        @error('content')
            <div class="label">
                {{-- $message here represents the error message NOT a message variable I defined --}}
                <span class="label-text-alt text-error">{{ $message }}</span>
            </div>
        @enderror

        {{-- Submit --}}
        <div class="flex justify-end w-full">
            <button type="submit" class="btn btn-sm">Save Changes</button>
        </div>
    </form>
</x-layout>
