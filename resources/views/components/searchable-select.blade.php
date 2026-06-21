@props([
    'options' => [],
    'selectedId' => '',
    'wireModel' => '',
    'placeholder' => 'Select…',
    'searchPlaceholder' => 'Type to search…',
    'minChars' => 0,
    'clearable' => false,
])

<div
    wire:ignore
    x-data="{
        search: '',
        open: false,
        above: false,
        selected: null,
        options: @js($options),
        wireModel: @js($wireModel),
        minChars: @js($minChars),
        init() {
            const id = @js($selectedId);
            if (id !== '' && id !== null && id !== undefined) {
                this.selected = this.options.find(o => String(o.id) === String(id)) ?? null;
            }
            this.$watch('open', val => {
                if (val) {
                    const rect = this.$el.getBoundingClientRect();
                    this.above = (rect.bottom + 290) > window.innerHeight;
                    this.$nextTick(() => this.$refs.searchInput?.focus());
                }
            });
        },
        get filtered() {
            if (this.search.length < this.minChars) return null;
            const q = this.search.toLowerCase();
            return this.options.filter(o => o.label.toLowerCase().includes(q));
        },
        select(option) {
            this.selected = option;
            this.search = '';
            this.open = false;
            $wire.set(this.wireModel, option.id);
        },
        clear() {
            this.selected = null;
            this.search = '';
            this.open = false;
            $wire.set(this.wireModel, null);
        },
    }"
    x-on:click.outside="open = false; search = ''"
    class="relative"
>
    <button
        type="button"
        x-on:click="open = !open"
        class="flex h-10 w-full items-center justify-between rounded-lg border border-white/10 bg-white/10 px-3 py-2 text-left text-sm shadow-xs"
        :class="selected ? 'text-zinc-300' : 'text-zinc-400'"
    >
        <span class="truncate" x-text="selected ? selected.label : @js($placeholder)"></span>
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="ms-2 size-4 shrink-0 text-zinc-400">
            <path fill-rule="evenodd" d="M4.22 6.22a.75.75 0 0 1 1.06 0L8 8.94l2.72-2.72a.75.75 0 1 1 1.06 1.06l-3.25 3.25a.75.75 0 0 1-1.06 0L4.22 7.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" />
        </svg>
    </button>

    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-75"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-75"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        :class="above ? 'bottom-full mb-1' : 'top-full mt-1'"
        class="absolute z-50 w-full min-w-48 rounded-lg border border-white/10 bg-zinc-800 shadow-xl"
        style="display: none"
    >
        <div class="p-2">
            <input
                type="text"
                x-model="search"
                x-ref="searchInput"
                placeholder="{{ $searchPlaceholder }}"
                x-on:keydown.escape="open = false; search = ''"
                class="w-full rounded-md border border-white/10 bg-white/5 px-3 py-1.5 text-sm text-zinc-200 outline-none placeholder:text-zinc-500 focus:border-white/20 focus:ring-0"
            />
        </div>

        <ul class="max-h-56 overflow-y-auto pb-1">
            @if ($clearable)
                <li
                    x-on:click="clear()"
                    :class="selected === null ? 'bg-white/10 text-white' : 'text-zinc-400 hover:bg-white/5'"
                    class="cursor-pointer px-3 py-2 text-sm italic select-none"
                >{{ __('— TBD —') }}</li>
            @endif

            <li
                x-show="filtered === null && minChars > 0"
                class="px-3 py-2 text-sm text-zinc-500 select-none"
            >{{ $searchPlaceholder }}</li>

            <li
                x-show="filtered !== null && filtered.length === 0"
                class="px-3 py-2 text-sm text-zinc-500 select-none"
            >{{ __('No results found.') }}</li>

            <template x-for="option in (filtered ?? [])" :key="option.id">
                <li
                    x-on:click="select(option)"
                    x-text="option.label"
                    :class="selected && String(selected.id) === String(option.id) ? 'bg-white/10 text-white' : 'text-zinc-200 hover:bg-white/5'"
                    class="cursor-pointer px-3 py-2 text-sm"
                ></li>
            </template>
        </ul>
    </div>
</div>
