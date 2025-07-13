<?php

namespace App\Livewire\Partials\UserProfile;

use Livewire\Component;

class PersonalDetail extends Component
{
    public string $view = 'main'; 

    public function showNameDetails()
    {
        $this->view = 'name';
    }

    public function showEmailDetails()
    {
        $this->view = 'birthday';
    }

    public function showPhoneDetails()
    {
        $this->view = 'contact';
    }

    public function goBack()
    {
        $this->view = 'main';
    }

    public function render()
    {
        return view('livewire.partials.user-profile.personal-detail');
    }
}
