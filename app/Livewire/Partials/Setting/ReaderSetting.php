<?php

namespace App\Livewire\Partials\Setting;

use Livewire\Component;

class ReaderSetting extends Component
{
    public bool $showPrivacy = false;
    public bool $darkMode = false;
    public bool $eighteenPlus = false;
    public bool $disableReaction = false;
    public bool $lockProfile = false;

    protected $listeners = ['openPrivacyPanel' => 'showPrivacyPanel'];

    public function showPrivacyPanel()
    {
        $this->showPrivacy = true;
    }

    public function render()
    {
        return view('livewire.partials.setting.reader-setting');
    }
}