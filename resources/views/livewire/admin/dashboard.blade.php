<div class="flex min-h-full flex-col gap-8">
    <div class="mx-auto flex w-full max-w-4xl flex-col gap-8 px-1">
        <nav class="flex gap-1 border-b border-zinc-700">
            @foreach (['overview' => __('Overview'), 'fixtures' => __('Fixtures'), 'questions' => __('Questions')] as $key => $label)
                <button
                    type="button"
                    wire:click="$set('tab', '{{ $key }}')"
                    @class([
                        '-mb-px cursor-pointer border-b-2 px-4 py-2 text-sm font-medium transition',
                        'border-white text-white' => $tab === $key,
                        'border-transparent text-zinc-400 hover:text-zinc-200' => $tab !== $key,
                    ])
                >
                    {{ $label }}
                </button>
            @endforeach
        </nav>

        @if ($tab === 'overview')
            <livewire:admin.match-scores />
            <livewire:admin.pending-approvals />
            <livewire:admin.feedback />
        @endif

        @if ($tab === 'fixtures')
            <livewire:admin.match-teams />
        @endif

        @if ($tab === 'questions')
            <livewire:admin.questions />
        @endif
    </div>

    @if ($tab === 'fixtures')
        <div class="sticky bottom-0 mt-auto -mx-6 -mb-6 border-t border-zinc-700 bg-zinc-900/90 px-6 py-3 backdrop-blur lg:-mx-8 lg:-mb-8 lg:px-8">
            <div class="mx-auto flex max-w-4xl justify-end px-1">
                <flux:button variant="primary" wire:click="$dispatchTo('admin.match-teams', 'save-teams')" class="cursor-pointer">{{ __('Save teams') }}</flux:button>
            </div>
        </div>
    @endif
</div>
