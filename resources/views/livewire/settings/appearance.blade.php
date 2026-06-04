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
            <flux:field variant="inline">
                <flux:label class="flex items-center gap-1.5">
                    {{ __('Show AI players') }}
                    <flux:icon.sparkles class="ai-sparkle size-3.5 text-purple-400" />
                </flux:label>
                <flux:description>{{ __('See how the AIs stack up against your predictions') }}</flux:description>
                <flux:switch wire:model.live="showAiPredictions" />
            </flux:field>
        </div>
    </x-settings.layout>
</section>
