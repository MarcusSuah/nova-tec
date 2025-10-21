<div>
    <!-- ✅ Toast Notification Styled like Flux -->
    @if (session()->has('message'))
        <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 3500)" x-show="show"
            x-transition:enter="transform ease-out duration-300 transition"
            x-transition:enter-start="translate-x-full opacity-0" x-transition:enter-end="translate-x-0 opacity-100"
            x-transition:leave="transform ease-in duration-200 transition"
            x-transition:leave-start="translate-x-0 opacity-100" x-transition:leave-end="translate-x-full opacity-0"
            class="fixed top-5 right-5 z-50 flex items-start p-4 bg-white border border-green-200 rounded-lg shadow-xl dark:bg-zinc-800 dark:border-green-700 max-w-sm w-full sm:w-96">
            <!-- ✅ Success Icon -->
            <div class="flex-shrink-0 mr-3">
                <div class="flex items-center justify-center w-8 h-8 rounded-full bg-green-100 dark:bg-green-800">
                    <svg class="w-5 h-5 text-green-600 dark:text-green-300" fill="none" stroke="currentColor"
                        stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
            </div>

            <!-- ✅ Message -->
            <div class="flex-1 text-sm text-green-800 dark:text-green-200 font-medium">
                {{ session('message') }}
            </div>

            <!-- ❌ Close Button -->
            <button @click="show = false"
                class="ml-3 text-green-600 dark:text-green-300 hover:text-green-800 focus:outline-none">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd"
                        d="M10 8.586l4.95-4.95 1.414 1.414L11.414 10l4.95 4.95-1.414 1.414L10 11.414l-4.95 4.95-1.414-1.414L8.586 10l-4.95-4.95 1.414-1.414L10 8.586z"
                        clip-rule="evenodd" />
                </svg>
            </button>
        </div>
    @endif

    <!-- ✅ Page Header -->
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-lg font-semibold">Hero Sections</h2>
        <flux:button wire:click="showCreateModal" variant="primary">Add New</flux:button>
    </div>

    <!-- ✅ Table -->
    <div class="bg-white dark:bg-zinc-900 rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-zinc-700">
            <thead class="bg-gray-50 dark:bg-zinc-800">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Background</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Title
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Badge
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions
                    </th>
                </tr>
            </thead>
            <tbody class="bg-white dark:bg-zinc-900 divide-y divide-gray-200 dark:divide-zinc-700">
                @forelse($heroSections as $hero)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if ($hero->background_image)
                                <img src="{{ Storage::url($hero->background_image) }}"
                                    class="h-12 w-24 object-cover rounded shadow-sm">
                            @else
                                <span class="text-gray-400 text-sm">No Image</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">{{ $hero->title }}</td>
                        <td class="px-6 py-4">{{ $hero->badge_text ?? '-' }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                            <flux:button wire:click="showEditModal({{ $hero->id }})" size="sm" variant="ghost">
                                Edit</flux:button>
                            <flux:button wire:click="showDeleteModal({{ $hero->id }})" size="sm"
                                variant="danger">Delete</flux:button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-4 text-center text-gray-500">
                            No hero sections found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <flux:modal wire:model="showModal" class="max-w-2xl">
        <form wire:submit.prevent="{{ $modalType === 'edit' ? 'update' : 'save' }}">
            <div class="mb-3">
                <flux:heading size="xl" level="1">
                    {{ $modalType === 'edit' ? 'Edit Hero Section' : 'Add New Hero Section' }}
                </flux:heading>
            </div>

            <div class="space-y-4">
                <flux:input label="Badge Text" wire:model.defer="badge_text" />
                @error('badge_text')
                    <p class="text-red-500 text-sm">{{ $message }}</p>
                @enderror

                <flux:input label="Title" wire:model.defer="title" required />
                @error('title')
                    <p class="text-red-500 text-sm">{{ $message }}</p>
                @enderror

                <flux:textarea label="Description" wire:model.defer="description" rows="3" />
                @error('description')
                    <p class="text-red-500 text-sm">{{ $message }}</p>
                @enderror

                <div>
                    <flux:input type="file" label="Background Image" wire:model="new_background_image" />
                    @error('new_background_image')
                        <p class="text-red-500 text-sm">{{ $message }}</p>
                    @enderror

                    @if ($background_image)
                        <img src="{{ Storage::url($background_image) }}" class="h-24 rounded mb-2 shadow">
                    @endif

                    @if ($new_background_image)
                        <img src="{{ $new_background_image->temporaryUrl() }}" class="h-24 rounded mb-2 shadow-lg">
                    @endif
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <flux:input label="Primary Button Text" wire:model.defer="primary_button_text" />
                        @error('primary_button_text')
                            <p class="text-red-500 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <flux:input label="Primary Button Link" wire:model.defer="primary_button_link" />
                        @error('primary_button_link')
                            <p class="text-red-500 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <flux:input label="Secondary Button Text" wire:model.defer="secondary_button_text" />
                        @error('secondary_button_text')
                            <p class="text-red-500 text-sm">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <flux:input label="Secondary Button Link" wire:model.defer="secondary_button_link" />
                        @error('secondary_button_link')
                            <p class="text-red-500 text-sm">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="mt-4">
                <flux:button type="button" wire:click="closeModal" variant="ghost">Cancel</flux:button>
                <flux:button type="submit">
                    {{ $modalType === 'edit' ? 'Update' : 'Create' }}
                </flux:button>
            </div>
        </form>
    </flux:modal>


</div>
