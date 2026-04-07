<?php

namespace App\Livewire\Communication;

use App\Models\AcademicSession;
use App\Models\Notice;
use Livewire\Component;

class NoticeManager extends Component
{
    public ?int $academicSessionId = null;
    public string $title = '';
    public string $body = '';
    public string $date;
    public bool $showOnWebsite = false;
    public ?int $editingId = null;

    public function mount(): void
    {
        $this->date = now()->toDateString();
        $this->academicSessionId = AcademicSession::query()->where('is_active', true)->value('id');
    }

    public function save(): void
    {
        $this->validate([
            'academicSessionId' => ['nullable', 'exists:academic_sessions,id'],
            'title' => ['required', 'string', 'max:500'],
            'body' => ['required', 'string'],
            'date' => ['required', 'date'],
            'showOnWebsite' => ['boolean'],
        ]);

        Notice::updateOrCreate(
            ['id' => $this->editingId],
            [
                'school_id' => auth()->user()?->school_id,
                'academic_session_id' => $this->academicSessionId,
                'title' => $this->title,
                'body' => $this->body,
                'date' => $this->date,
                'show_on_website' => $this->showOnWebsite,
            ]
        );

        $this->reset(['title', 'body', 'editingId', 'showOnWebsite']);
        $this->resetValidation();
    }

    public function edit(int $id): void
    {
        $notice = Notice::findOrFail($id);
        $this->editingId = $notice->id;
        $this->academicSessionId = $notice->academic_session_id;
        $this->title = $notice->title;
        $this->body = $notice->body;
        $this->date = optional($notice->date)->format('Y-m-d');
        $this->showOnWebsite = (bool) $notice->show_on_website;
    }

    public function delete(int $id): void
    {
        Notice::findOrFail($id)->delete();
    }

    public function render()
    {
        return view('livewire.communication.notice-manager', [
            'sessions' => AcademicSession::query()->orderByDesc('is_active')->orderBy('name')->get(),
            'notices' => Notice::query()->latest('date')->get(),
        ]);
    }
}
