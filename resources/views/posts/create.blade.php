<x-layout>
    <x-slot:title>
        New Post
    </x-slot:title>
    <form action="/posts" method="POST" class="flex flex-col gap-2">
        @csrf

        {{-- Title --}}
        <label for="title">Title</label>
        <input type="text" name="title" class="input @error('title') input-error @enderror">

        @error('title')
            <div class="label">
                {{-- $message here represents the error message NOT a message variable I defined --}}
                <span class="label-text-alt text-error">{{ $message }}</span>
            </div>
        @enderror

        {{-- Content --}}
        <label for="content">Content</label>
        {{-- <textarea name="content" id="content" cols="50" rows="10"
            class="textarea @error('content') textarea-error @enderror" placeholder="Write your post here">{{ old('content') }}</textarea> --}}
        <x-rich-text::trix id="content" name="content" :value="old('content')" />

        @error('content')
            <div class="label">
                {{-- $message here represents the error message NOT a message variable I defined --}}
                <span class="label-text-alt text-error">{{ $message }}</span>
            </div>
        @enderror

        {{-- Submit --}}
        <button type="submit" class="btn">Submit</button>
    </form>
</x-layout>
