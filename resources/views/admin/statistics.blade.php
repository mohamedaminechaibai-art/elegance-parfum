@extends('admin.layout')

@section('title', 'Statistics')

@section('content')
    @php
        $maxMonth = max(0.01, (float) $months->max('total'));
        $maxPeriod = max(0.01, (float) $periods->max('total'));

        $typeName = fn (?string $version) => match ($version) {
            'him' => 'Pour Homme',
            'her' => 'Pour Femme',
            default => '—',
        };

        // Put both product lists in one table.
        $productNames = $yearProducts->pluck('name')
            ->merge($monthProducts->pluck('name'))
            ->unique()
            ->values();

        $money = fn ($value) => '$'.number_format((float) $value, 2);
    @endphp

    <div class="mb-10">
        <p class="mb-2 text-[10px] uppercase tracking-[0.3em] text-black/40">Statistics</p>
        <h1 class="font-display text-4xl font-light">Done orders only</h1>
        <p class="mt-3 max-w-[60ch] text-sm leading-relaxed text-black/55">
            These numbers count only the orders that the client received. Orders that wait, that are cancelled, or
            that are still on the road are not here.
        </p>
    </div>

    {{-- Two periods --}}
    <section class="mb-10 grid gap-4 lg:grid-cols-2">
        @foreach ([
            ['title' => 'Last 12 months', 'range' => $yearLabel, 'data' => $year],
            ['title' => 'Last 30 days', 'range' => $monthLabel, 'data' => $month],
        ] as $card)
            <div class="rounded-sm border border-black/10 bg-white p-5">
                <div class="mb-5 flex items-end justify-between gap-4">
                    <h2 class="text-[10px] uppercase tracking-[0.28em] text-black/50">{{ $card['title'] }}</h2>
                    <p class="text-[10px] uppercase tracking-[0.15em] text-black/35">{{ $card['range'] }}</p>
                </div>

                <dl class="grid grid-cols-2 gap-4 text-sm">
                    <div class="rounded-sm bg-black/[0.03] p-3">
                        <dt class="text-[9px] uppercase tracking-[0.22em] text-black/40">Done orders</dt>
                        <dd class="mt-1 font-display text-2xl">{{ $card['data']['orders'] }}</dd>
                    </div>
                    <div class="rounded-sm bg-black/[0.03] p-3">
                        <dt class="text-[9px] uppercase tracking-[0.22em] text-black/40">Bottles sold</dt>
                        <dd class="mt-1 font-display text-2xl">{{ $card['data']['bottles'] }}</dd>
                    </div>
                    <div class="rounded-sm bg-black/[0.03] p-3">
                        <dt class="text-[9px] uppercase tracking-[0.22em] text-black/40">Money of the products</dt>
                        <dd class="mt-1 text-lg">{{ $money($card['data']['products_money']) }}</dd>
                    </div>
                    <div class="rounded-sm bg-black/[0.03] p-3">
                        <dt class="text-[9px] uppercase tracking-[0.22em] text-black/40">Money of the delivery</dt>
                        <dd class="mt-1 text-lg">{{ $money($card['data']['delivery_money']) }}</dd>
                    </div>
                    <div class="rounded-sm border border-black/10 p-3">
                        <dt class="text-[9px] uppercase tracking-[0.22em] text-black/40">Total money</dt>
                        <dd class="mt-1 font-display text-2xl">{{ $money($card['data']['total']) }}</dd>
                    </div>
                    <div class="rounded-sm bg-black/[0.03] p-3">
                        <dt class="text-[9px] uppercase tracking-[0.22em] text-black/40">Average order</dt>
                        <dd class="mt-1 text-lg">{{ $money($card['data']['average']) }}</dd>
                    </div>
                </dl>

                <div class="mt-4 grid grid-cols-2 gap-4 border-t border-black/10 pt-4 text-sm">
                    <p class="flex items-baseline justify-between gap-3">
                        <span class="text-[9px] uppercase tracking-[0.22em] text-black/40">Pour Homme</span>
                        <span class="font-display text-lg">{{ $card['data']['men'] }} bottle{{ $card['data']['men'] === 1 ? '' : 's' }}</span>
                    </p>
                    <p class="flex items-baseline justify-between gap-3">
                        <span class="text-[9px] uppercase tracking-[0.22em] text-black/40">Pour Femme</span>
                        <span class="font-display text-lg">{{ $card['data']['women'] }} bottle{{ $card['data']['women'] === 1 ? '' : 's' }}</span>
                    </p>
                </div>
            </div>
        @endforeach
    </section>

    {{-- Month by month --}}
    <section class="mb-10">
        <div class="mb-4 flex items-end justify-between gap-4">
            <h2 class="text-[10px] uppercase tracking-[0.3em] text-black/45">Money month by month</h2>
            <p class="text-[10px] uppercase tracking-[0.2em] text-black/35">Done orders · last 12 months</p>
        </div>

        <div class="rounded-sm border border-black/10 bg-white p-5">
            <div class="flex h-56 items-end gap-2 sm:gap-3">
                @foreach ($months as $bar)
                    @php
                        $height = $bar['total'] > 0 ? max(4, round($bar['total'] / $maxMonth * 100)) : 0;
                    @endphp

                    <div class="group flex flex-1 flex-col items-center justify-end gap-2">
                        <span class="text-[9px] tracking-[0.05em] text-black/45">
                            {{ $bar['total'] > 0 ? '$'.number_format($bar['total'], 0) : '' }}
                        </span>
                        <div class="w-full rounded-t-sm bg-[#c9a7a0] transition-colors group-hover:bg-[#b48f88]"
                             style="height: {{ $height }}%" title="{{ $bar['label'] }}: {{ $money($bar['total']) }} · {{ $bar['orders'] }} orders"></div>
                    </div>
                @endforeach
            </div>

            <div class="mt-3 flex gap-2 border-t border-black/10 pt-2 sm:gap-3">
                @foreach ($months as $bar)
                    <p class="flex-1 text-center text-[9px] uppercase tracking-[0.08em] text-black/40">{{ explode(' ', $bar['label'])[0] }}</p>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Bottles sold, perfume by perfume --}}
    <section class="mb-10">
        <div class="mb-4 flex items-end justify-between gap-4">
            <h2 class="text-[10px] uppercase tracking-[0.3em] text-black/45">Bottles sold</h2>
            <p class="text-[10px] uppercase tracking-[0.2em] text-black/35">Done orders only</p>
        </div>

        <div class="mb-4 grid gap-4 sm:grid-cols-2">
            <div class="rounded-sm border border-black/10 bg-white p-5">
                <p class="text-[9px] uppercase tracking-[0.24em] text-black/40">Pour Homme · 12 months</p>
                <p class="mt-2 font-display text-3xl">{{ $year['men'] }} <span class="text-sm uppercase tracking-[0.2em] text-black/40">bottles</span></p>
                <p class="mt-1 text-[11px] uppercase tracking-[0.18em] text-black/40">Last 30 days: {{ $month['men'] }}</p>
            </div>
            <div class="rounded-sm border border-black/10 bg-white p-5">
                <p class="text-[9px] uppercase tracking-[0.24em] text-black/40">Pour Femme · 12 months</p>
                <p class="mt-2 font-display text-3xl">{{ $year['women'] }} <span class="text-sm uppercase tracking-[0.2em] text-black/40">bottles</span></p>
                <p class="mt-1 text-[11px] uppercase tracking-[0.18em] text-black/40">Last 30 days: {{ $month['women'] }}</p>
            </div>
        </div>

        @if ($productNames->isEmpty())
            <p class="rounded-sm border border-black/10 bg-white p-6 text-sm text-black/50">
                No done order yet. The statistics start when you click "Client received · Done".
            </p>
        @else
            <div class="overflow-x-auto rounded-sm border border-black/10 bg-white">
                <table class="w-full min-w-[760px] text-left text-sm">
                    <thead class="border-b border-black/10 text-[10px] uppercase tracking-[0.2em] text-black/40">
                        <tr>
                            <th class="px-4 py-3">Perfume</th>
                            <th class="px-4 py-3">Type</th>
                            <th class="px-4 py-3 text-right">Bottles · 12 months</th>
                            <th class="px-4 py-3 text-right">Money · 12 months</th>
                            <th class="px-4 py-3 text-right">Bottles · 30 days</th>
                            <th class="px-4 py-3 text-right">Money · 30 days</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($productNames as $name)
                            @php
                                $yearRow = $yearProducts->firstWhere('name', $name);
                                $monthRow = $monthProducts->firstWhere('name', $name);
                            @endphp

                            <tr class="border-b border-black/5 last:border-0">
                                <td class="px-4 py-3">{{ $name }}</td>
                                <td class="px-4 py-3 text-black/55">{{ $typeName($yearRow->version ?? $monthRow->version ?? null) }}</td>
                                <td class="px-4 py-3 text-right">{{ (int) ($yearRow->bottles ?? 0) }}</td>
                                <td class="px-4 py-3 text-right">{{ $money($yearRow->money ?? 0) }}</td>
                                <td class="px-4 py-3 text-right">{{ (int) ($monthRow->bottles ?? 0) }}</td>
                                <td class="px-4 py-3 text-right">{{ $money($monthRow->money ?? 0) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="border-t border-black/10 bg-black/[0.02] text-[10px] uppercase tracking-[0.18em] text-black/50">
                        <tr>
                            <th class="px-4 py-3">All perfumes</th>
                            <th class="px-4 py-3"></th>
                            <th class="px-4 py-3 text-right">{{ $year['bottles'] }}</th>
                            <th class="px-4 py-3 text-right">{{ $money($year['products_money']) }}</th>
                            <th class="px-4 py-3 text-right">{{ $month['bottles'] }}</th>
                            <th class="px-4 py-3 text-right">{{ $money($month['products_money']) }}</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        @endif
    </section>

    {{-- Compare the four periods --}}
    <section>
        <div class="mb-4 flex items-end justify-between gap-4">
            <h2 class="text-[10px] uppercase tracking-[0.3em] text-black/45">Compare the periods</h2>
            <p class="text-[10px] uppercase tracking-[0.2em] text-black/35">Done orders only</p>
        </div>

        <div class="rounded-sm border border-black/10 bg-white p-5">
            <div class="flex h-64 items-end gap-3 sm:gap-6">
                @foreach ($periods as $period)
                    @php
                        $height = $period['total'] > 0 ? max(4, round($period['total'] / $maxPeriod * 100)) : 0;
                    @endphp

                    <div class="group flex flex-1 flex-col items-center justify-end gap-2">
                        <span class="text-[10px] tracking-[0.05em] text-black/50">{{ $period['total'] > 0 ? $money($period['total']) : '' }}</span>
                        <div class="w-full rounded-t-sm bg-[#a9b6a4] transition-colors group-hover:bg-[#94a28f]"
                             style="height: {{ $height }}%" title="{{ $period['label'] }}: {{ $money($period['total']) }} · {{ $period['orders'] }} orders"></div>
                    </div>
                @endforeach
            </div>

            <div class="mt-3 grid grid-cols-4 gap-3 border-t border-black/10 pt-3">
                @foreach ($periods as $period)
                    <div class="text-center">
                        <p class="text-[9px] uppercase tracking-[0.14em] text-black/45">{{ $period['label'] }}</p>
                        <p class="mt-1 text-[11px] text-black/60">{{ $period['orders'] }} order{{ $period['orders'] === 1 ? '' : 's' }}</p>
                        <p class="text-[11px] text-black/60">{{ $period['bottles'] }} bottle{{ $period['bottles'] === 1 ? '' : 's' }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="mt-4 overflow-x-auto rounded-sm border border-black/10 bg-white">
            <table class="w-full min-w-[640px] text-left text-sm">
                <thead class="border-b border-black/10 text-[10px] uppercase tracking-[0.2em] text-black/40">
                    <tr>
                        <th class="px-4 py-3">Period</th>
                        <th class="px-4 py-3 text-right">Orders</th>
                        <th class="px-4 py-3 text-right">Bottles</th>
                        <th class="px-4 py-3 text-right">Pour Homme</th>
                        <th class="px-4 py-3 text-right">Pour Femme</th>
                        <th class="px-4 py-3 text-right">Total money</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($periods as $period)
                        <tr class="border-b border-black/5 last:border-0">
                            <td class="px-4 py-3">{{ $period['label'] }}</td>
                            <td class="px-4 py-3 text-right">{{ $period['orders'] }}</td>
                            <td class="px-4 py-3 text-right">{{ $period['bottles'] }}</td>
                            <td class="px-4 py-3 text-right">{{ $period['men'] }}</td>
                            <td class="px-4 py-3 text-right">{{ $period['women'] }}</td>
                            <td class="px-4 py-3 text-right">{{ $money($period['total']) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endsection
