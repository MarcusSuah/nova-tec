<?php

namespace App\Livewire\Admin;

use App\Models\Setting;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

class SettingsManager extends Component
{
    use WithFileUploads;

    public $settings;

    public $setting_id;

    public $company_name;

    public $logo;

    public $existing_logo;

    public $phone;

    public $email;

    public $address;

    public $facebook;

    public $instagram;

    public $youtube;

    public $linkedin;

    public $twitter;

    public $showModal = false;

    public $isEdit = false;

    protected $rules = [
        'company_name' => 'required|string|max:255',
        'logo' => 'nullable|image|max:2048',
        'phone' => 'nullable|string|max:20',
        'email' => 'nullable|email|max:255',
        'address' => 'nullable|string|max:500',
        'facebook' => 'nullable|url|max:255',
        'instagram' => 'nullable|url|max:255',
        'youtube' => 'nullable|url|max:255',
        'linkedin' => 'nullable|url|max:255',
        'twitter' => 'nullable|url|max:255',
    ];

    public function mount()
    {
        $this->loadSettings();
    }

    public function loadSettings()
    {
        $this->settings = Setting::all();
    }

    public function create()
    {
        $this->resetForm();
        $this->isEdit = false;
        $this->showModal = true;
    }

    public function edit($id)
    {
        $setting = Setting::findOrFail($id);
        $this->setting_id = $setting->id;
        $this->company_name = $setting->company_name;
        $this->existing_logo = $setting->logo;
        $this->phone = $setting->phone;
        $this->email = $setting->email;
        $this->address = $setting->address;
        $this->facebook = $setting->facebook;
        $this->instagram = $setting->instagram;
        $this->youtube = $setting->youtube;
        $this->linkedin = $setting->linkedin;
        $this->twitter = $setting->twitter;
        $this->isEdit = true;
        $this->showModal = true;
    }

    public function save()
    {
        $this->validate();

        $data = [
            'company_name' => $this->company_name,
            'phone' => $this->phone,
            'email' => $this->email,
            'address' => $this->address,
            'facebook' => $this->facebook,
            'instagram' => $this->instagram,
            'youtube' => $this->youtube,
            'linkedin' => $this->linkedin,
            'twitter' => $this->twitter,
        ];

        // Handle logo upload
        if ($this->logo) {
            $logoPath = $this->logo->store('logos', 'public');
            $data['logo'] = $logoPath;

            // Delete old logo if editing
            if ($this->isEdit && $this->existing_logo) {
                Storage::disk('public')->delete($this->existing_logo);
            }
        }

        if ($this->isEdit) {
            $setting = Setting::findOrFail($this->setting_id);
            $setting->update($data);
            session()->flash('message', 'Setting updated successfully.');
        } else {
            Setting::create($data);
            session()->flash('message', 'Setting created successfully.');
        }

        $this->closeModal();
        $this->loadSettings();
    }

    public function showSettings()
    {
        $settings = Setting::first();

        return view('admin.settings-manager', compact('settings'));
    }

    public function delete($id)
    {
        $setting = Setting::findOrFail($id);

        // Delete logo if exists
        if ($setting->logo) {
            Storage::disk('public')->delete($setting->logo);
        }

        $setting->delete();
        session()->flash('message', 'Setting deleted successfully.');
        $this->loadSettings();
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
    }

    private function resetForm()
    {
        $this->reset([
            'setting_id',
            'company_name',
            'logo',
            'address',
            'existing_logo',
            'phone',
            'email',
            'facebook',
            'instagram',
            'youtube',
            'linkedin',
            'twitter',
        ]);
        $this->resetErrorBag();
    }

    public function render()
    {
        return view('livewire.admin.settings-manager');
    }
}
