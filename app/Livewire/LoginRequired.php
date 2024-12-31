<?php

namespace App\Livewire;

use Livewire\Component;

class LoginRequired extends Component
{
    public $showModal = false;
    protected $listeners = ['openLoginModal' => 'openModal'];

    public function openModal()
    {
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
    }

    public function render()
    {
        return view('livewire.login-required');
    }
}
