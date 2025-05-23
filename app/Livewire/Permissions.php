<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;
use Spatie\Permission\Models\Permission;

class Permissions extends Component
{
    use WithPagination, WithoutUrlPagination;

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
