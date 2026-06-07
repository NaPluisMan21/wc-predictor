<flux:modal name="rules-scoring" class="md:w-[680px]">
    <div class="space-y-4" x-data="{ tab: 'points' }">
        <div>
            <flux:heading size="lg">Rules & Prizes</flux:heading>
        </div>

        <nav class="flex gap-1 border-b border-zinc-700">
            <button
                type="button"
                @click="tab = 'points'"
                :class="tab === 'points' ? '-mb-px border-b-2 border-white text-white' : 'border-b-2 border-transparent text-zinc-400 hover:text-zinc-200'"
                class="cursor-pointer px-4 py-2 text-sm font-medium transition"
            >Rules</button>
            <button
                type="button"
                @click="tab = 'prize'"
                :class="tab === 'prize' ? '-mb-px border-b-2 border-white text-white' : 'border-b-2 border-transparent text-zinc-400 hover:text-zinc-200'"
                class="cursor-pointer px-4 py-2 text-sm font-medium transition"
            >Prizes</button>
        </nav>

        <div x-show="tab === 'points'" class="space-y-4">
            <div class="space-y-2">
                <flux:heading size="sm">Tournament Questions</flux:heading>
                <flux:text>Answer a set of questions for bonus points. Each question has its own point value.</flux:text>
            </div>

            <div class="space-y-2">
                <flux:heading size="sm">Match Predictions</flux:heading>
                <flux:text class="text-sm">Predict the score for every match.<br>Scores count the result after extra time (120 minutes), but not penalty shootouts.</flux:text>
                <flux:table>
                    <flux:table.columns>
                        <flux:table.column>Result</flux:table.column>
                        <flux:table.column align="end">Points*</flux:table.column>
                    </flux:table.columns>
                    <flux:table.rows>
                        <flux:table.row>
                            <flux:table.cell>
                                <div>Exact score</div>
                                <div class="text-xs text-zinc-400 dark:text-zinc-500">Predict 3–1, result 3–1</div>
                            </flux:table.cell>
                            <flux:table.cell class="text-right font-semibold">10</flux:table.cell>
                        </flux:table.row>
                        <flux:table.row>
                            <flux:table.cell>
                                <div>Correct draw</div>
                                <div class="text-xs text-zinc-400 dark:text-zinc-500">Predict 1–1, result 0–0</div>
                            </flux:table.cell>
                            <flux:table.cell class="text-right font-semibold">7</flux:table.cell>
                        </flux:table.row>
                        <flux:table.row>
                            <flux:table.cell>
                                <div>Correct result + one score right</div>
                                <div class="text-xs text-zinc-400 dark:text-zinc-500">Predict 3–1, result 2–1 (away score matches)</div>
                            </flux:table.cell>
                            <flux:table.cell class="text-right font-semibold">7</flux:table.cell>
                        </flux:table.row>
                        <flux:table.row>
                            <flux:table.cell>
                                <div>Correct result, scores wrong</div>
                                <div class="text-xs text-zinc-400 dark:text-zinc-500">Predict 3–1, result 1–0</div>
                            </flux:table.cell>
                            <flux:table.cell class="text-right font-semibold">5</flux:table.cell>
                        </flux:table.row>
                        <flux:table.row>
                            <flux:table.cell>
                                <div>Wrong result, one score right</div>
                                <div class="text-xs text-zinc-400 dark:text-zinc-500">Predict 3–1, result 0–1 (away score matches)</div>
                            </flux:table.cell>
                            <flux:table.cell class="text-right font-semibold">2</flux:table.cell>
                        </flux:table.row>
                        <flux:table.row>
                            <flux:table.cell>
                                <div>Wrong</div>
                                <div class="text-xs text-zinc-400 dark:text-zinc-500">Predict 3–1, result 0–0</div>
                            </flux:table.cell>
                            <flux:table.cell class="text-right font-semibold">0</flux:table.cell>
                        </flux:table.row>
                    </flux:table.rows>
                </flux:table>
                <flux:text class="text-xs italic">* Points are doubled for all knockout stage matches</flux:text>
            </div>
        </div>

        <div x-show="tab === 'prize'">
            <flux:table>
                <flux:table.columns>
                    <flux:table.column>Place</flux:table.column>
                    <flux:table.column align="end">Prize</flux:table.column>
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
