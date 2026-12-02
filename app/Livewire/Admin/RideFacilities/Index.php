<?php

namespace App\Livewire\Admin\RideFacilities;

use App\Models\RideFacility;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Storage;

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
        $rideFacility = RideFacility::with('galleries')->findOrFail($id);

        foreach ($rideFacility->galleries as $gallery) {
            Storage::disk('public')->delete($gallery->image);
        }

        $rideFacility->delete();

        session()->flash('success', 'Ride facility berhasil dihapus.');
    }

    public function render()
    {
        return view('livewire.admin.ride-facilities.index', [
            'rideFacilities' => RideFacility::with(['rideType', 'galleries'])
                ->when($this->search, function ($query) {
                    $query->where('title', 'like', '%' . $this->search . '%');
                })
                ->latest()
                ->paginate(10),
        ])->layout('components.layouts.admin', [
            'header' => 'Ride Facilities',
            'title' => 'Ride Facilities | WAW CMS',
        ]);
    }
}
