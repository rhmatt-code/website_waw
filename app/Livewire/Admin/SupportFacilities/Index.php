<?php

namespace App\Livewire\Admin\SupportFacilities;

use App\Models\SupportFacility;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public string $search = '';

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function delete(int $id): void
    {
        $facility = SupportFacility::findOrFail($id);

        $thumbnail = $facility->thumbnail;

        $facility->delete();

        if ($thumbnail) {
            Storage::disk('public')->delete($thumbnail);
        }

        session()->flash(
            'success',
            'Support Facility berhasil dihapus.'
        );
    }

    public function render()
    {
        return view('livewire.admin.support-facilities.index', [
            'facilities' => SupportFacility::query()
                ->when($this->search, function ($query) {
                    $query->where(
                        'title',
                        'like',
                        '%' . $this->search . '%'
                    );
                })
                ->latest()
                ->paginate(10),
        ])->layout('components.layouts.admin', [
            'header' => 'Support Facilities',
            'title' => 'Support Facilities | WAW CMS',
        ]);
    }
}
