<?php

namespace App\Livewire\Admin\Library;

use App\Models\Book;
use App\Models\BookIssue;
use App\Models\Student;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class LibraryManager extends Component
{
    use WithPagination;

    public string $activeTab = 'books';
    public string $search = '';
    
    // Books Form
    public bool $showBookModal = false;
    public ?int $editingBookId = null;
    public string $bookName = '';
    public string $author = '';
    public string $copies = '';

    // Issue Form
    public bool $showIssueModal = false;
    public ?int $selectedBookId = null;
    public ?int $selectedStudentId = null;
    public string $issueDate = '';
    public string $dueDate = '';

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function switchTab($tab)
    {
        $this->activeTab = $tab;
        $this->search = '';
        $this->resetPage();
    }

    // --- Books Management ---
    public function openCreateBook()
    {
        $this->reset(['editingBookId', 'bookName', 'author', 'copies']);
        $this->showBookModal = true;
    }

    public function editBook(int $id)
    {
        $book = Book::findOrFail($id);
        $this->editingBookId = $book->id;
        $this->bookName = $book->name;
        $this->author = $book->author ?? '';
        $this->copies = $book->copies;
        $this->showBookModal = true;
    }

    public function saveBook()
    {
        $this->validate([
            'bookName' => 'required|string|max:255',
            'author' => 'nullable|string|max:255',
            'copies' => 'required|integer|min:1',
        ]);

        $data = [
            'school_id' => auth()->user()->school_id,
            'name' => $this->bookName,
            'author' => $this->author,
            'copies' => $this->copies,
        ];

        if ($this->editingBookId) {
            Book::where('id', $this->editingBookId)->update($data);
            session()->flash('success', 'Book updated.');
        } else {
            Book::create($data);
            session()->flash('success', 'Book added.');
        }

        $this->showBookModal = false;
    }

    public function deleteBook(int $id)
    {
        Book::findOrFail($id)->delete();
        session()->flash('success', 'Book deleted.');
    }

    // --- Book Issues Management ---
    public function openIssueModal()
    {
        $this->reset(['selectedBookId', 'selectedStudentId', 'issueDate', 'dueDate']);
        $this->issueDate = now()->format('Y-m-d');
        $this->dueDate = now()->addDays(14)->format('Y-m-d');
        $this->showIssueModal = true;
    }

    public function saveIssue()
    {
        $this->validate([
            'selectedBookId' => 'required|exists:books,id',
            'selectedStudentId' => 'required|exists:users,id',
            'issueDate' => 'required|date',
            'dueDate' => 'required|date|after_or_equal:issueDate',
        ]);

        BookIssue::create([
            'school_id' => auth()->user()->school_id,
            'book_id' => $this->selectedBookId,
            'student_id' => $this->selectedStudentId,
            'issued_at' => $this->issueDate,
            'due_date' => $this->dueDate,
            'status' => 'issued',
        ]);

        session()->flash('success', 'Book issued successfully.');
        $this->showIssueModal = false;
    }

    public function returnBook(int $issueId)
    {
        $issue = BookIssue::findOrFail($issueId);
        $issue->update([
            'returned_at' => now(),
            'status' => 'returned',
        ]);
        session()->flash('success', 'Book marked as returned.');
    }

    public function render()
    {
        $schoolId = auth()->user()->school_id;

        $books = collect();
        $issues = collect();
        
        if ($this->activeTab === 'books') {
            $books = Book::where('school_id', $schoolId)
                ->where(function($q) {
                    $q->where('name', 'like', "%{$this->search}%")
                      ->orWhere('author', 'like', "%{$this->search}%");
                })
                ->withCount(['issues' => function($q) {
                    $q->where('status', 'issued');
                }])
                ->paginate(15);
        } else {
            $issues = BookIssue::where('school_id', $schoolId)
                ->whereHas('book', function($q) {
                    $q->where('name', 'like', "%{$this->search}%");
                })
                ->with(['book', 'student'])
                ->latest()
                ->paginate(15);
        }

        $allBooks = Book::where('school_id', $schoolId)->get();
        $allStudents = Student::with('user')->where('school_id', $schoolId)->get();

        return view('livewire.admin.library.library-manager', compact('books', 'issues', 'allBooks', 'allStudents'));
    }
}
