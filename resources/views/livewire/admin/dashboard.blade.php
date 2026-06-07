<div class="mx-auto flex max-w-4xl flex-col gap-8 px-1">
    <nav class="flex gap-1 border-b border-zinc-700">
        @foreach (['overview' => __('Overview'), 'questions' => __('Questions')] as $key => $label)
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

    @if ($tab === 'questions')
        <livewire:admin.questions />
    @endif
</div>
