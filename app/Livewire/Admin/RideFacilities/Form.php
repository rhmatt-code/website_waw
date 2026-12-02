<?php

namespace App\Livewire\Admin\RideFacilities;

use App\Models\RideFacility;
use App\Models\RideType;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithFileUploads;

class Form extends Component
{
    use WithFileUploads;

    public ?RideFacility $rideFacility = null;

    public string $title = '';
    public string $description = '';
    public string $regulations = '';
    public ?int $ride_type_id = null;

    public array $gallery = [];

    public function mount(?RideFacility $rideFacility = null): void
    {
        if ($rideFacility?->exists) {
            $this->rideFacility = $rideFacility;

            $this->title = $rideFacility->title;
            $this->description = $rideFacility->description ?? '';
            $this->regulations = $rideFacility->regulations ?? '';
            $this->ride_type_id = $rideFacility->ride_type_id;
        }
    }

    protected function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'ride_type_id' => ['required', 'integer', 'exists:ride_types,id'],
            'description' => ['nullable', 'string'],
            'regulations' => ['nullable', 'string'],
            'gallery' => ['nullable', 'array', 'max:10'],
            'gallery.*' => ['image', 'max:5120'],
        ];
    }

    protected function messages(): array
    {
        return [
            'title.required' => 'Nama wahana wajib diisi.',
            'ride_type_id.required' => 'Silakan pilih jenis wahana.',
            'ride_type_id.exists' => 'Jenis wahana tidak valid.',
            'gallery.max' => 'Maksimal 10 gambar dalam satu kali upload.',
            'gallery.*.image' => 'File galeri harus berupa gambar.',
            'gallery.*.max' => 'Ukuran setiap gambar maksimal 5 MB.',
        ];
    }

    public function save()
    {
        $validated = $this->validate();

        $rideFacility = DB::transaction(function () use ($validated) {
            $slug = Str::slug($validated['title']) ?: 'ride-facility';
            $originalSlug = $slug;
            $counter = 1;

            while (
                RideFacility::where('slug', $slug)
                    ->when(
                        $this->rideFacility,
                        fn ($query) => $query->where('id', '!=', $this->rideFacility->id)
                    )
                    ->exists()
            ) {
                $slug = $originalSlug . '-' . $counter++;
            }

            $facility = $this->rideFacility ?? new RideFacility();

            $facility->fill([
                'ride_type_id' => $validated['ride_type_id'],
                'title' => $validated['title'],
                'slug' => $slug,
                'description' => $validated['description'] ?? null,
                'regulations' => $validated['regulations'] ?? null,
            ]);

            $facility->save();

            foreach ($this->gallery as $image) {
                $path = $image->store('ride-facilities/gallery', 'public');

                $facility->galleries()->create([
                    'image' => $path,
                    'sort_order' => $facility->galleries()->count(),
                ]);
            }

            return $facility;
        });

        session()->flash(
            'success',
            $this->rideFacility
                ? 'Ride Facility berhasil diperbarui.'
                : 'Ride Facility berhasil ditambahkan.'
        );

        return redirect()->route('admin.ride-facilities.index');
    }

    public function removeGallery(int $galleryId): void
    {
        if (! $this->rideFacility) {
            return;
        }

        $image = $this->rideFacility
            ->galleries()
            ->findOrFail($galleryId);

        Storage::disk('public')->delete($image->image);

        $image->delete();

        $this->rideFacility->load('galleries');
    }

    public function render()
    {
        $header = $this->rideFacility
            ? 'Edit Ride Facility'
            : 'Add Ride Facility';

        return view('livewire.admin.ride-facilities.form', [
            'rideTypes' => RideType::orderBy('name')->get(),
            'existingGalleries' => $this->rideFacility
                ? $this->rideFacility->galleries()->orderBy('sort_order')->get()
                : collect(),
        ])->layout('components.layouts.admin', [
            'header' => $header,
            'title' => $header . ' | WAW CMS',
        ]);
    }
}
