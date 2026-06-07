@props([
    'group',
    'prefix' => '',
])

<flux:badge size="sm" variant="outline">{{ $prefix }}{{ $group?->value }}</flux:badge>
