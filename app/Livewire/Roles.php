<?php

namespace App\Livewire;

use Livewire\Component;
use Spatie\Permission\Models\Role;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class Roles extends Component
{
    use WithPagination, WithoutUrlPagination;

    protected $listeners = [
        'new-role-created' => '$refresh',
        'record-deleted' => '$refresh',
    ];

    public function render()
    {
        return view('livewire.roles', [
            'roles' => Role::paginate(5)
        ]);
    }
}
