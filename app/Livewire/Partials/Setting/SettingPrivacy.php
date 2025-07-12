<?php

namespace App\Livewire\Partials\Setting;

use Livewire\Component;

class SettingPrivacy extends Component
{
    public bool $eighteenPlus = false;
    public bool $disableReaction = false;
    public bool $lockProfile = false;

    public function toggle($field)
    {
        $this->$field = !$this->$field;
    }

    public function render()
    {
        return view('livewire.partials.setting.setting-privacy');
    }
}
