<?php

namespace App\Livewire\Admin\Services;

use App\Models\Service;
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
        $service = Service::with('galleries')->findOrFail($id);

        $imagePaths = $service->galleries
            ->pluck('image')
            ->push($service->thumbnail)
            ->filter()
            ->all();

        $service->delete();

        Storage::disk('public')->delete($imagePaths);

        session()->flash('success', 'Service berhasil dihapus.');
    }

    public function render()
    {
        return view('livewire.admin.services.index', [
            'services' => Service::with('galleries')
                ->when($this->search, function ($query) {
                    $query->where('title', 'like', '%' . $this->search . '%');
                })
                ->latest()
                ->paginate(10),
        ])->layout('components.layouts.admin', [
            'header' => 'Services',
            'title' => 'Services | WAW CMS',
        ]);
    }
}
