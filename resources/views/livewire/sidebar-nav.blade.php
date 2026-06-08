<flux:sidebar.nav>
    <flux:sidebar.group>
        <flux:sidebar.item icon="trophy" :href="route('dashboard')" :current="request()->routeIs('dashboard')" wire:navigate>
            {{ __('Leaderboard') }}
        </flux:sidebar.item>
    </flux:sidebar.group>

    <flux:sidebar.group heading="My Picks" class="mt-4">
        <flux:sidebar.item icon="pencil-square" :href="route('predictions')" :current="request()->routeIs('predictions')" :badge="$unpredictedCount ?: null" badge:color="red" wire:navigate>
            {{ __('Predictions') }}
        </flux:sidebar.item>

        <flux:sidebar.item icon="question-mark-circle" :href="route('questions')" :current="request()->routeIs('questions')" :badge="$unansweredCount ?: null" badge:color="red" wire:navigate>
            {{ __('Questions') }}
        </flux:sidebar.item>
    </flux:sidebar.group>

    <flux:sidebar.group heading="Tournament" class="mt-4">
        <flux:sidebar.item icon="calendar-days" :href="route('fixtures')" :current="request()->routeIs('fixtures')" wire:navigate>
            {{ __('Fixtures') }}
        </flux:sidebar.item>

        <flux:sidebar.item icon="table-cells" :href="route('groups')" :current="request()->routeIs('groups')" wire:navigate>
            {{ __('Groups') }}
        </flux:sidebar.item>
    </flux:sidebar.group>
</flux:sidebar.nav>
