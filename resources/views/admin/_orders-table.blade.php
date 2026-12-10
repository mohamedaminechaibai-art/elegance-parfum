{{-- Shared orders table. Set $orders and $withActions before the include. --}}
<div class="overflow-x-auto rounded-sm border border-black/10 bg-white">
    <table class="w-full min-w-[900px] text-left text-sm">
        <thead class="border-b border-black/10 bg-white text-[10px] uppercase tracking-[0.2em] text-black/40">
            <tr>
                <th class="px-4 py-3">Reference</th>
                <th class="px-4 py-3">Client</th>
                <th class="px-4 py-3">Phone</th>
                <th class="px-4 py-3">Wilaya</th>
                <th class="px-4 py-3">Products and quantity</th>
                <th class="px-4 py-3 text-right">Total</th>
                <th class="px-4 py-3">Date</th>
                @if ($withActions)
                    <th class="px-4 py-3">Actions</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @foreach ($orders as $order)
                @php
                    $cancelled = $order->status === 'cancelled';

                    // The row colour shows the step of the order.
                    $rowClass = match ($order->status) {
                        'confirmed' => 'bg-yellow-100',
                        'in_shop' => 'bg-sky-100',
                        'in_delivery' => 'bg-purple-100',
                        'delivered' => 'bg-green-50',
                        'cancelled' => 'bg-red-50',
                        default => 'bg-white',
                    };
                @endphp

                <tr class="border-b border-black/5 align-top last:border-0 {{ $rowClass }}">
                    <td class="px-4 py-3 whitespace-nowrap">{{ $order->reference }}</td>
                    <td class="px-4 py-3">
                        {{ $order->first_name }} {{ $order->last_name }}
                        <span class="mt-0.5 block text-[10px] uppercase tracking-[0.18em] {{ $cancelled ? 'text-red-600' : 'text-black/50' }}">
                            {{ $order->statusLabel() }}
                        </span>
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap">{{ $order->phone }}</td>
                    <td class="px-4 py-3">{{ $order->wilaya }}</td>
                    <td class="px-4 py-3 text-black/70">{{ $order->items_summary }}</td>
                    <td class="px-4 py-3 text-right whitespace-nowrap">
                        ${{ number_format($order->total, 2) }}
                        <span class="mt-0.5 block text-[10px] text-black/40">delivery ${{ number_format($order->delivery_price, 2) }}</span>
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap text-black/50">
                        {{ $order->created_at->format('d/m/Y H:i') }}
                        @if ($order->delivered_at)
                            <span class="mt-0.5 block text-[10px] uppercase tracking-[0.14em] text-green-700">
                                Delivered {{ $order->delivered_at->format('d/m/Y H:i') }}
                            </span>
                        @endif
                    </td>

                    @if ($withActions)
                        <td class="px-4 py-3">
                            <div class="flex w-56 flex-col gap-2">
                                {{-- 1. Confirm the order after the phone call --}}
                                <form method="POST" action="{{ route('admin.orders.confirm', $order) }}">
                                    @csrf
                                    <button type="submit"
                                            class="w-full rounded-full bg-black px-4 py-1.5 text-[10px] uppercase tracking-[0.2em] text-white transition hover:bg-black/80 active:bg-black">
                                        Confirm order
                                    </button>
                                </form>

                                {{-- 2. Where the product is --}}
                                <form method="POST" action="{{ route('admin.orders.status', $order) }}" class="flex gap-2">
                                    @csrf
                                    <select name="status" class="field flex-1 py-1.5 text-xs" aria-label="Where is the product of {{ $order->reference }}">
                                        <option value="in_shop" @selected($order->status === 'in_shop')>1. In our magazine</option>
                                        <option value="in_delivery" @selected($order->status === 'in_delivery')>2. In the delivery company</option>
                                    </select>
                                    <button type="submit"
                                            class="shrink-0 rounded-full border border-black/25 px-3 py-1.5 text-[10px] uppercase tracking-[0.18em] transition hover:border-black/60 active:bg-black/5">
                                        Save
                                    </button>
                                </form>

                                {{-- 3. The client took the parcel: the order moves to the done table --}}
                                <form method="POST" action="{{ route('admin.orders.done', $order) }}">
                                    @csrf
                                    <button type="submit"
                                            class="w-full rounded-full border border-green-600 px-4 py-1.5 text-[10px] uppercase tracking-[0.2em] text-green-700 transition hover:bg-green-600 hover:text-white">
                                        Client received · Done
                                    </button>
                                </form>

                                {{-- 4. Cancel the order --}}
                                <form method="POST" action="{{ route('admin.orders.cancel', $order) }}"
                                      onsubmit="return confirm('Cancel order {{ $order->reference }}?');">
                                    @csrf
                                    <button type="submit"
                                            class="w-full rounded-full border border-red-300 px-4 py-1.5 text-[10px] uppercase tracking-[0.2em] text-red-600 transition hover:border-red-500 hover:bg-red-50">
                                        Cancel order
                                    </button>
                                </form>
                            </div>
                        </td>
                    @endif
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
