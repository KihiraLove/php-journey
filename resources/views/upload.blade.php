<x-layout>
    <h1 class="mb-6 text-3xl font-bold">Upload an image</h1>

    @if (session('status'))
        <div role="status" class="alert alert-success mb-6">
            {{ session('status') }}
        </div>
    @endif

    <form
        method="POST"
        action="/upload"
        enctype="multipart/form-data"
        class="card max-w-lg bg-base-100 shadow-sm"
    >
        @csrf

        <div class="card-body">
            <label for="image" class="font-semibold">Choose an image</label>

            <input
                id="image"
                name="images[]"
                type="file"
                multiple
                accept="image/jpeg,image/png,image/webp,image/gif,image/avif"
                aria-describedby="image-help"
                class="file-input w-full"
                required
            >

            <p id="image-help" class="text-sm">
                JPG, JPEG, PNG, WebP, AVIF, or GIF. Maximum size: 2 MB.
            </p>

            @if ($errors->any())
                <div role="alert" class="alert alert-error">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $message)
                            <li>{{ $message }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <button type="submit" class="btn btn-primary mt-4">
                Upload
            </button>
        </div>
    </form>
</x-layout>
