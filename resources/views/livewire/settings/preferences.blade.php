<section class="w-full">
    @include('partials.settings-heading')

    <flux:heading class="sr-only">{{ __('Preferences') }}</flux:heading>

    <x-settings.layout :heading="__('Preferences')" :subheading="__('Update your account preferences')">
        <flux:field variant="inline">
            <flux:label class="flex items-center gap-1.5">
                {{ __('Show AI players') }}
                <flux:icon.sparkles class="ai-sparkle size-3.5 text-purple-400" />
            </flux:label>
            <flux:description>{{ __('See how artificial intelligence stacks up against your predictions') }}</flux:description>
            <flux:switch wire:model.live="showAiPredictions" />
        </flux:field>
    </x-settings.layout>
</section>
