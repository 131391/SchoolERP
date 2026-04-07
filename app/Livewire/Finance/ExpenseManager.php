<?php

namespace App\Livewire\Finance;

use App\Models\AcademicSession;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use Livewire\Component;

class ExpenseManager extends Component
{
    public ?int $expenseCategoryId = null;
    public ?int $academicSessionId = null;
    public string $title = '';
    public float $amount = 0;
    public ?string $date = null;

    public function mount(): void
    {
        $this->date = now()->toDateString();
        $this->academicSessionId = AcademicSession::query()->where('is_active', true)->value('id');
    }

    public function save(): void
    {
        $this->validate([
            'expenseCategoryId' => ['required', 'exists:expense_categories,id'],
            'academicSessionId' => ['nullable', 'exists:academic_sessions,id'],
            'title' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:0'],
            'date' => ['required', 'date'],
        ]);

        Expense::create([
            'school_id' => auth()->user()?->school_id,
            'expense_category_id' => $this->expenseCategoryId,
            'academic_session_id' => $this->academicSessionId,
            'title' => $this->title,
            'amount' => $this->amount,
            'date' => $this->date,
        ]);

        session()->flash('status', 'Expense created successfully.');
        $this->reset(['title', 'amount']);
    }

    public function delete(int $id): void
    {
        Expense::findOrFail($id)->delete();
    }

    public function render()
    {
        return view('livewire.finance.expense-manager', [
            'categories' => ExpenseCategory::query()->orderBy('name')->get(),
            'sessions' => AcademicSession::query()->orderByDesc('is_active')->orderBy('name')->get(),
            'expenses' => Expense::query()->with('category')->latest()->get(),
        ]);
    }
}
