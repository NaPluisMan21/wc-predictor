<section>
    <flux:heading size="xl" class="mb-4">Bug reports / Feedback</flux:heading>

    <div class="overflow-x-auto rounded-lg border border-zinc-700">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-zinc-700 bg-zinc-900 text-left text-xs font-medium uppercase text-zinc-400">
                    <th class="px-4 py-3">User</th>
                    <th class="px-4 py-3">Message</th>
                    <th class="px-4 py-3">Submitted</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-800">
                @forelse ($this->feedback as $item)
                    <tr wire:key="feedback-{{ $item->id }}" class="bg-zinc-800/50">
                        <td class="whitespace-nowrap px-4 py-3"><x-user-label :user="$item->user" /></td>
                        <td class="px-4 py-3 text-zinc-300">{{ $item->message }}</td>
                        <td class="whitespace-nowrap px-4 py-3 text-zinc-400">{{ $item->created_at->format('j M Y') }}</td>
                        <td class="px-4 py-3">
                            <div class="flex justify-end">
                                <flux:button size="sm" icon="check" wire:click="handle({{ $item->id }})" />
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-6 text-center text-zinc-500">No open feedback.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
