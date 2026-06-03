<section class="w-full">
    @include('partials.settings-heading')

    <flux:heading class="sr-only">{{ __('Appearance settings') }}</flux:heading>

    <x-settings.layout :heading="__('Appearance')" :subheading=" __('Update the appearance settings for your account')">
        <flux:radio.group x-data variant="segmented" x-model="$flux.appearance">
            <flux:radio value="light" icon="sun">{{ __('Light') }}</flux:radio>
            <flux:radio value="dark" icon="moon">{{ __('Dark') }}</flux:radio>
            <flux:radio value="system" icon="computer-desktop">{{ __('System') }}</flux:radio>
        </flux:radio.group>

        <div class="mt-6 border-t border-zinc-200 pt-6 dark:border-zinc-700">
            <flux:heading class="mb-1">{{ __('Participants') }}</flux:heading>
            <flux:subheading class="mb-4">{{ __('Control which participants appear in predictions and the leaderboard') }}</flux:subheading>
            <flux:switch wire:model.live="showAiPredictions" :label="__('Show AI participants')" :description="__('See how the AIs stack up against your predictions')" />
        </div>
    </x-settings.layout>
</section>
