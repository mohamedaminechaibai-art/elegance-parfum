<?php

namespace App\Http\Controllers;

use App\Models\DeliveryPrice;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    /**
     * Confirm the session cart with the customer details.
     */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:60'],
            'last_name' => ['required', 'string', 'max:60'],
            'phone' => ['required', 'string', 'regex:/^\+213[0-9]{8,9}$/'],
            'wilaya' => ['required', 'string', 'in:'.implode(',', config('wilayas'))],
        ], [
            'phone.regex' => 'The phone number must start with +213 and hold 8 or 9 digits.',
        ]);

        $cart = $request->session()->get('cart', []);

        if (empty($cart)) {
            return response()->json(['message' => 'Your cart is empty.'], 422);
        }

        $products = Product::query()->whereIn('id', array_keys($cart))->get()->keyBy('id');

        $lines = [];
        $itemsTotal = 0.0;

        foreach ($cart as $id => $quantity) {
            $product = $products->get($id);

            if (! $product) {
                continue;
            }

            if ($quantity > $product->stock) {
                return response()->json([
                    'message' => 'Only '.$product->stock.' of '.$product->name.' left. Change the quantity.',
                ], 422);
            }

            $lineTotal = round($product->price * $quantity, 2);
            $itemsTotal += $lineTotal;

            $lines[] = [
                'product_id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => $quantity,
                'line_total' => $lineTotal,
            ];
        }

        if (empty($lines)) {
            return response()->json(['message' => 'Your cart is empty.'], 422);
        }

        $deliveryPrice = (float) (DeliveryPrice::query()
            ->where('wilaya', $data['wilaya'])
            ->value('price') ?? 0);

        $total = round($itemsTotal + $deliveryPrice, 2);

        $order = DB::transaction(function () use ($data, $lines, $total, $deliveryPrice) {
            $summary = collect($lines)
                ->map(fn (array $line) => $line['name'].' ×'.$line['quantity'])
                ->implode(', ');

            $order = Order::create([
                'reference' => 'ELY-'.strtoupper(Str::random(6)),
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'phone' => $data['phone'],
                'wilaya' => $data['wilaya'],
                'items_summary' => $summary,
                'total' => $total,
                'delivery_price' => $deliveryPrice,
                'status' => 'pending',
            ]);

            $order->items()->createMany($lines);

            foreach ($lines as $line) {
                Product::query()->whereKey($line['product_id'])->decrement('stock', $line['quantity']);
            }

            return $order;
        });

        $request->session()->forget('cart');

        return response()->json([
            'reference' => $order->reference,
            'total' => $order->total,
            'delivery_price' => $order->delivery_price,
            'customer' => $order->first_name.' '.$order->last_name,
        ], 201);
    }
}
