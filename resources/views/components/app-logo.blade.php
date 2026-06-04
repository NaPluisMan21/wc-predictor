@props([
    'sidebar' => false,
])

@if($sidebar)
    <flux:sidebar.brand name="World Cup Predictor" {{ $attributes }}>
        <x-slot name="logo">
            <div class="flex aspect-square size-8 items-center justify-center overflow-hidden">
                <img src="/favicon.svg" alt="World Cup Predictor" class="size-6 object-contain">
            </div>
        </x-slot>
    </flux:sidebar.brand>
@else
    <flux:brand name="World Cup Predictor" {{ $attributes }}>
        <x-slot name="logo">
            <div class="flex aspect-square size-8 items-center justify-center overflow-hidden">
                <img src="/favicon.svg" alt="World Cup Predictor" class="size-6 object-contain">
            </div>
        </x-slot>
    </flux:brand>
@endif
