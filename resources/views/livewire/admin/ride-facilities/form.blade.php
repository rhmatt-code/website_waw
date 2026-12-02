
<div>
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">
            {{ $rideFacility ? 'Edit Ride Facility' : 'Add Ride Facility' }}
        </h1>

        <p class="mt-1 text-sm text-gray-500">
            Manage ride facility information.
        </p>
    </div>

    @if ($errors->any())
        <div class="mb-5 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <p class="mb-2 font-semibold">Please check the following errors:</p>
            <ul class="list-inside list-disc">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form wire:submit="save" class="space-y-6">

        <div class="rounded-xl border border-gray-200 bg-white p-6">
            <h2 class="mb-5 text-lg font-semibold text-gray-800">
                Basic Information
            </h2>

            <div class="space-y-5">
                <div>
                    <label for="title" class="mb-2 block text-sm font-medium text-gray-700">
                        Ride Facility Name *
                    </label>

                    <input
                        id="title"
                        type="text"
                        wire:model="title"
                        placeholder="Enter ride facility name"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:border-green-500 focus:ring-green-500"
                    >
                </div>

                <div>
                    <label for="ride_type_id" class="mb-2 block text-sm font-medium text-gray-700">
                        Ride Type *
                    </label>

                    <select
                        id="ride_type_id"
                        wire:model="ride_type_id"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:border-green-500 focus:ring-green-500"
                    >
                        <option value="">Select ride type</option>

                        @foreach ($rideTypes as $type)
                            <option value="{{ $type->id }}">
                                {{ $type->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="description" class="mb-2 block text-sm font-medium text-gray-700">
                        Description
                    </label>

                    <textarea
                        id="description"
                        wire:model="description"
                        rows="5"
                        placeholder="Describe this ride facility..."
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 focus:border-green-500 focus:ring-green-500"
                    ></textarea>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700">
                        Regulations
                    </label>

                    <div wire:ignore>
                        <input
                            id="regulations"
                            type="hidden"
                            value="{{ $regulations }}"
                        >

                        <trix-editor
                            input="regulations"
                            class="min-h-48 rounded-lg border border-gray-300 bg-white"
                        ></trix-editor>
                    </div>

                    <div class="mt-2 text-sm text-red-600">
                        @error('regulations')
                            {{ $message }}
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-6">
            <h2 class="mb-2 text-lg font-semibold text-gray-800">
                Gallery
            </h2>

            <p class="mb-5 text-sm text-gray-500">
                Upload up to 10 images at a time. Maximum 5 MB per image.
            </p>

            @if ($existingGalleries->isNotEmpty())
                <div class="mb-6">
                    <h3 class="mb-3 text-sm font-medium text-gray-700">
                        Existing Images
                    </h3>

                    <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 md:grid-cols-4">
                        @foreach ($existingGalleries as $image)
                            <div class="relative">
                                <img
                                    src="{{ \Illuminate\Support\Facades\Storage::url($image->image) }}"
                                    alt="Ride facility gallery"
                                    class="h-32 w-full rounded-lg object-cover"
                                >

                                <button
                                    type="button"
                                    wire:click="removeGallery({{ $image->id }})"
                                    wire:confirm="Delete this image?"
                                    class="absolute right-2 top-2 rounded-md bg-red-600 px-2 py-1 text-xs text-white hover:bg-red-700"
                                >
                                    Remove
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <div>
                <label for="gallery" class="mb-2 block text-sm font-medium text-gray-700">
                    Upload Gallery Images
                </label>

                <input
                    id="gallery"
                    type="file"
                    wire:model="gallery"
                    multiple
                    accept="image/*"
                    class="block w-full rounded-lg border border-gray-300 p-2 text-sm"
                >

                <div wire:loading wire:target="gallery" class="mt-2 text-sm text-blue-600">
                    Uploading images...
                </div>

                @if (count($gallery))
                    <div class="mt-4">
                        <p class="mb-3 text-sm font-medium text-gray-700">
                            Image Preview
                        </p>

                        <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 md:grid-cols-4">
                            @foreach ($gallery as $image)
                                <img
                                    src="{{ $image->temporaryUrl() }}"
                                    alt="Image preview"
                                    class="h-32 w-full rounded-lg object-cover"
                                >
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <div class="flex items-center justify-end gap-3">
            <a
                href="{{ route('admin.ride-facilities.index') }}"
                class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50"
            >
                Cancel
            </a>

            <button
                type="submit"
                wire:loading.attr="disabled"
                class="rounded-lg bg-green-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-green-700 disabled:opacity-50"
            >
                <span wire:loading.remove wire:target="save">
                    {{ $rideFacility ? 'Update Facility' : 'Save Facility' }}
                </span>

                <span wire:loading wire:target="save">
                    Saving...
                </span>
            </button>
        </div>

    </form>
</div>

@script
<script>
    const input = document.getElementById('regulations');
    const editor = input?.parentElement.querySelector('trix-editor');

    if (input && editor) {
        const initializeEditor = () => {
            if (!editor.editor) return;

            editor.editor.loadHTML(input.value || '');
        };

        // Tunggu sampai Trix selesai diinisialisasi.
        editor.addEventListener(
            'trix-initialize',
            initializeEditor,
            { once: true }
        );

        // Jika Trix sudah terinisialisasi lebih dahulu.
        if (editor.editor) {
            initializeEditor();
        }

        // Sinkronkan perubahan ke Livewire.
        editor.addEventListener('trix-change', () => {
            $wire.set('regulations', input.value);
        });
    }
</script>
@endscript