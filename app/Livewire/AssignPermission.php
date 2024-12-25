<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Session;
use Livewire\Component;
use Spatie\Permission\Models\Permission;

class AssignPermission extends Component
{
    public $data;
    public $permissions;
    public $selectedPermission = [];

    public function mount($data)
    {
        $this->data = $data;
        $this->permissions = Permission::all();
        $this->selectedPermission = $data->permissions->pluck('name')->toArray();
    }

    public function save()
    {
        $this->data->syncPermissions($this->selectedPermission);
        Session::flash('permission-assigned', 'Permissions updated!');
    }

    public function render()
    {

        return view('livewire.assign-permission', [
            'role' => $this->data
        ]);
    }
}
