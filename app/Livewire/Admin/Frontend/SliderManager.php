<?php

namespace App\Livewire\Admin\Frontend;

use App\Models\SliderImage;
use Livewire\Component;
use Livewire\WithFileUploads;

class SliderManager extends Component
{
    use WithFileUploads;

    public $sliders;
    public bool $showModal = false;
    public ?int $editingId = null;
    public string $title = '';
    public string $description = '';
    public $image;

    protected function rules()
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:255',
            'image' => $this->editingId ? 'nullable|image|max:2048' : 'required|image|max:2048',
        ];
    }

    public function openCreate()
    {
        $this->reset(['editingId', 'title', 'description', 'image']);
        $this->showModal = true;
    }

    public function edit(int $id)
    {
        $slider = SliderImage::findOrFail($id);
        $this->editingId = $slider->id;
        $this->title = $slider->title;
        $this->description = $slider->description ?? '';
        $this->image = null; // Re-upload only
        $this->showModal = true;
    }

    public function save()
    {
        $this->validate();
        $schoolId = auth()->user()->school_id;

        $data = [
            'school_id' => $schoolId,
            'title' => $this->title,
            'description' => $this->description,
        ];

        if ($this->image) {
            $data['image_path'] = $this->image->store('sliders', 'public');
        }

        if ($this->editingId) {
            SliderImage::where('id', $this->editingId)->update($data);
            session()->flash('success', 'Slider updated.');
        } else {
            SliderImage::create($data);
            session()->flash('success', 'Slider created.');
        }

        $this->showModal = false;
        $this->loadSliders();
    }

    public function delete(int $id)
    {
        SliderImage::findOrFail($id)->delete();
        session()->flash('success', 'Slider deleted.');
        $this->loadSliders();
    }

    public function loadSliders()
    {
        $this->sliders = SliderImage::where('school_id', auth()->user()->school_id)->latest()->get();
    }

    public function mount()
    {
        $this->loadSliders();
    }

    public function render()
    {
        return view('livewire.admin.frontend.slider-manager');
    }
}
