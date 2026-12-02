<?php

namespace App\Livewire\Admin\SupportFacilities;

use App\Models\SupportFacility;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithFileUploads;

class Form extends Component
{
    use WithFileUploads;

    public ?SupportFacility $facility = null;

    public string $title = '';

    public $thumbnail = null;

    public function mount(?SupportFacility $facility = null): void
    {
        if ($facility?->exists) {
            $this->facility = $facility;
            $this->title = $facility->title;
        }
    }

    protected function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'thumbnail' => [
                $this->facility ? 'nullable' : 'required',
                'image',
                'max:5120',
            ],
        ];
    }

    protected function messages(): array
    {
        return [
            'title.required' => 'Nama fasilitas wajib diisi.',
            'thumbnail.required' => 'Thumbnail wajib diupload.',
            'thumbnail.image' => 'Thumbnail harus berupa gambar.',
            'thumbnail.max' => 'Ukuran thumbnail maksimal 5 MB.',
        ];
    }

    public function save()
    {
        $validated = $this->validate();

        $oldThumbnail = $this->facility?->thumbnail;
        $uploadedThumbnail = null;

        try {
            if ($this->thumbnail) {
                $uploadedThumbnail = $this->thumbnail->store(
                    'support-facilities/thumbnails',
                    'public'
                );
            }

            DB::transaction(function () use (
                $validated,
                $uploadedThumbnail
            ) {
                $slug = Str::slug($validated['title']) ?: 'support-facility';
                $originalSlug = $slug;
                $counter = 1;

                while (
                    SupportFacility::where('slug', $slug)
                        ->when(
                            $this->facility,
                            fn ($query) => $query->where(
                                'id',
                                '!=',
                                $this->facility->id
                            )
                        )
                        ->exists()
                ) {
                    $slug = $originalSlug . '-' . $counter++;
                }

                $facility = $this->facility ?? new SupportFacility();

                $data = [
                    'title' => $validated['title'],
                    'slug' => $slug,
                ];

                if ($uploadedThumbnail) {
                    $data['thumbnail'] = $uploadedThumbnail;
                }

                $facility->fill($data);
                $facility->save();
            });

            if ($uploadedThumbnail && $oldThumbnail) {
                Storage::disk('public')->delete($oldThumbnail);
            }

            session()->flash(
                'success',
                $this->facility
                    ? 'Support Facility berhasil diperbarui.'
                    : 'Support Facility berhasil ditambahkan.'
            );

            return redirect()->route('admin.support-facilities.index');

        } catch (\Throwable $exception) {
            if ($uploadedThumbnail) {
                Storage::disk('public')->delete($uploadedThumbnail);
            }

            throw $exception;
        }
    }

    public function render()
    {
        $header = $this->facility
            ? 'Edit Support Facility'
            : 'Add Support Facility';

        return view('livewire.admin.support-facilities.form')
            ->layout('components.layouts.admin', [
                'header' => $header,
                'title' => $header . ' | WAW CMS',
            ]);
    }
}
