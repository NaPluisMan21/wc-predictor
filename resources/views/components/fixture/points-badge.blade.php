@props([
    'points' => null,
    'suffix' => '',
])

@if ($points !== null)
    <flux:badge size="sm" variant="{{ $points > 0 ? 'solid' : 'outline' }}">{{ $points }}{{ $suffix }}</flux:badge>
@else
    <span class="text-zinc-400">—</span>
@endif
