<?php

namespace App\Livewire\Library;

use App\Models\Book;
use Livewire\Component;

class BookManager extends Component
{
    public string $name = '';
    public ?string $author = null;
    public int $copies = 0;
    public ?int $editingId = null;

    public function save(): void
    {
        $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'author' => ['nullable', 'string', 'max:255'],
            'copies' => ['required', 'integer', 'min:0'],
        ]);

        Book::updateOrCreate(
            ['id' => $this->editingId],
            [
                'school_id' => auth()->user()?->school_id,
                'name' => $this->name,
                'author' => $this->author,
                'copies' => $this->copies,
            ]
        );

        $this->reset(['name', 'author', 'copies', 'editingId']);
        $this->resetValidation();
    }

    public function edit(int $id): void
    {
        $book = Book::findOrFail($id);
        $this->editingId = $book->id;
        $this->name = $book->name;
        $this->author = $book->author;
        $this->copies = $book->copies;
    }

    public function delete(int $id): void
    {
        Book::findOrFail($id)->delete();
    }

    public function render()
    {
        return view('livewire.library.book-manager', [
            'books' => Book::query()->latest()->get(),
        ]);
    }
}
