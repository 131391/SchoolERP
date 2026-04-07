<?php

namespace App\Livewire\Finance;

use App\Models\ExpenseCategory;
use Illuminate\Validation\Rule;
use Livewire\Component;

class ExpenseCategoryManager extends Component
{
    public string $name = '';
    public ?int $editingId = null;

    public function save(): void
    {
        $this->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('expense_categories', 'name')
                    ->where(fn ($q) => $q->where('school_id', auth()->user()?->school_id)->whereNull('deleted_at'))
                    ->ignore($this->editingId),
            ],
        ]);

        ExpenseCategory::updateOrCreate(
            ['id' => $this->editingId],
            [
                'school_id' => auth()->user()?->school_id,
                'name' => $this->name,
            ]
        );

        $this->reset(['name', 'editingId']);
        $this->resetValidation();
    }

    public function edit(int $id): void
    {
        $category = ExpenseCategory::findOrFail($id);
        $this->editingId = $category->id;
        $this->name = $category->name;
    }

    public function delete(int $id): void
    {
        ExpenseCategory::findOrFail($id)->delete();
    }

    public function render()
    {
        return view('livewire.finance.expense-category-manager', [
            'categories' => ExpenseCategory::query()->latest()->get(),
        ]);
    }
}
