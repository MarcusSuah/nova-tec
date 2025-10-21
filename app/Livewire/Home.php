<?php

namespace App\Livewire;

use App\Models\Setting;
use App\Models\HeroSection;
use Livewire\Component;

class Home extends Component
{
    public $settings;
        public $heroSection;

    public function mount()
    {
        $this->loadSettings();
        $this->loadHeroSection();
    }


    public function loadHeroSection()
    {
        $this->heroSection = HeroSection::getActive() ?? HeroSection::getDefault();
    }

    public function loadSettings()
    {
        $this->settings = Setting::getSettings();
    }

    public function render()
    {
        return view('livewire.home');
    }
}
