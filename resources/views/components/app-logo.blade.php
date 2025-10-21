<div class="flex aspect-square size-8 items-center justify-center rounded-md bg-accent-content text-accent-foreground">
    @foreach ($settings as $setting)
        @if ($setting->logo)
            <img src="{{ Storage::url($setting->logo) }}" alt="logo"
                class="w-full h-full object-contain fill-current text-white dark:text-black rounded-md" />
        @else
            <div class="h-12 w-12 bg-gray-200 rounded flex items-center justify-center">
                <span class="text-gray-400 text-xs">No Logo</span>
            </div>
        @endif
    @endforeach

</div>
<div class="ms-1 grid flex-1 text-start text-sm">
    <span class="mb-0.5 truncate leading-tight font-semibold">{{ $setting->company_name }}</span>
</div>
