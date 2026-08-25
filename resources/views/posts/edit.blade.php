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
        <textarea name="content" id="content" cols="50"
            rows="10"class="textarea @error('content') textarea-error @enderror" placeholder="Write your post here">{{ $post->content }}</textarea>

        @error('content')
            <div class="label">
                {{-- $message here represents the error message NOT a message variable I defined --}}
                <span class="label-text-alt text-error">{{ $message }}</span>
            </div>
        @enderror

        {{-- Submit --}}
        <button type="submit" class="btn">Save Changes</button>
    </form>
</x-layout>
