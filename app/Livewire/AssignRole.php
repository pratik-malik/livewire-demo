<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Session;
use Livewire\Component;
use Spatie\Permission\Models\Role;

class AssignRole extends Component
{
    public $data;
    public $roles;
    public $selectedRole;

    public function mount($data)
    {
        $this->data = $data;
    }

    public function boot()
    {
        $this->roles = Role::all();
        $this->selectedRole = $this->data->getRoleNames()->toArray();
    }

    public function save()
    {
        $this->data->syncRoles($this->selectedRole);
        Session::flash('role-assigned', 'Role updated!');
        $this->dispatch('role-updated');
    }

    public function render()
    {
        return view('livewire.assign-role');
    }
}
