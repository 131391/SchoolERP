<?php

namespace App\Livewire\Library;

use App\Models\Book;
use App\Models\BookIssue;
use App\Models\User;
use Livewire\Component;

class BookIssueManager extends Component
{
    public ?int $bookId = null;
    public ?int $studentId = null;
    public string $issuedAt;
    public ?string $dueDate = null;

    public function mount(): void
    {
        $this->issuedAt = now()->toDateString();
    }

    public function issue(): void
    {
        $this->validate([
            'bookId' => ['required', 'exists:books,id'],
            'studentId' => ['required', 'exists:users,id'],
            'issuedAt' => ['required', 'date'],
            'dueDate' => ['nullable', 'date', 'after_or_equal:issuedAt'],
        ]);

        BookIssue::create([
            'school_id' => auth()->user()?->school_id,
            'book_id' => $this->bookId,
            'student_id' => $this->studentId,
            'issued_at' => $this->issuedAt,
            'due_date' => $this->dueDate,
            'status' => 'issued',
        ]);

        session()->flash('status', 'Book issued successfully.');
        $this->reset(['bookId', 'studentId', 'dueDate']);
    }

    public function returnBook(int $id): void
    {
        $issue = BookIssue::findOrFail($id);
        $issue->update([
            'status' => 'returned',
            'returned_at' => now()->toDateString(),
        ]);
    }

    public function delete(int $id): void
    {
        BookIssue::findOrFail($id)->delete();
    }

    public function render()
    {
        return view('livewire.library.book-issue-manager', [
            'books' => Book::query()->orderBy('name')->get(),
            'students' => User::query()->role('student')->orderBy('name')->get(),
            'issues' => BookIssue::query()->with(['book', 'student'])->latest()->get(),
        ]);
    }
}
