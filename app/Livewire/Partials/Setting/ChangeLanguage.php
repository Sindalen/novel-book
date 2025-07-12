<?php

namespace App\Livewire\Partials\Setting;

use Livewire\Component;

class ChangeLanguage extends Component
{
    public string $activeTab = 'story';

    public array $storyLanguages = [
        'Khmer', 'English', 'Chinese', 'Korean', 'Thai', 'Indonesian', 'Spanish',
        'French', 'German', 'Japanese', 'Portuguese', 'Russian', 'Vietnamese', 'Malay', 'Hindi'
    ];

    public array $systemLanguages = [
        'Khmer', 'English', 'Chinese', 'Korean', 'Thai', 'Indonesian', 'Malay'
    ];

    public function setTab(string $tab)
    {
        $this->activeTab = $tab;
    }
    
    public function render()
    {
        return view('livewire.partials.setting.change-language');
    }
}
