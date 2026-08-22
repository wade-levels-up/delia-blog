<x-layout>
    <x-slot:title>
        New Post
    </x-slot:title>
    <form action="/posts" method="POST" class="flex flex-col gap-2">
        @csrf
        <label for="title">Title</label>
        <input type="text" name="title" class="input @error('content') input-error @enderror">

        @error('title')
            <div class="label">
                {{-- $message here represents the error message NOT a message variable I defined --}}
                <span class="label-text-alt text-error">{{ $message }}</span>
            </div>
        @enderror

        <label for="content">Content</label>
        <textarea name="content" id="content" cols="50" rows="10"
            class="textarea @error('content') textarea-error @enderror" placeholder="Write your post here">
            {{ old('content') }}
        </textarea>

        @error('content')
            <div class="label">
                {{-- $message here represents the error message NOT a message variable I defined --}}
                <span class="label-text-alt text-error">{{ $message }}</span>
            </div>
        @enderror

        <button type="submit" class="btn">Submit</button>
    </form>
</x-layout>
