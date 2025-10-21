<?php

namespace App\Livewire\Admin;

use App\Models\StatsSection;
use Livewire\Component;

class StatsManager extends Component
{
    public $badge_text;

    public $stat1_number;

    public $stat1_label;

    public $stat2_number;

    public $stat2_label;

    public $stat3_number;

    public $stat3_label;

    public $stat4_label;

    public $stat4_number;

    public $is_active = true;

    public $selectedStatsSection = null;

    public $statsSections = [];

    public $showModal = false;

    public $modalType = ''; // create, edit, delete

    protected $rules = [
        'badge_text' => 'nullable|string|max:255',
        'stat1_number' => 'required|string',
        'stat1_label' => 'nullable|string|max:255',
        'stat2_number' => 'required|string',
        'stat2_label' => 'nullable|string|max:255',
        'stat3_number' => 'required|string',
        'stat3_label' => 'nullable|string|max:255',
        'stat4_number' => 'required|string',
        'stat4_label' => 'nullable|string|max:255',
        'is_active' => 'boolean',
    ];

    public function mount()
    {
        $this->refreshStatsSections();
    }

    public function render()
    {
        return view('livewire.admin.stats-manager');
    }

    public function showCreateModal()
    {
        $this->resetForm();
        $this->modalType = 'create';
        $this->showModal = true;
    }

    public function showEditModal($id)
    {
        $this->selectedStatsSection = StatsSection::findOrFail($id);
        $this->fillFields($this->selectedStatsSection);
        $this->modalType = 'edit';
        $this->showModal = true;
    }

    public function showDeleteModal($id)
    {
        $this->selectedStatsSection = StatsSection::findOrFail($id);
        $this->modalType = 'delete';
        $this->showModal = true;
    }

    public function save()
    {
        $this->validate();
        StatsSection::create($this->getFieldsArray());
        $this->closeModal();
        session()->flash('message', 'Stats Section created successfully.');
        $this->refreshStatsSections();
    }

    public function update()
    {
        $this->validate();
        $this->selectedStatsSection->update($this->getFieldsArray());
        $this->closeModal();
        session()->flash('message', 'Stats Section updated successfully.');
        $this->refreshStatsSections();
    }

    public function destroy()
    {
        $this->selectedStatsSection->delete();
        $this->closeModal();
        session()->flash('message', 'Stats Section deleted successfully.');
        $this->refreshStatsSections();
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->modalType = '';
        $this->selectedStatsSection = null;
        $this->resetForm();
    }

    private function resetForm()
    {
        $this->reset([
            'badge_text', 'stat1_number', 'stat1_label',
            'stat2_number', 'stat2_label', 'stat3_number', 'stat3_label', 'stat4_number', 'stat4_label', 'is_active',
            'selectedStatsSection',
        ]);
        $this->resetErrorBag();
    }

    private function fillFields(StatsSection $stats)
    {
        $this->badge_text = $stats->badge_text;
        $this->stat1_number = $stats->stat1_number;
        $this->stat1_label = $stats->stat1_label;
        $this->stat2_number = $stats->stat2_number;
        $this->stat2_label = $stats->stat2_label;
        $this->stat3_number = $stats->stat3_number;
        $this->stat3_label = $stats->stat3_label;
        $this->stat4_number = $stats->stat4_number;
        $this->stat4_label = $stats->stat4_label;
        $this->is_active = $stats->is_active;
    }

    private function getFieldsArray()
    {
        return [
            'badge_text' => $this->badge_text,
            'stat1_number' => $this->stat1_number,
            'stat1_label' => $this->stat1_label,
            'stat2_number' => $this->stat2_number,
            'stat2_label' => $this->stat2_label,
            'stat3_number' => $this->stat3_number,
            'stat3_label' => $this->stat3_label,
            'stat4_number' => $this->stat4_number,
            'stat4_label' => $this->stat4_label,
            'is_active' => $this->is_active,
        ];
    }

    private function refreshStatsSections()
    {
        $this->statsSections = StatsSection::all();
    }
}
