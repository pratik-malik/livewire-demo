<?php

namespace App\Livewire;

use Livewire\Attributes\On;
use Livewire\Component;
use Spatie\Permission\Models\Role;

class Roles extends Component
{

    protected $listeners = [
        'new-role-created' => '$refresh'
    ];

    public function render()
    {
        return view('livewire.roles', [
            'roles' => Role::paginate(5)
        ]);
    }
}
