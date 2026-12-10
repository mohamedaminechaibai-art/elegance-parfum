<?php

namespace App\Http\Controllers;

use App\Models\DeliveryPrice;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function dashboard(): View
    {
        return view('admin.dashboard', [
            'products' => Product::query()->orderBy('id')->get(),
            'deliveries' => DeliveryPrice::query()->orderBy('wilaya')->get(),
            'orders' => Order::query()->withCount('items')->where('status', '!=', 'delivered')->latest()->take(50)->get(),
            'doneOrders' => Order::query()->withCount('items')->where('status', 'delivered')->latest('delivered_at')->take(50)->get(),
        ]);
    }

    /**
     * Money and bottles of the orders that the clients took.
     */
    public function statistics(): View
    {
        $now = now();
        $yearStart = $now->copy()->subMonths(11)->startOfMonth();
        $monthStart = $now->copy()->subDays(30)->startOfDay();

        $yearOrders = $this->deliveredOrdersFrom($yearStart);
        $monthOrders = $yearOrders->filter(fn (Order $order) => $order->created_at->gte($monthStart))->values();

        // The lines of the year, with the type (Homme or Femme) of each perfume.
        $yearItems = OrderItem::query()
            ->whereIn('order_id', $yearOrders->pluck('id'))
            ->with('product')
            ->get();

        $monthItems = $yearItems->whereIn('order_id', $monthOrders->pluck('id'))->values();

        // Four periods, from short to long.
        $periods = collect([
            ['label' => 'Last month', 'from' => $monthStart],
            ['label' => 'Last 3 months', 'from' => $now->copy()->subMonths(3)->startOfDay()],
            ['label' => 'Last 6 months', 'from' => $now->copy()->subMonths(6)->startOfDay()],
            ['label' => 'Last year', 'from' => $yearStart],
        ])->map(fn (array $period) => ['label' => $period['label']]
            + $this->periodNumbers($yearOrders, $yearItems, $period['from']));

        $months = collect(range(11, 0))->map(function (int $back) use ($now, $yearOrders) {
            $month = $now->copy()->subMonths($back);

            $orders = $yearOrders->filter(fn (Order $order) => $order->created_at->isSameMonth($month)
                && $order->created_at->isSameYear($month));

            return [
                'label' => $month->format('M Y'),
                'orders' => $orders->count(),
                'total' => round((float) $orders->sum('total'), 2),
            ];
        });

        return view('admin.statistics', [
            'year' => $this->periodNumbers($yearOrders, $yearItems, $yearStart),
            'month' => $this->periodNumbers($yearOrders, $yearItems, $monthStart),
            'months' => $months,
            'periods' => $periods,
            'yearProducts' => $this->productsSold($yearItems),
            'monthProducts' => $this->productsSold($monthItems),
            'yearLabel' => $yearStart->format('d/m/Y').' – '.$now->format('d/m/Y'),
            'monthLabel' => $monthStart->format('d/m/Y').' – '.$now->format('d/m/Y'),
        ]);
    }

    public function storeProduct(Request $request): RedirectResponse
    {
        $data = $this->productData($request, null);

        if (! $request->hasFile('image') && ! $request->filled('image_url')) {
            throw ValidationException::withMessages(['image' => 'Choose an image for the product.']);
        }

        $data['slug'] = $this->uniqueSlug($data['name']);

        Product::query()->create($data);

        return redirect()->route('admin.dashboard')->with('success', $data['name'].' added to the shop.');
    }

    public function updateProduct(Request $request, Product $product): RedirectResponse
    {
        $data = $this->productData($request, $product);

        if ($data['name'] !== $product->name) {
            $data['slug'] = $this->uniqueSlug($data['name'], $product->id);
        }

        if ($data['image'] !== $product->imagePath()) {
            $this->deleteUploadedImage($product->imagePath());
        }

        $product->update($data);

        return redirect()->route('admin.dashboard')->with('success', $product->name.' saved.');
    }

    public function destroyProduct(Product $product): RedirectResponse
    {
        $name = $product->name;

        $this->deleteUploadedImage($product->imagePath());
        $product->delete();

        return redirect()->route('admin.dashboard')->with('success', $name.' deleted.');
    }

    public function updateDelivery(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'delivery' => ['required', 'array'],
            'delivery.*' => ['required', 'numeric', 'min:0', 'max:9999'],
        ]);

        foreach ($data['delivery'] as $wilaya => $price) {
            DeliveryPrice::query()->where('wilaya', $wilaya)->update(['price' => $price]);
        }

        return redirect()->route('admin.dashboard')->with('success', 'Delivery prices saved.');
    }

    /**
     * The client said yes on the phone.
     */
    public function confirmOrder(Order $order): RedirectResponse
    {
        if ($order->status === 'cancelled') {
            return back()->with('error', 'Order '.$order->reference.' is cancelled. You cannot confirm it.');
        }

        if ($order->status !== 'pending') {
            return back()->with('error', 'Order '.$order->reference.' is confirmed already.');
        }

        $order->update(['status' => 'confirmed']);

        return back()->with('success', 'Order '.$order->reference.' confirmed by phone.');
    }

    /**
     * Move the parcel: in the shop, in the delivery company, or delivered.
     */
    public function setOrderStatus(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:in_shop,in_delivery'],
        ]);

        if ($order->status === 'cancelled') {
            return back()->with('error', 'Order '.$order->reference.' is cancelled. You cannot change it.');
        }

        $order->update(['status' => $data['status']]);

        return back()->with('success', 'Order '.$order->reference.': '.$order->fresh()->statusLabel().'.');
    }

    /**
     * The client took the parcel. The order moves to the done table.
     */
    public function markDelivered(Order $order): RedirectResponse
    {
        if ($order->status === 'cancelled') {
            return back()->with('error', 'Order '.$order->reference.' is cancelled. You cannot close it.');
        }

        if ($order->status === 'delivered') {
            return back()->with('error', 'Order '.$order->reference.' is in the done table already.');
        }

        $order->update([
            'status' => 'delivered',
            // The exact time of the click, so the done table keeps the delivery date.
            'delivered_at' => now(),
        ]);

        return back()->with('success', 'Order '.$order->reference.' is done. It moved to the done orders table with today\'s date and time.');
    }

    public function cancelOrder(Order $order): RedirectResponse
    {
        if ($order->status === 'cancelled') {
            return back()->with('error', 'Order '.$order->reference.' is cancelled already.');
        }

        DB::transaction(function () use ($order) {
            $order->load('items');

            foreach ($order->items as $item) {
                if ($item->product_id) {
                    Product::query()->whereKey($item->product_id)->increment('stock', $item->quantity);
                }
            }

            $order->update(['status' => 'cancelled']);
        });

        return back()->with('success', 'Order '.$order->reference.' cancelled. The bottles are back in stock.');
    }

    /**
     * @return \Illuminate\Support\Collection<int, Order>
     */
    private function deliveredOrdersFrom(\Illuminate\Support\Carbon $from): \Illuminate\Support\Collection
    {
        return Order::query()
            ->where('status', 'delivered')
            ->where('created_at', '>=', $from)
            ->orderBy('created_at')
            ->get();
    }

    /**
     * Numbers of the done orders and their lines from one date until now.
     *
     * @param  \Illuminate\Support\Collection<int, Order>  $orders
     * @param  \Illuminate\Support\Collection<int, OrderItem>  $items
     * @return array{orders: int, bottles: int, men: int, women: int, other: int, products_money: float, delivery_money: float, total: float, average: float}
     */
    private function periodNumbers(\Illuminate\Support\Collection $orders, \Illuminate\Support\Collection $items, \Illuminate\Support\Carbon $from): array
    {
        $inPeriod = $orders->filter(fn (Order $order) => $order->created_at->gte($from));
        $lines = $items->whereIn('order_id', $inPeriod->pluck('id'));

        $total = round((float) $inPeriod->sum('total'), 2);
        $delivery = round((float) $inPeriod->sum('delivery_price'), 2);

        $men = (int) $lines->filter(fn (OrderItem $line) => $line->product?->version === 'him')->sum('quantity');
        $women = (int) $lines->filter(fn (OrderItem $line) => $line->product?->version === 'her')->sum('quantity');
        $allBottles = (int) $lines->sum('quantity');

        return [
            'orders' => $inPeriod->count(),
            'bottles' => $allBottles,
            'men' => $men,
            'women' => $women,
            'other' => $allBottles - $men - $women,
            'products_money' => round($total - $delivery, 2),
            'delivery_money' => $delivery,
            'total' => $total,
            'average' => $inPeriod->isEmpty() ? 0.0 : round($total / $inPeriod->count(), 2),
        ];
    }

    /**
     * Bottles and money of each perfume, with its type.
     *
     * @param  \Illuminate\Support\Collection<int, OrderItem>  $items
     * @return \Illuminate\Support\Collection<int, object>
     */
    private function productsSold(\Illuminate\Support\Collection $items): \Illuminate\Support\Collection
    {
        return $items
            ->groupBy('name')
            ->map(fn (\Illuminate\Support\Collection $group) => (object) [
                'name' => $group->first()->name,
                'version' => $group->first()->product?->version,
                'bottles' => (int) $group->sum('quantity'),
                'money' => round((float) $group->sum('line_total'), 2),
            ])
            ->sortByDesc('bottles')
            ->values();
    }

    /**
     * Validate the product form and build the row to save.
     */
    private function productData(Request $request, ?Product $product): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'version' => ['required', 'in:him,her'],
            'price' => ['required', 'numeric', 'min:0', 'max:99999'],
            'stock' => ['required', 'integer', 'min:0', 'max:9999'],
            'notes' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'image' => ['nullable', 'image', 'max:4096'],
            'image_url' => ['nullable', 'string', 'max:255'],
        ]);

        $data['notes'] = $data['notes'] ?? '';
        $data['description'] = $data['description'] ?? '';

        if ($request->hasFile('image')) {
            $data['image'] = $this->storeUploadedImage($request);
        } elseif (! empty($data['image_url'])) {
            $data['image'] = $data['image_url'];
        } else {
            $data['image'] = $product?->imagePath() ?: '/images/him.jpg';
        }

        unset($data['image_url']);

        return $data;
    }

    private function storeUploadedImage(Request $request): string
    {
        $file = $request->file('image');
        $dir = public_path('images/products');

        if (! is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        $extension = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $name = Str::slug($request->input('name', 'product')).'-'.Str::lower(Str::random(6)).'.'.$extension;

        $file->move($dir, $name);

        return '/images/products/'.$name;
    }

    /**
     * Remove a picture only when it was uploaded here, never a picture of the site.
     */
    private function deleteUploadedImage(?string $path): void
    {
        if (! $path || ! str_starts_with($path, '/images/products/')) {
            return;
        }

        $full = public_path(ltrim($path, '/'));

        if (is_file($full)) {
            unlink($full);
        }
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'product';
        $slug = $base;
        $count = 2;

        while (Product::query()
            ->where('slug', $slug)
            ->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))
            ->exists()) {
            $slug = $base.'-'.$count;
            $count++;
        }

        return $slug;
    }
}
