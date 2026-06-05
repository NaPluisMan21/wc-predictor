<flux:modal name="rules-scoring" class="md:w-[680px]">
    <div class="space-y-6">
        <div>
            <flux:heading size="lg">Rules & Scoring</flux:heading>
            <flux:text class="mt-1">How points are awarded throughout the tournament.</flux:text>
        </div>

        <div class="space-y-2">
            <flux:heading size="sm">Tournament Questions</flux:heading>
            <flux:text>Answer a set of questions for bonus points. Each question has its own point value.</flux:text>
        </div>

        <div class="space-y-2">
            <flux:heading size="sm">Match Predictions</flux:heading>
            <flux:table>
                <flux:table.columns>
                    <flux:table.column>Result</flux:table.column>
                    <flux:table.column align="end">Points</flux:table.column>
                </flux:table.columns>
                <flux:table.rows>
                    <flux:table.row>
                        <flux:table.cell>Exact score</flux:table.cell>
                        <flux:table.cell class="text-right font-semibold">3</flux:table.cell>
                    </flux:table.row>
                    <flux:table.row>
                        <flux:table.cell>Correct outcome (win / draw)</flux:table.cell>
                        <flux:table.cell class="text-right font-semibold">1</flux:table.cell>
                    </flux:table.row>
                    <flux:table.row>
                        <flux:table.cell>Wrong</flux:table.cell>
                        <flux:table.cell class="text-right font-semibold">0</flux:table.cell>
                    </flux:table.row>
                </flux:table.rows>
            </flux:table>
        </div>

        <flux:separator />

        <div class="space-y-2">
            <flux:heading size="sm">Prize</flux:heading>
            <flux:table>
                <flux:table.columns>
                    <flux:table.column>Place</flux:table.column>
                    <flux:table.column align="end">Share</flux:table.column>
                </flux:table.columns>
                <flux:table.rows>
                    @foreach (config('predictor.prize_pool.places') as $place)
                        <flux:table.row>
                            <flux:table.cell>
                                <div class="flex items-center gap-2">
                                    {{ $place['label'] }}
                                    @if($place['icon'] ?? false)
                                        <flux:icon name="trophy" variant="solid" :class="'size-4 '.($place['icon_class'] ?? '')" />
                                    @endif
                                </div>
                            </flux:table.cell>
                            <flux:table.cell class="text-right font-semibold">
                                {{ config('predictor.prize_pool.revealed') ? $place['percentage'].'%' : '??' }}
                            </flux:table.cell>
                        </flux:table.row>
                    @endforeach
                </flux:table.rows>
            </flux:table>
        </div>
    </div>
</flux:modal>
