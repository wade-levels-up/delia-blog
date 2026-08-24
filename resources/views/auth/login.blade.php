<x-layout>
    <x-slot:title>
        Login
    </x-slot:title>

    <form action="/login" method="POST" class="flex flex-col gap-2">
        @csrf
        <label for="email">Email Address</label>
        <input class="input" name="email" autofocus type="email" min="1" max="35" required>
        <label for="password">Password</label>
        <input class="input" name="password" type="password" min="1" max="999" required>

        @error('email')
            <div class="label">
                <span class="label-text-alt text-error">{{ $message }}</span>
            </div>
        @enderror

        <button type="submit" class="btn">Submit</button>
    </form>
</x-layout>
