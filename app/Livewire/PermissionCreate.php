<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Session;
use Livewire\Component;
use Spatie\Permission\Models\Permission;

class PermissionCreate extends Component
{
    public $isModalOpen = false;
    public $count;
    public $name;

    protected function rules()
    {
        return [
            'name' => 'required|string|max:255|unique:permissions,name',
        ];
    }

    public function save()
    {
        $this->validate();
        Permission::create(['name' => $this->name]);

        Session::flash('permission-created', 'New Permission created!');
        $this->resetForm();
        $this->dispatch('new-permission-created');
    }

    public function resetForm()
    {
        $this->reset(['name']);
        $this->resetValidation();
    }

    public function render()
    {
        return view('livewire.permission-create');
    }
}
