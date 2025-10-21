<?php

namespace App\Livewire\Admin;

use App\Models\HeroSection;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

class HeroManager extends Component
{
    use WithFileUploads;

    public $badge_text;
    public $title;
    public $description;
    public $background_image;
    public $new_background_image;
    public $primary_button_text;
    public $primary_button_link;
    public $secondary_button_text;
    public $secondary_button_link;
public $isEdit = false;
    public $heroSections;
    public $selectedHeroSection = null;
    public $showModal = false;
    public $modalType = ''; // create, edit, delete

    protected $listeners = ['refreshHeroSections' => '$refresh'];

    protected $rules = [
        'badge_text' => 'nullable|string|max:255',
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        'new_background_image' => 'nullable|image|max:2048',
        'primary_button_text' => 'nullable|string|max:50',
        'primary_button_link' => 'nullable|url|max:255',
        'secondary_button_text' => 'nullable|string|max:50',
        'secondary_button_link' => 'nullable|url|max:255',
    ];

    public function mount()
    {
        $this->heroSections = HeroSection::all();
    }

    public function render()
    {
        return view('livewire.admin.hero-manager');
    }

    /** CREATE */
    public function showCreateModal()
    {
        $this->resetForm();
        $this->modalType = 'create';
        $this->showModal = true;
    }

//     public function showCreateModal()
// {
//     $this->resetForm();
//     $this->isEdit = false;
//     $this->modalType = 'create';
//     $this->showModal = true;
// }

    public function showEditModal($heroSectionId)
    {
        $this->selectedHeroSection = HeroSection::findOrFail($heroSectionId);
        $this->fillHeroSectionFields($this->selectedHeroSection);
        $this->modalType = 'edit';
        $this->showModal = true;
    }

// public function showEditModal($heroSectionId)
// {
//     $this->selectedHeroSection = HeroSection::findOrFail($heroSectionId);
//     $this->fillHeroSectionFields($this->selectedHeroSection);
//     $this->isEdit = true;
//     $this->modalType = 'edit';
//     $this->showModal = true;
// }


    public function save()
    {
        $this->validate();

        $backgroundImagePath = $this->new_background_image
            ? $this->new_background_image->store('hero-backgrounds', 'public')
            : null;

        HeroSection::create([
            'badge_text' => $this->badge_text,
            'title' => $this->title,
            'description' => $this->description,
            'background_image' => $backgroundImagePath,
            'primary_button_text' => $this->primary_button_text,
            'primary_button_link' => $this->primary_button_link,
            'secondary_button_text' => $this->secondary_button_text,
            'secondary_button_link' => $this->secondary_button_link,
            'is_active' => true,
        ]);

        $this->closeModal();
        session()->flash('message', 'Hero section created successfully.');
        $this->refreshHeroSections();
    }

    /** EDIT */


    public function update()
    {
        $this->validate();

        $hero = $this->selectedHeroSection;
        $backgroundImagePath = $hero->background_image;

        if ($this->new_background_image) {
            if ($backgroundImagePath && Storage::disk('public')->exists($backgroundImagePath)) {
                Storage::disk('public')->delete($backgroundImagePath);
            }
            $backgroundImagePath = $this->new_background_image->store('hero-backgrounds', 'public');
        }

        $hero->update([
            'badge_text' => $this->badge_text,
            'title' => $this->title,
            'description' => $this->description,
            'background_image' => $backgroundImagePath,
            'primary_button_text' => $this->primary_button_text,
            'primary_button_link' => $this->primary_button_link,
            'secondary_button_text' => $this->secondary_button_text,
            'secondary_button_link' => $this->secondary_button_link,
        ]);

        $this->closeModal();
        session()->flash('message', 'Hero section updated successfully.');
        $this->refreshHeroSections();
    }

    /** DELETE */
    public function showDeleteModal($heroSectionId)
    {
        $this->selectedHeroSection = HeroSection::findOrFail($heroSectionId);
        $this->modalType = 'delete';
        $this->showModal = true;
    }

    public function destroy()
    {
        $hero = $this->selectedHeroSection;

        if ($hero->background_image && Storage::disk('public')->exists($hero->background_image)) {
            Storage::disk('public')->delete($hero->background_image);
        }

        $hero->delete();

        $this->closeModal();
        session()->flash('message', 'Hero section deleted successfully.');
        $this->refreshHeroSections();
    }

    /** UTILITIES */
    public function closeModal()
    {
        $this->showModal = false;
        $this->modalType = '';
        $this->selectedHeroSection = null;
        $this->resetForm();
    }

    private function resetForm()
    {
        $this->reset([
            'badge_text',
            'title',
            'description',
            'background_image',
            'new_background_image',
            'primary_button_text',
            'primary_button_link',
            'secondary_button_text',
            'secondary_button_link',
        ]);
        $this->resetErrorBag();
    }

    private function fillHeroSectionFields($hero)
    {
        $this->badge_text = $hero->badge_text;
        $this->title = $hero->title;
        $this->description = $hero->description;
        $this->background_image = $hero->background_image;
        $this->primary_button_text = $hero->primary_button_text;
        $this->primary_button_link = $hero->primary_button_link;
        $this->secondary_button_text = $hero->secondary_button_text;
        $this->secondary_button_link = $hero->secondary_button_link;
    }

    private function refreshHeroSections()
    {
        $this->heroSections = HeroSection::all();
    }
}
