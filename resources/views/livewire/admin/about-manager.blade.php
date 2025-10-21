<div>

    <div class="relative mb-6 w-full">
        <flux:heading size="xl" level="1">{{ __('About Section') }}</flux:heading>
        <flux:subheading size="lg" class="mb-6">{{ __('Manage your about sections') }}
        </flux:subheading>
        <flux:button wire:click="openCreateModal" variant="primary" class="flex">+ Add About Section</flux:button>

        <flux:separator variant="subtle" />
    </div>

    <table class="w-full text-left border">
        <thead>
            <tr class="bg-gray-100">
                <th class="p-2">Title</th>
                <th class="p-2">Subtitle</th>
                <th class="p-2">Image</th>
                <th class="p-2">Feature</th>
                <th class="p-2">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($aboutSections as $about)
                <tr>
                    <td class="p-2">{{ $about->title }}</td>
                    <td class="p-2">{{ $about->subtitle }}</td>
                    <td class="p-2">
                        @if ($about->image)
                            <img src="{{ asset('storage/' . $about->image) }}" class="h-12 w-12 object-cover rounded">
                        @endif
                    </td>
                    <td class="p-2">
                        @if ($about->features)
                            <ul>
                                @foreach ($about->features as $feature)
                                    <li class="mb-2">
                                        <strong>{{ $feature['title'] }}</strong>: {{ $feature['description'] }}
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            No features available.
                        @endif
                    </td>
                    <td class="p-2 space-x-2">
                        <flux:button wire:click="openEditModal({{ $about->id }})" variant="primary" icon="pencil"
                            color="teal"></flux:button>
                        <flux:button wire:click="delete({{ $about->id }})" variant="danger" icon="trash">
                        </flux:button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Flux Modal -->
    <flux:modal wire:model="showModal">
        <flux:heading size="xl" level="1" name="title" class="mb-3">
            {{ $isEditing ? 'Edit About Section' : 'Create About Section' }}
        </flux:heading>

        <div name="content">
            <div class="space-y-4">
                <div>
                    <label>Title</label>
                    <input wire:model="title" type="text" class="w-full border rounded p-2">
                    @error('title')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label>Subtitle</label>
                    <input wire:model="subtitle" type="text" class="w-full border rounded p-2">
                </div>

                <div>
                    <label>Description</label>
                    <textarea wire:model="description" class="w-full border rounded p-2"></textarea>
                </div>

                <div>
                    <label>Image</label>
                    <input wire:model="image" type="file" class="w-full border rounded p-2">
                    @if ($image)
                        <img src="{{ $image->temporaryUrl() }}" class="h-24 mt-2 rounded">
                    @endif
                </div>

                <div>
                    <label>Features</label>
                    @foreach ($features as $index => $feature)
                        <div class="flex space-x-2 mb-2">
                            <input wire:model="features.{{ $index }}.icon" placeholder="Icon class"
                                class="border rounded p-1 w-1/4">
                            <input wire:model="features.{{ $index }}.title" placeholder="Title"
                                class="border rounded p-1 w-1/4">
                            <input wire:model="features.{{ $index }}.description" placeholder="Description"
                                class="border rounded p-1 w-1/2">
                            <flux:button wire:click="removeFeature({{ $index }})" type="button"
                                variant="danger" color="danger">X</flux:button>
                        </div>
                    @endforeach
                    <flux:button wire:click="addFeature" type="button" variant="primary" color="teal"
                        icon="plus-circle">
                        Add Feature</flux:button>
                </div>
            </div>
        </div>

        <div name="footer" class="mt-5">
            <flux:button wire:click="$set('showModal', false)" variant="filled" icon="x-circle">Cancel
            </flux:button>
            <flux:button wire:click="save" variant="primary" icon="plus-circle">Save</flux:button>
        </div>
    </flux:modal>
</div>
