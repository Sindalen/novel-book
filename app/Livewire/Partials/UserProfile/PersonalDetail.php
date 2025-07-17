<?php

namespace App\Livewire\Partials\UserProfile;

use Livewire\Component;

class PersonalDetail extends Component
{
    public string $view = 'main'; 

    public $days = [];
    public $months = [];
    public $years = [];
    public $selectedDay = 4;
    public $selectedMonth = 'May';
    public $selectedYear = 1994;

    public function showNameDetails()
    {
        $this->view = 'name';
    }

    public function showBirthDetails()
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

    public function mount()
    {
        // Generate days 1-31
        $this->days = range(1, 31);
        
        // Generate months
        $this->months = [
            'January', 'February', 'March', 'April', 'May', 'June',
            'July', 'August', 'September', 'October', 'November', 'December'
        ];
        
        // Generate years (e.g., 1900-2030)
        $this->years = range(1900, 2030);
    }

    public function updateDate($type, $value)
    {
        if ($type === 'day') {
            $this->selectedDay = $value;
        } elseif ($type === 'month') {
            $this->selectedMonth = $value;
        } elseif ($type === 'year') {
            $this->selectedYear = $value;
        }
    }

    public function render()
    {
        return view('livewire.partials.user-profile.personal-detail');
    }
}
