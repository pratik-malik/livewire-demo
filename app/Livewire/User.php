<?php

namespace App\Livewire;

use App\Models\User as UserModel;
use Livewire\Component;
use Livewire\WithoutUrlPagination;
use Livewire\WithPagination;

class User extends Component
{
    use WithPagination, WithoutUrlPagination;

    public $currentPage = 1;

    public function render()
    {
        return view('livewire.user', [
            'users' => UserModel::paginate(5)
        ]);
    }
}
