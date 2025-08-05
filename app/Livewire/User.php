<?php

namespace App\Livewire;

use App\Models\User as UserModel;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class User extends Component
{
    use WithPagination, WithoutUrlPagination;

    protected $listeners = [
        'record-deleted' => '$refresh',
        'role-updated' => '$refresh'
    ];

    public $currentPage = 1;

    public function render()
    {
        return view('livewire.user', [
            'users' => UserModel::with('roles')->paginate(5),
        ]);
    }
}
