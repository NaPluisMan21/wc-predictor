<div class="flex flex-col gap-8">
    @forelse ($this->stages as $stage)
        <x-predictions.results-stage :stage="$stage" :predictions="$this->predictionsByFixture" />
    @empty
        <flux:text class="py-12 text-center text-zinc-400">{{ __('No matches have kicked off yet.') }}</flux:text>
    @endforelse
</div>
