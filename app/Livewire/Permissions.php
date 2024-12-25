<?php

namespace App\Livewire;

use Livewire\Component;
use Spatie\Permission\Models\Permission;

class Permissions extends Component
{

    protected $listeners = [
        'new-permission-created' => '$refresh',
        'record-deleted' => '$refresh',
    ];
    public function render()
    {
        return view('livewire.permissions', [
            'permissions' => Permission::paginate(5)
        ]);
    }
}
