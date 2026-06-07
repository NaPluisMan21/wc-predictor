@props([
    'team',
    'flagFirst' => true,
])

<div {{ $attributes->merge(['class' => 'flex items-center gap-2 font-medium']) }}>
    @if ($flagFirst && $team)
        <span class="fi fi-{{ $team->iso_code }} overflow-hidden rounded-sm text-xl"></span>
    @endif
    {{ $team?->name ?? 'TBD' }}
    @if (! $flagFirst && $team)
        <span class="fi fi-{{ $team->iso_code }} overflow-hidden rounded-sm text-xl"></span>
    @endif
</div>
