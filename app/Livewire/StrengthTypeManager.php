<?php

namespace App\Livewire;

use App\Models\StrengthType;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;

#[Layout('components.layouts.app', ['title' => 'Master Jenis Kekuatan'])]
class StrengthTypeManager extends Component
{
    #[Locked]
    public ?int $editingId = null;

    public string $code = '';
    public string $name = '';
    public $sortOrder = 0;
    public bool $includedByDefault = false;

    public function edit(int $id): void
    {
        $this->authorizeManagement();
        $type = StrengthType::findOrFail($id);
        $this->editingId = $type->id;
        $this->code = $type->code;
        $this->name = $type->name;
        $this->sortOrder = $type->sort_order;
        $this->includedByDefault = (bool) $type->included_by_default;
        $this->resetValidation();
    }

    public function save(): void
    {
        $this->authorizeManagement();
        $this->name = trim($this->name);
        $rules = [
            'name' => 'required|string|max:255',
            'sortOrder' => 'required|integer|min:0|max:2147483647',
            'includedByDefault' => 'boolean',
        ];

        if ($this->editingId === null) {
            $this->code = strtolower(trim($this->code));
            $rules['code'] = 'required|max:20|regex:/^[a-z][a-z0-9_]*$/D|unique:strength_types,code';
        }

        $this->validate($rules, [], [
            'name' => 'nama',
            'code' => 'kode',
            'sortOrder' => 'urutan',
        ]);

        $type = $this->editingId === null ? new StrengthType : StrengthType::findOrFail($this->editingId);
        if (! $type->exists) {
            $type->code = $this->code;
        }
        $type->name = $this->name;
        $type->sort_order = $this->sortOrder;
        $type->included_by_default = $this->includedByDefault;
        $type->save();

        $this->cancel();
        session()->flash('message', 'Jenis kekuatan berhasil disimpan.');
    }

    public function setActive(int $id, bool $active): void
    {
        $this->authorizeManagement();
        $type = StrengthType::findOrFail($id);
        $type->is_active = $active;
        $type->save();

        session()->flash('message', $active ? 'Jenis kekuatan diaktifkan.' : 'Jenis kekuatan dinonaktifkan.');
    }

    public function cancel(): void
    {
        $this->reset(['editingId', 'code', 'name', 'sortOrder', 'includedByDefault']);
        $this->resetValidation();
    }

    public function render()
    {
        $this->authorizeManagement();

        return view('livewire.strength-type-manager', [
            'types' => StrengthType::ordered()->get(),
        ]);
    }

    private function authorizeManagement(): void
    {
        abort_unless(auth()->user()?->hasPermission('manage-strength-types'), 403);
    }
}
