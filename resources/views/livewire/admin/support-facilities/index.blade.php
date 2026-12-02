
<div>
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">
                Support Facilities
            </h1>
            <p class="mt-1 text-sm text-gray-500">
                Manage your support facilities.
            </p>
        </div>

        <a
            href="{{ route('admin.support-facilities.create') }}"
            class="rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white hover:bg-green-700">
            + Add Support Facility
        </a>
    </div>

    @if (session('success'))
        <div class="mb-4 rounded-lg bg-green-100 p-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    <div class="mb-4">
        <input
            type="text"
            wire:model.live.debounce.300ms="search"
            placeholder="Search support facilities..."
            class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-green-500 focus:ring-green-500"
        >
    </div>

    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white">
        <table class="w-full text-left text-sm">
            <thead class="bg-gray-50 text-gray-600">
                <tr>
                    <th class="px-4 py-3">Thumbnail</th>
                    <th class="px-4 py-3">Title</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-100">
                @forelse ($facilities as $facility)
                    <tr>
                        <td class="px-4 py-3">
                            <img
                                src="{{ Storage::url($facility->thumbnail) }}"
                                alt="{{ $facility->title }}"
                                class="h-14 w-20 rounded-lg object-cover"
                            >
                        </td>

                        <td class="px-4 py-3 font-medium text-gray-800">
                            {{ $facility->title }}
                        </td>

                        <td class="px-4 py-3 text-right">
                            <a
                                href="{{ route('admin.support-facilities.edit', $facility->id) }}"
                                class="mr-3 font-medium text-blue-600 hover:text-blue-800">
                                Edit
                            </a>

                            <button
                                type="button"
                                wire:click="delete({{ $facility->id }})"
                                wire:confirm="Are you sure you want to delete this support facility?"
                                class="font-medium text-red-600 hover:text-red-800">
                                Delete
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-4 py-8 text-center text-gray-500">
                            No support facilities found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $facilities->links() }}
    </div>
</div>
