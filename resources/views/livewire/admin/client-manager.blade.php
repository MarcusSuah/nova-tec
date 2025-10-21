<div>
    <div class="flex justify-between mb-4">
        <h1 class="text-2xl font-bold">Clients</h1>
        <button wire:click="openCreateModal" class="px-4 py-2 bg-blue-600 text-white rounded">+ Add Client</button>
    </div>

    <div x-data="{ showSaved: false }" @order-saved.window="showSaved = true; setTimeout(() => showSaved = false, 2000)">
        <!-- Save Order Notification -->
        <div x-show="showSaved" x-transition class="fixed top-4 right-4 bg-green-500 text-white px-4 py-2 rounded shadow">
            Order saved successfully!
        </div>

        <!-- Table -->
        <table class="w-full text-left border">
            <thead>
                <tr class="bg-gray-100">
                    <th class="p-2">Logo</th>
                    <th class="p-2">Name</th>
                    <th class="p-2">Email</th>
                    <th class="p-2">Phone</th>
                    <th class="p-2">Actions</th>
                </tr>
            </thead>
          <tbody x-sortable x-sortable.options="{ handle: '.drag-handle', onEnd: (evt) => $wire.updateOrder(clients.map(c => c.id)) }">
                @foreach ($clients as $client)
                    <tr x-sortable-item :data-id="{{ $client->id }}">
                        <td class="p-2 drag-handle cursor-move">
                            @if ($client->logo)
                                <img src="{{ $client->logo_url }}" class="h-12 w-12 object-cover rounded">
                            @endif
                        </td>
                        <td class="p-2">{{ $client->name }}</td>
                        <td class="p-2">{{ $client->email }}</td>
                        <td class="p-2">{{ $client->phone }}</td>
                        <td class="p-2 space-x-2">
                            <button wire:click="openEditModal({{ $client->id }})"
                                class="px-2 py-1 bg-yellow-500 text-white rounded">Edit</button>
                            <button wire:click="delete({{ $client->id }})"
                                class="px-2 py-1 bg-red-600 text-white rounded">Delete</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

<div x-data x-init="() => {
        const swiper = new Swiper('.admin-client-preview', {
            loop: false,
            slidesPerView: 4,
            spaceBetween: 20,
        });
        $watch('clients', () => {
            swiper.update(); // update Swiper when clients change
        });
    }"
>
    <h2 class="text-lg font-bold mb-2">Live Client Slider Preview</h2>

    <div class="swiper admin-client-preview mb-4">
        <div class="swiper-wrapper">
            @foreach($clients as $client)
                <div class="swiper-slide flex justify-center items-center p-2 border rounded bg-gray-50">
                    @if($client->logo)
                        <img src="{{ $client->logo_url }}" alt="{{ $client->name }}" class="h-16 object-contain">
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</div>


    <!-- Flux Modal -->
    <x-flux::modal wire:model="showModal">
        <x-slot name="title">{{ $isEditing ? 'Edit Client' : 'Add Client' }}</x-slot>

        <x-slot name="content">
            <div class="space-y-4">
                <div>
                    <label>Name</label>
                    <input wire:model="name" type="text" class="w-full border rounded p-2">
                </div>
                <div>
                    <label>Email</label>
                    <input wire:model="email" type="email" class="w-full border rounded p-2">
                </div>
                <div>
                    <label>Phone</label>
                    <input wire:model="phone" type="text" class="w-full border rounded p-2">
                </div>
                <div>
                    <label>Logo</label>
                    <input wire:model="logo" type="file" class="w-full border rounded p-2">
                    @if ($logo)
                        <img src="{{ $logo->temporaryUrl() }}" class="h-24 mt-2 rounded">
                    @endif
                </div>
                <div>
                    <label>Order</label>
                    <input wire:model="order" type="number" class="w-full border rounded p-2">
                </div>
            </div>
        </x-slot>

        <x-slot name="footer">
            <button wire:click="$set('showModal', false)" class="px-4 py-2 bg-gray-300 rounded">Cancel</button>
            <button wire:click="save" class="px-4 py-2 bg-blue-600 text-white rounded">Save</button>
        </x-slot>
    </x-flux::modal>
</div>
