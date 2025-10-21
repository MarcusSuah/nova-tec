<div class="container mx-auto px-4 py-8">
    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-3xl font-bold text-gray-800">Settings Manager</h1>
            <flux:button wire:click="create" icon="plus">
                Add New Setting
            </flux:button>
        </div>

        <!-- Success Message -->
        @if (session()->has('message'))
            <div class="alert success mb-4">
                {{ session('message') }}
            </div>
        @endif

        <!-- Settings Table -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Logo
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Company Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Contact</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Social Media</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($settings as $setting)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if ($setting->logo)
                                    <img src="{{ Storage::url($setting->logo) }}" alt="Logo"
                                        class="h-12 w-12 rounded object-cover">
                                @else
                                    <div class="h-12 w-12 bg-gray-200 rounded flex items-center justify-center">
                                        <span class="text-gray-400 text-xs">No Logo</span>
                                    </div>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm font-medium text-gray-900">{{ $setting->company_name }}</div>
                                <div class="text-sm text-gray-500">{{ $setting->address }}</div>

                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900">{{ $setting->email }}</div>
                                <div class="text-sm text-gray-500">{{ $setting->phone }}</div>
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex space-x-2">
                                    @if ($setting->facebook)
                                        <a href="{{ $setting->facebook }}" target="_blank"
                                            class="text-blue-600 hover:text-blue-800">FB</a>
                                    @endif
                                    @if ($setting->instagram)
                                        <a href="{{ $setting->instagram }}" target="_blank"
                                            class="text-pink-600 hover:text-pink-800">IG</a>
                                    @endif
                                    @if ($setting->twitter)
                                        <a href="{{ $setting->twitter }}" target="_blank"
                                            class="text-sky-600 hover:text-sky-800">TW</a>
                                    @endif
                                    @if ($setting->youtube)
                                        <a href="{{ $setting->youtube }}" target="_blank"
                                            class="text-red-600 hover:text-red-800">YT</a>
                                    @endif
                                    @if ($setting->linkedin)
                                        <a href="{{ $setting->linkedin }}" target="_blank"
                                            class="text-blue-700 hover:text-blue-900">LI</a>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <flux:button wire:click="edit({{ $setting->id }})" size="sm" variant="ghost">
                                    Edit
                                </flux:button>
                                <flux:button wire:click="delete({{ $setting->id }})"
                                    wire:confirm="Are you sure you want to delete this setting?" size="sm"
                                    variant="danger">
                                    Delete
                                </flux:button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                                No settings found. Click "Add New Setting" to create one.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal -->
    <flux:modal wire:model="showModal" class="max-w-2xl">
        <form wire:submit.prevent="save">
            <flux:heading>
                {{ $isEdit ? 'Edit Setting' : 'Add New Setting' }}
            </flux:heading>

            <div>
                <div class="space-y-4">
                    <!-- Company Name -->
                    <div>
                        <flux:label>Company Name *</flux:label>
                        <flux:input wire:model="company_name" placeholder="Enter company name" />
                        @error('company_name')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Logo Upload -->
                    <div>
                        <flux:label>Logo</flux:label>
                        <input type="file" wire:model="logo" accept="image/*"
                            class="block w-full text-sm text-gray-500
                            file:mr-4 file:py-2 file:px-4
                            file:rounded file:border-0
                            file:text-sm file:font-semibold
                            file:bg-blue-50 file:text-blue-700
                            hover:file:bg-blue-100" />
                        @if ($existing_logo && !$logo)
                            <div class="mt-2">
                                <img src="{{ Storage::url($existing_logo) }}" alt="Current Logo"
                                    class="h-20 w-20 rounded object-cover">
                            </div>
                        @endif
                        @if ($logo)
                            <div class="mt-2">
                                <img src="{{ $logo->temporaryUrl() }}" alt="Preview"
                                    class="h-20 w-20 rounded object-cover">
                            </div>
                        @endif
                        @error('logo')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Contact Information -->
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <flux:label>Email</flux:label>
                            <flux:input wire:model="email" type="email" placeholder="email@company.com" />
                            @error('email')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <flux:label>Phone</flux:label>
                            <flux:input wire:model="phone" placeholder="+1234567890" />
                            @error('phone')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                    </div>
                    <div>
                        <flux:label>Address</flux:label>
                        <flux:textarea resize="vertical" wire:model="address" placeholder="enter address" />
                        @error('phone')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Social Media Links -->
                    <div class="space-y-3">
                        <h3 class="font-semibold text-gray-700">Social Media Links</h3>

                        <div>
                            <flux:label>Facebook</flux:label>
                            <flux:input wire:model="facebook" placeholder="https://facebook.com/yourpage" />
                            @error('facebook')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <flux:label>Instagram</flux:label>
                            <flux:input wire:model="instagram" placeholder="https://instagram.com/yourpage" />
                            @error('instagram')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <flux:label>Twitter</flux:label>
                            <flux:input wire:model="twitter" placeholder="https://twitter.com/yourpage" />
                            @error('twitter')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <flux:label>YouTube</flux:label>
                            <flux:input wire:model="youtube" placeholder="https://youtube.com/yourchannel" />
                            @error('youtube')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <flux:label>LinkedIn</flux:label>
                            <flux:input wire:model="linkedin"
                                placeholder="https://linkedin.com/company/yourcompany" />
                            @error('linkedin')
                                <span class="text-red-500 text-sm">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div>
                <flux:button type="button" wire:click="closeModal" variant="ghost">
                    Cancel
                </flux:button>
                <flux:button type="submit">
                    {{ $isEdit ? 'Update' : 'Create' }}
                </flux:button>
            </div>
        </form>
    </flux:modal>
</div>
