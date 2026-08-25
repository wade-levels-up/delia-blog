<x-layout>
    <x-slot:title>
        Login
    </x-slot:title>

    <form action="/login" method="POST" class="flex flex-col gap-4 p-4 glass rounded-box min-w-[300px]">
        @csrf
        <h2 class="text-xl">Login</h2>
        <label class="floating-label">
            <span>Email Address</span>
            <input type="text" name="email" placeholder="Email Address" class="input input-md" />
        </label>
        <label class="floating-label">
            <span>Password</span>
            <input class="input" name="password" placeholder="Password" type="password" min="1" max="999"
                required>
        </label>
        @error('email')
            <div class="label">
                <span class="label-text-alt text-error">{{ $message }}</span>
            </div>
        @enderror

        <div class="flex w-full justify-end mt-1">
            <button type="submit" class="btn btn-sm w-fit">Submit</button>
        </div>
    </form>
</x-layout>
