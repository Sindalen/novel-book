<?php

namespace App\Livewire\Partials\UserProfile;

use Livewire\Component;

class PasswordSecurity extends Component
{
    public string $view = 'main'; 

    public function showPWDetails()
    {
        $this->view = 'pw';
    }

    public function showPKDetails()
    {
        $this->view = 'pk';
    }

    public function showSecurityDetails()
    {
        $this->view = 'security';
    }


    public function render()
    {
        return view('livewire.partials.user-profile.password-security');
    }
}
