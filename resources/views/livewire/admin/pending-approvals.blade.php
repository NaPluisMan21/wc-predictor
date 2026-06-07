<section>
    <flux:heading size="xl" class="mb-4">Pending Approvals</flux:heading>

    <div class="overflow-x-auto rounded-lg border border-zinc-700">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-zinc-700 bg-zinc-900 text-left text-xs font-medium uppercase text-zinc-400">
                    <th class="px-4 py-3">Username</th>
                    <th class="px-4 py-3">Email</th>
                    <th class="px-4 py-3">Joined</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-800">
                @forelse ($this->pendingUsers as $user)
                    <tr wire:key="user-{{ $user->id }}" class="bg-zinc-800/50">
                        <td class="px-4 py-3"><x-user-label :user="$user" /></td>
                        <td class="px-4 py-3 text-zinc-400">{{ $user->email }}</td>
                        <td class="px-4 py-3 text-zinc-400">{{ $user->created_at->format('j M Y') }}</td>
                        <td class="px-4 py-3">
                            <div class="flex justify-end gap-2">
                                <flux:button size="sm" icon="check" wire:click="approve({{ $user->id }})" />
                                <flux:button size="sm" icon="x-mark" wire:click="reject({{ $user->id }})" />
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-6 text-center text-zinc-500">No pending approvals.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
