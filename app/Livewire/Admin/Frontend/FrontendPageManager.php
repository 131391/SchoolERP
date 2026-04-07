<?php

namespace App\Livewire\Admin\Frontend;

use App\Models\FrontendPage;
use Illuminate\Support\Str;
use Livewire\Component;

class FrontendPageManager extends Component
{
    public $pages;
    
    // Form State
    public bool $showModal = false;
    public ?int $editingId = null;
    public string $title = '';
    public string $slug = '';
    public string $content = '';
    public string $status = 'published';

    protected function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:frontend_pages,slug,' . $this->editingId,
            'content' => 'required|string',
            'status' => 'required|in:published,draft',
        ];
    }

    public function updatedTitle()
    {
        if (empty($this->slug)) {
            $this->slug = Str::slug($this->title);
        }
    }

    public function openCreate(): void
    {
        $this->reset(['editingId', 'title', 'slug', 'content', 'status']);
        $this->status = 'published';
        $this->showModal = true;
    }

    public function edit(int $id): void
    {
        $page = FrontendPage::findOrFail($id);
        $this->editingId = $page->id;
        $this->title = $page->title;
        $this->slug = $page->slug;
        $this->content = $page->content;
        $this->status = $page->status;
        $this->showModal = true;
    }

    public function save(): void
    {
        $this->validate();
        $schoolId = auth()->user()->school_id;

        $data = [
            'school_id' => $schoolId,
            'title' => $this->title,
            'slug' => Str::slug($this->slug),
            'content' => $this->content,
            'status' => $this->status,
        ];

        if ($this->editingId) {
            FrontendPage::where('id', $this->editingId)->update($data);
            session()->flash('success', 'Page updated successfully.');
        } else {
            FrontendPage::create($data);
            session()->flash('success', 'Page created successfully.');
        }

        $this->showModal = false;
        $this->loadPages();
    }

    public function delete(int $id): void
    {
        FrontendPage::findOrFail($id)->delete();
        session()->flash('success', 'Page deleted successfully.');
        $this->loadPages();
    }

    public function loadPages()
    {
        $this->pages = FrontendPage::where('school_id', auth()->user()->school_id)
            ->oldest('title')
            ->get();
    }

    public function mount()
    {
        $this->loadPages();
    }

    public function render()
    {
        return view('livewire.admin.frontend.frontend-page-manager');
    }
}
