<?php

namespace App\Livewire\Admin\Frontend;

use App\Models\Gallery;
use App\Models\GalleryImage;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class GalleryManager extends Component
{
    use WithFileUploads, WithPagination;

    public string $search = '';
    
    // Overview / Form
    public bool $showGalleryModal = false;
    public ?int $editingGalleryId = null;
    public string $title = '';
    public string $description = '';
    public bool $show_on_website = true;
    public $cover_image;

    // View Details / Upload
    public ?int $activeGalleryId = null;
    public $new_images = [];

    protected function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'show_on_website' => 'boolean',
            'cover_image' => $this->editingGalleryId ? 'nullable|image|max:2048' : 'required|image|max:2048',
        ];
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    // Gallery CRUD
    public function openCreate()
    {
        $this->reset(['editingGalleryId', 'title', 'description', 'show_on_website', 'cover_image']);
        $this->showGalleryModal = true;
    }

    public function editGallery(int $id)
    {
        $gallery = Gallery::findOrFail($id);
        $this->editingGalleryId = $gallery->id;
        $this->title = $gallery->title;
        $this->description = $gallery->description;
        $this->show_on_website = $gallery->show_on_website;
        $this->cover_image = null;
        $this->showGalleryModal = true;
    }

    public function saveGallery()
    {
        $this->validate();
        $schoolId = auth()->user()->school_id;

        $data = [
            'school_id' => $schoolId,
            'title' => $this->title,
            'description' => $this->description,
            'show_on_website' => $this->show_on_website,
        ];

        if ($this->cover_image) {
            $data['cover_image'] = $this->cover_image->store('galleries/covers', 'public');
        }

        if ($this->editingGalleryId) {
            Gallery::where('id', $this->editingGalleryId)->update($data);
            session()->flash('success', 'Gallery updated.');
        } else {
            Gallery::create($data);
            session()->flash('success', 'Gallery created.');
        }

        $this->showGalleryModal = false;
    }

    public function deleteGallery(int $id)
    {
        Gallery::findOrFail($id)->delete();
        if ($this->activeGalleryId === $id) {
            $this->activeGalleryId = null;
        }
        session()->flash('success', 'Gallery and its images deleted.');
    }

    // Interior View
    public function viewGallery(int $id)
    {
        $this->activeGalleryId = $id;
    }

    public function backToGalleries()
    {
        $this->activeGalleryId = null;
    }

    public function uploadImages()
    {
        $this->validate([
            'new_images.*' => 'image|max:3072' // 3MB max per image
        ]);

        foreach ($this->new_images as $image) {
            GalleryImage::create([
                'gallery_id' => $this->activeGalleryId,
                'image_path' => $image->store("galleries/{$this->activeGalleryId}", 'public'),
            ]);
        }

        $this->new_images = [];
        session()->flash('success_images', 'Images uploaded successfully.');
    }

    public function deleteImage(int $imageId)
    {
        GalleryImage::findOrFail($imageId)->delete();
    }

    public function render()
    {
        $schoolId = auth()->user()->school_id;

        if ($this->activeGalleryId) {
            $activeGallery = Gallery::with('images')->findOrFail($this->activeGalleryId);
            return view('livewire.admin.frontend.gallery-manager-detail', compact('activeGallery'));
        }

        $galleries = Gallery::where('school_id', $schoolId)
            ->where('title', 'like', "%{$this->search}%")
            ->withCount('images')
            ->latest()
            ->paginate(12);

        return view('livewire.admin.frontend.gallery-manager', compact('galleries'));
    }
}
