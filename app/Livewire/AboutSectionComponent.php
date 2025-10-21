<?php

namespace App\Livewire;

use App\Models\AboutSection;
use Livewire\Component;

class AboutSectionComponent extends Component
{
    public ?AboutSection $aboutSection = null;

    public function mount(?AboutSection $aboutSection = null)
    {
        if (! $aboutSection) {
            $this->aboutSection = AboutSection::with('features')
                ->where('is_active', true)
                ->orderBy('order')
                ->first();
        } else {
            $this->aboutSection = $aboutSection;
        }
    }

    public function render()
    {
        return view('livewire.about-section-component');
    }
}
