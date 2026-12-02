
<div>
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">
            {{ $facility ? 'Edit Support Facility' : 'Add Support Facility' }}
        </h1>
        <p class="mt-1 text-sm text-gray-500">
            Manage support facility information and thumbnail.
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
                    Facility Title <span class="text-red-500">*</span>
                </label>

                <input
                    type="text"
                    wire:model="title"
                    placeholder="Enter facility title"
                    class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-green-500 focus:ring-green-500"
                >

                @error('title')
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
                    <p class="mb-2 text-sm text-gray-500">
                        New thumbnail preview
                    </p>

                    <img
                        src="{{ $thumbnail->temporaryUrl() }}"
                        class="h-48 w-72 rounded-lg object-cover"
                    >
                </div>
            @elseif ($facility)
                <div class="mb-4">
                    <p class="mb-2 text-sm text-gray-500">
                        Current thumbnail
                    </p>

                    <img
                        src="{{ Storage::url($facility->thumbnail) }}"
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
                @if ($facility)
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

        <div class="flex items-center justify-end gap-3">
            <a
                href="{{ route('admin.support-facilities.index') }}"
                class="rounded-lg border border-gray-300 px-5 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                Cancel
            </a>

            <button
                type="submit"
                wire:loading.attr="disabled"
                class="rounded-lg bg-green-600 px-5 py-2 text-sm font-semibold text-white hover:bg-green-700 disabled:opacity-50">

                <span wire:loading.remove wire:target="save">
                    {{ $facility ? 'Update Facility' : 'Save Facility' }}
                </span>

                <span wire:loading wire:target="save">
                    Saving...
                </span>
            </button>
        </div>

    </form>
</div>
