@props(['user'])

<div class="flex items-center gap-1.5">
    {{ $user->username }}
    @if ($user->is_ai)
        <flux:icon.sparkles class="ai-sparkle size-3.5 text-purple-400" />
    @endif
    @if ($user->id === auth()->id())
        <flux:icon.star variant="solid" class="size-3.5 text-yellow-400" />
    @endif
</div>
