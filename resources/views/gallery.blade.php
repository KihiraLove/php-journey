<x-layout>
    <h1 class="mb-6 text-3xl font-bold">Gallery</h1>

    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($images as $image)
            <article class="card bg-base-100 shadow-sm">
                <figure>
                    <img
                        src="{{ route('images.show', ['image' => $image->id]) }}"
                        alt="{{ $image->original_name }}"
                        class="aspect-[4/3] w-full object-cover"
                        loading="lazy"
                    >
                </figure>

                <div class="card-body p-4">
                    <h2 class="break-all text-sm font-semibold">
                        {{ $image->original_name }}
                    </h2>
                </div>
            </article>
        @empty
            <p class="col-span-full">
                No images yet.
                <a href="/upload" class="link">Upload your first image.</a>
            </p>
        @endforelse
    </div>
</x-layout>
