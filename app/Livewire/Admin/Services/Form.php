<?php

namespace App\Livewire\Admin\Services;

use App\Models\Service;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithFileUploads;

class Form extends Component
{
    use WithFileUploads;

    public ?Service $service = null;

    public string $title = '';
    public string $description = '';

    public $thumbnail;
    public array $gallery = [];

    public function mount(?Service $service = null): void
    {
        if ($service?->exists) {
            $this->service = $service;

            $this->title = $service->title;
            $this->description = $service->description ?? '';
        }
    }

    protected function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],

            'thumbnail' => [
                $this->service ? 'nullable' : 'required',
                'image',
                'max:5120',
            ],

            'gallery' => ['nullable', 'array', 'max:10'],
            'gallery.*' => ['image', 'max:5120'],
        ];
    }

    protected function messages(): array
    {
        return [
            'title.required' => 'Nama service wajib diisi.',
            'thumbnail.required' => 'Thumbnail wajib diupload.',
            'thumbnail.image' => 'Thumbnail harus berupa gambar.',
            'thumbnail.max' => 'Ukuran thumbnail maksimal 5 MB.',
            'gallery.max' => 'Maksimal 10 gambar dalam satu kali upload.',
            'gallery.*.image' => 'File galeri harus berupa gambar.',
            'gallery.*.max' => 'Ukuran setiap gambar maksimal 5 MB.',
        ];
    }

    public function save()
    {
        $validated = $this->validate();

        $oldThumbnail = $this->service?->thumbnail;
        $uploadedThumbnail = null;
        $uploadedGallery = [];

        try {
            if ($this->thumbnail) {
                $uploadedThumbnail = $this->thumbnail->store(
                    'services/thumbnails',
                    'public'
                );
            }

            foreach ($this->gallery as $image) {
                $uploadedGallery[] = $image->store(
                    'services/gallery',
                    'public'
                );
            }

            $service = DB::transaction(function () use (
                $validated,
                $uploadedThumbnail,
                $uploadedGallery
            ) {
                $slug = Str::slug($validated['title']) ?: 'service';
                $originalSlug = $slug;
                $counter = 1;

                while (
                    Service::where('slug', $slug)
                        ->when(
                            $this->service,
                            fn ($query) => $query->where(
                                'id',
                                '!=',
                                $this->service->id
                            )
                        )
                        ->exists()
                ) {
                    $slug = $originalSlug . '-' . $counter++;
                }

                $service = $this->service ?? new Service();

                $data = [
                    'title' => $validated['title'],
                    'slug' => $slug,
                    'description' => $validated['description'] ?? null,
                ];

                if ($uploadedThumbnail) {
                    $data['thumbnail'] = $uploadedThumbnail;
                }

                $service->fill($data);
                $service->save();

                foreach ($uploadedGallery as $index => $path) {
                    $service->galleries()->create([
                        'image' => $path,
                        'sort_order' => $service->galleries()->count() + $index,
                    ]);
                }

                return $service;
            });

            if ($uploadedThumbnail && $oldThumbnail) {
                Storage::disk('public')->delete($oldThumbnail);
            }

            session()->flash(
                'success',
                $this->service
                    ? 'Service berhasil diperbarui.'
                    : 'Service berhasil ditambahkan.'
            );

            return redirect()->route('admin.services.index');

        } catch (\Throwable $exception) {
            $filesToDelete = array_filter([
                $uploadedThumbnail,
                ...$uploadedGallery,
            ]);

            Storage::disk('public')->delete($filesToDelete);

            throw $exception;
        }
    }

    public function removeGallery(int $galleryId): void
    {
        if (! $this->service) {
            return;
        }

        $image = $this->service
            ->galleries()
            ->findOrFail($galleryId);

        Storage::disk('public')->delete($image->image);

        $image->delete();

        $this->service->load('galleries');
    }

    public function render()
    {
        $header = $this->service
            ? 'Edit Service'
            : 'Add Service';

        return view('livewire.admin.services.form', [
            'existingGalleries' => $this->service
                ? $this->service->galleries()->orderBy('sort_order')->get()
                : collect(),
        ])->layout('components.layouts.admin', [
            'header' => $header,
            'title' => $header . ' | WAW CMS',
        ]);
    }
}
