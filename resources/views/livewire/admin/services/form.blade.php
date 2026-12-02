
<div>
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">
            {{ $service ? 'Edit Service' : 'Add Service' }}
        </h1>
        <p class="mt-1 text-sm text-gray-500">
            Manage service information, thumbnail, and gallery.
        </p>
    </div>

    @if ($errors->any())
        <div class="mb-5 rounded-lg bg-red-100 p-4 text-sm text-red-700">
            <p class="mb-2 font-semibold">Please check the following errors:</p>
            <ul class="list-inside list-disc">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form wire:submit="save" class="space-y-6">

        <div class="rounded-xl border border-gray-200 bg-white p-6 space-y-5">

            <div>
                <label class="mb-2 block text-sm font-medium text-gray-700">
                    Service Title <span class="text-red-500">*</span>
                </label>

                <input
                    type="text"
                    wire:model="title"
                    placeholder="Enter service title"
                    class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-green-500 focus:ring-green-500"
                >

                @error('title')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-gray-700">
                    Description
                </label>

                <textarea
                    wire:model="description"
                    rows="5"
                    placeholder="Enter service description"
                    class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-green-500 focus:ring-green-500"
                ></textarea>

                @error('description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-6">
            <h2 class="mb-4 text-lg font-semibold text-gray-800">
                Thumbnail
            </h2>

            @if ($thumbnail)
                <div class="mb-4">
                    <p class="mb-2 text-sm text-gray-500">New thumbnail preview</p>

                    <img
                        src="{{ $thumbnail->temporaryUrl() }}"
                        class="h-48 w-72 rounded-lg object-cover"
                    >
                </div>
            @elseif ($service)
                <div class="mb-4">
                    <p class="mb-2 text-sm text-gray-500">Current thumbnail</p>

                    <img
                        src="{{ Storage::url($service->thumbnail) }}"
                        class="h-48 w-72 rounded-lg object-cover"
                    >
                </div>
            @endif

            <input
                type="file"
                wire:model="thumbnail"
                accept="image/*"
                class="block w-full text-sm text-gray-600"
            >

            <p class="mt-2 text-xs text-gray-500">
                JPG, PNG, WEBP. Maximum 5 MB.
                @if ($service)
                    Leave empty to keep the current thumbnail.
                @endif
            </p>

            <div wire:loading wire:target="thumbnail" class="mt-2 text-sm text-blue-600">
                Uploading thumbnail...
            </div>

            @error('thumbnail')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-6">
            <h2 class="mb-4 text-lg font-semibold text-gray-800">
                Gallery
            </h2>

            @if ($existingGalleries->isNotEmpty())
                <div class="mb-5">
                    <p class="mb-3 text-sm font-medium text-gray-600">
                        Existing images
                    </p>

                    <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
                        @foreach ($existingGalleries as $image)
                            <div wire:key="service-gallery-{{ $image->id }}" class="relative">
                                <img
                                    src="{{ Storage::url($image->image) }}"
                                    class="h-32 w-full rounded-lg object-cover"
                                >

                                <button
                                    type="button"
                                    wire:click="removeGallery({{ $image->id }})"
                                    wire:confirm="Delete this gallery image?"
                                    class="absolute right-2 top-2 rounded-full bg-red-600 px-2 py-1 text-xs font-semibold text-white hover:bg-red-700">
                                    Remove
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <label class="mb-2 block text-sm font-medium text-gray-700">
                Upload Gallery Images
            </label>

            <input
                type="file"
                wire:model="gallery"
                multiple
                accept="image/*"
                class="block w-full text-sm text-gray-600"
            >

            <p class="mt-2 text-xs text-gray-500">
                You can upload up to 10 images at once. Maximum 5 MB per image.
            </p>

            <div wire:loading wire:target="gallery" class="mt-2 text-sm text-blue-600">
                Uploading gallery images...
            </div>

            @if (count($gallery))
                <div class="mt-5">
                    <p class="mb-3 text-sm font-medium text-gray-600">
                        New image previews
                    </p>

                    <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
                        @foreach ($gallery as $index => $image)
                            <div wire:key="new-service-gallery-{{ $index }}">
                                <img
                                    src="{{ $image->temporaryUrl() }}"
                                    class="h-32 w-full rounded-lg object-cover"
                                >
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            @error('gallery')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror

            @error('gallery.*')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex items-center justify-end gap-3">
            <a
                href="{{ route('admin.services.index') }}"
                class="rounded-lg border border-gray-300 px-5 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                Cancel
            </a>

            <button
                type="submit"
                wire:loading.attr="disabled"
                class="rounded-lg bg-green-600 px-5 py-2 text-sm font-semibold text-white hover:bg-green-700 disabled:opacity-50">
                <span wire:loading.remove wire:target="save">
                    {{ $service ? 'Update Service' : 'Save Service' }}
                </span>

                <span wire:loading wire:target="save">
                    Saving...
                </span>
            </button>
        </div>

    </form>
</div>
