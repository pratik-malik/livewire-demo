<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Session;
use Livewire\Component;
use Spatie\Permission\Models\Role;

class RoleCreate extends Component
{
    public $isModalOpen = false;
    public $count;
    public $name;

    protected function rules()
    {
        return [
            'name' => 'required|string|max:255',
        ];
    }

    public function save()
    {
        $this->validate();
        Role::create(['name' => $this->name]);

        Session::flash('role-created', 'New Role created!');
        $this->resetForm();
        $this->dispatch('new-role-created');
    }

    public function resetForm()
    {
        $this->reset(['name']);
        $this->resetValidation();
    }

    public function render()
    {
        return view('livewire.role-create');
    }
}
