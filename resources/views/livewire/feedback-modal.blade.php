<div>
    <flux:modal name="feedback" class="md:w-[500px]">
        <form wire:submit="submit" class="space-y-6">
            <flux:heading size="lg">{{ __('Bug report / feedback') }}</flux:heading>

            <flux:textarea
                wire:model="message"
                :label="__('Message')"
                :placeholder="__('Describe the bug or share your feedback...')"
                rows="5"
            />

            <div class="flex justify-end">
                <flux:button type="submit" variant="primary">{{ __('Send') }}</flux:button>
            </div>
        </form>
    </flux:modal>
</div>
