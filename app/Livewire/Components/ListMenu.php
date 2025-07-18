<?php

namespace App\Livewire\Components;

use Livewire\Component;

class ListMenu extends Component
{
    public string $type = 'profile';
    public bool $showPrivacy = false;

    public bool $darkMode;
    public bool $eighteenPlus = false;
    public bool $disableReaction = false;
    public bool $lockProfile = false;

    public array $menus_profile = [
        ['icon' => 'heroicon-s-wallet', 'label' => 'My Wallet', 'route' => '/'],
        ['icon' => 'heroicon-o-chat-bubble-left-ellipsis', 'label' => 'My Comment', 'route' => '/'],
        ['icon' => 'heroicon-o-star', 'label' => 'My Level', 'route' => '/'],
        ['icon' => 'heroicon-o-shopping-bag', 'label' => 'Buy and Sell books', 'route' => 'https://t.me/AlphaCentauri2222'],
        ['icon' => 'heroicon-o-question-mark-circle', 'label' => 'Feedback', 'route' => 'https://t.me/Ac12226'],
        ['icon' => 'heroicon-o-information-circle', 'label' => 'About Us', 'route' => '/'],
    ];

    public array $menus_setting = [
        ['icon' => 'heroicon-s-cog-8-tooth', 'label' => 'Setting and Privacy', 'route' => '/setting_privacy' ],
        ['icon' => 'heroicon-o-language', 'label' => 'Change Language', 'route' => '/change_language'],
        ['icon' => 'heroicon-o-moon', 'label' => 'Dark Mode', 'route' => '#'],
        ['icon' => 'heroicon-o-phone-arrow-down-left', 'label' => 'Support', 'route' => '#'],
        ['icon' => 'heroicon-o-arrow-right-on-rectangle', 'label' => 'Logout', 'route' => '/login'],
    ];

    public array $privacyMenus = [
        ['icon' => 'heroicon-s-user-circle', 'label' => 'Personal details', 'route' => '/personal_detail'],
        ['icon' => 'heroicon-s-lock-closed', 'label' => 'Password and Security', 'route' => '/password_security'],
        ['icon' => 'heroicon-s-hand-raised', 'label' => 'Blocking', 'route' => '/personal_details'],
        ['icon' => 'image/icom_profile/18plus.jpg', 'label' => 'Enable 18+ story', 'field' => 'eighteenPlus', 'route' => '/personal_details'],
        ['icon' => 'heroicon-s-heart', 'label' => 'Disable Reaction Count story', 'field' => 'disableReaction', 'route' => '/personal_details'],
        ['icon' => 'heroicon-s-lock-closed', 'label' => 'Lock Profile', 'field' => 'lockProfile', 'route' => '/personal_details'],
    ];

    public function toggle($field)
    {
        $this->$field = !$this->$field;
    }

    public function showPrivacyPanel()
    {
        $this->showPrivacy = true;
    }

    public function hidePrivacyPanel()
    {
        $this->showPrivacy = false;
    }

    public function getMenuList(): array
    {
        return $this->type === 'setting' ? $this->menus_setting : $this->menus_profile;
    }

    public function mount()
    {
        // Initialize dark mode from cookie
        $this->darkMode = request()->cookie('darkMode') === 'true';
    }

    public function updatedDarkMode($value)
    {
        // Dispatch event to update the UI immediately
        $this->dispatch('toggle-dark-mode', enabled: $value);
        
        // Queue cookie update
        cookie()->queue('darkMode', $value ? 'true' : 'false', 60 * 24 * 365);
    }

    public function render()
    {
        return view('livewire.components.list-menu', [
            'menus' => $this->getMenuList(),
        ]);
    }
}
