<!-- resources/views/livewire/admin/stats-section-manager.blade.php -->
<div>
    <!-- Flash Notification -->
    @if (session()->has('message'))
        <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 3500)" x-show="show"
            x-transition:enter="transform ease-out duration-300 transition"
            x-transition:enter-start="translate-x-full opacity-0" x-transition:enter-end="translate-x-0 opacity-100"
            x-transition:leave="transform ease-in duration-200 transition"
            x-transition:leave-start="translate-x-0 opacity-100" x-transition:leave-end="translate-x-full opacity-0"
            class="fixed top-5 right-5 z-50 flex items-start p-4 rounded-lg shadow-lg bg-green-50 border border-green-200 max-w-sm">
            <div class="flex-shrink-0 mr-3">
                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" stroke-width="2"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
            </div>
            <div class="flex-1 text-green-800 font-medium text-sm">
                {{ session('message') }}
            </div>
            <button @click="show = false" class="ml-3 text-green-600 hover:text-green-800 focus:outline-none">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd"
                        d="M10 8.586l4.95-4.95 1.414 1.414L11.414 10l4.95 4.95-1.414 1.414L10 11.414l-4.95 4.95-1.414-1.414L8.586 10l-4.95-4.95 1.414-1.414L10 8.586z"
                        clip-rule="evenodd" />
                </svg>
            </button>
        </div>
    @endif

    <div class="flex items-center justify-between mb-4">
        <h2 class="text-lg font-semibold">Stats Sections</h2>
        <flux:button wire:click="showCreateModal" variant="primary">Add New</flux:button>
    </div>

    <div class="bg-white dark:bg-zinc-900 rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Badge</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Stats</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($statsSections as $stats)
                    <tr>
                        <td class="px-6 py-4">{{ $stats->badge_text ?? '-' }}</td>
                        <td class="px-6 py-4">
                            1️⃣ {{ $stats->stat1_number }} {{ $stats->stat1_label }} <br>
                            2️⃣ {{ $stats->stat2_number }} {{ $stats->stat2_label }} <br>
                            3️⃣ {{ $stats->stat3_number }} {{ $stats->stat3_label }} <br>
                            4️⃣ {{ $stats->stat4_number }} {{ $stats->stat4_label }} <br>
                        </td>
                        <td class="px-6 py-4 space-x-2">
                            <flux:button wire:click="showEditModal({{ $stats->id }})" size="sm"
                                variant="ghost">
                                Edit</flux:button>
                            <flux:button wire:click="showDeleteModal({{ $stats->id }})" size="sm"
                                variant="danger">Delete</flux:button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-6 py-4 text-center text-gray-500">No stats sections found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Modal -->
    <flux:modal wire:model="showModal" class="max-w-4xl p-6">
        <div class="mb-4">
            <flux:heading size="xl" level="1">
                {{ $modalType === 'edit' ? 'Edit Stats Section' : ($modalType === 'create' ? 'Add Stats Section' : 'Delete Stats Section') }}
            </flux:heading>
        </div>

        <div class="space-y-6 mb-4">
            @if ($modalType === 'delete')
                <p>Are you sure you want to delete this stats section?</p>
            @else
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <flux:input label="Badge Text" wire:model.defer="badge_text" />
                    </div>
                    <div>
                        <flux:checkbox type="checkbox" label="Active" wire:model.defer="is_active" />
                    </div>
                    <div>
                        <flux:input type="text" label="Stat 1 Number" wire:model.defer="stat1_number" />
                    </div>
                    <div>
                        <flux:input label="Stat 1 Label" wire:model.defer="stat1_label" />
                    </div>

                    <div>
                        <flux:input type="text" label="Stat 2 Number" wire:model.defer="stat2_number" />
                    </div>
                    <div>
                        <flux:input label="Stat 2 Label" wire:model.defer="stat2_label" />
                    </div>

                    <div>
                        <flux:input type="text" label="Stat 3 Number" wire:model.defer="stat3_number" />
                    </div>
                    <div>
                        <flux:input label="Stat 3 Label" wire:model.defer="stat3_label" />
                    </div>
                    <div>
                        <flux:input type="text" label="Stat 4 Number" wire:model.defer="stat4_number" />
                    </div>
                    <div>
                        <flux:input label="Stat 4 Label" wire:model.defer="stat4_label" />
                    </div>

                </div>
            @endif
        </div>

        <div name="footer" class="mb-3">
            <flux:button wire:click="closeModal" variant="ghost">Cancel</flux:button>

            @if ($modalType === 'create')
                <flux:button wire:click="save" variant="primary">Save</flux:button>
            @endif
            @if ($modalType === 'edit')
                <flux:button wire:click="update" variant="primary">Update</flux:button>
            @endif
            @if ($modalType === 'delete')
                <flux:button wire:click="destroy" variant="danger">Delete</flux:button>
            @endif
        </div>
    </flux:modal>

</div>
