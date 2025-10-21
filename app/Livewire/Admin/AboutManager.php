<?php

namespace App\Livewire\Admin;

use App\Models\AboutSection;
use Livewire\Component;
use Livewire\WithFileUploads;

class AboutManager extends Component
{
    use WithFileUploads;

    public $aboutSections;

    public $title;

    public $subtitle;

    public $description;

    public $image;

    public $features = [];

    public $aboutId;

    public $showModal = false;

    public $isEditing = false;

    protected $rules = [
        'title' => 'required|string|max:255',
        'subtitle' => 'nullable|string|max:255',
        'description' => 'nullable|string',
        'image' => 'nullable|image|max:2048',
    ];

    public function mount()
    {
        $this->loadAboutSections();
    }

    public function loadAboutSections()
    {
        $this->aboutSections = AboutSection::all();
    }

    public function openCreateModal()
    {
        $this->reset(['title', 'subtitle', 'description', 'image', 'features', 'aboutId']);
        $this->isEditing = false;
        $this->showModal = true;
    }

    public function openEditModal($id)
    {
        $about = AboutSection::findOrFail($id);
        $this->aboutId = $id;
        $this->title = $about->title;
        $this->subtitle = $about->subtitle;
        $this->description = $about->description;
        $this->features = $about->features ?? [];
        $this->isEditing = true;
        $this->showModal = true;
    }

    public function addFeature()
    {
        $this->features[] = ['icon' => '', 'title' => '', 'description' => ''];
    }

    public function removeFeature($index)
    {
        unset($this->features[$index]);
        $this->features = array_values($this->features);
    }

    public function save()
    {
        $this->validate();

        $data = [
            'title' => $this->title,
            'subtitle' => $this->subtitle,
            'description' => $this->description,
            'features' => $this->features,
        ];

        if ($this->image) {
            $data['image'] = $this->image->store('about', 'public');
        }

        if ($this->aboutId) {
            AboutSection::find($this->aboutId)->update($data);
        } else {
            AboutSection::create($data);
        }

        $this->showModal = false;
        $this->loadAboutSections();
    }

    public function delete($id)
    {
        AboutSection::findOrFail($id)->delete();
        $this->loadAboutSections();
    }

    public function render()
    {
        return view('livewire.admin.about-manager');
    }
}
