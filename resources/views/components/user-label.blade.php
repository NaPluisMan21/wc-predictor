@props(['user'])

<div class="flex min-w-0 items-center gap-1.5">
    <span class="truncate">{{ $user->username }}</span>
    @if ($user->is_ai)
        <flux:icon.sparkles class="ai-sparkle size-3.5 text-purple-400" />
    @endif
    @if ($user->id === auth()->id())
        <flux:icon.star variant="solid" class="size-3.5 text-yellow-400" />
    @endif
</div>
