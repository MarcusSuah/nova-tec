<?php

namespace App\Livewire\Admin;

use App\Models\Client;
use Livewire\Component;
use Livewire\WithFileUploads;

class ClientManager extends Component
{
    use WithFileUploads;

    public $clients;

    public $name;

    public $email;

    public $phone;

    public $logo;

    public $clientId;

    public $order;

    public $showModal = false;

    public $isEditing = false;

    protected $rules = [
        'name' => 'required|string|max:255',
        'email' => 'nullable|email|max:255',
        'phone' => 'nullable|string|max:50',
        'logo' => 'nullable|image|max:2048',
        'order' => 'nullable|integer',
    ];

    public function mount()
    {
        $this->loadClients();
    }

    public function loadClients()
    {
        $this->clients = Client::orderBy('order')->get();
    }

    public function openCreateModal()
    {
        $this->reset(['name', 'email', 'phone', 'logo', 'order', 'clientId']);
        $this->isEditing = false;
        $this->showModal = true;
    }

    public function openEditModal($id)
    {
        $client = Client::findOrFail($id);
        $this->clientId = $client->id;
        $this->name = $client->name;
        $this->email = $client->email;
        $this->phone = $client->phone;
        $this->order = $client->order;
        $this->isEditing = true;
        $this->showModal = true;
    }

    public function save()
    {
        $this->validate();

        $data = [
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'order' => $this->order ?? 0,
        ];

        if ($this->logo) {
            $data['logo'] = $this->logo->store('clients', 'public');
        }

        if ($this->clientId) {
            Client::find($this->clientId)->update($data);
        } else {
            Client::create($data);
        }

        $this->showModal = false;
        $this->loadClients();
    }

    public function updateOrder($orderedIds)
    {
        foreach ($orderedIds as $index => $id) {
            Client::where('id', $id)->update(['order' => $index]);
        }
        $this->loadClients();
            $this->dispatchBrowserEvent('order-saved');
    }

    public function delete($id)
    {
        Client::findOrFail($id)->delete();
        $this->loadClients();
    }

    public function render()
    {
        return view('livewire.admin.client-manager');
    }
}