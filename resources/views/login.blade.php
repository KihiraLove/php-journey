<x-layout>
    <h1 class="mb-6 text-3xl font-bold">Upload login</h1>

    <form
        method="POST"
        action="/login"
        class="card max-w-lg bg-base-100 shadow-sm"
    >
        @csrf

        <div class="card-body">
            <label for="password" class="font-semibold">Login key</label>

            <input
                id="password"
                name="password"
                type="password"
                autocomplete="current-password"
                class="input w-full"
                required
            >

            @error('password')
            <p role="alert" class="text-sm text-error">
                {{ $message }}
            </p>
            @enderror

            <button type="submit" class="btn btn-primary mt-4">
                Log in
            </button>
        </div>
    </form>
</x-layout>
