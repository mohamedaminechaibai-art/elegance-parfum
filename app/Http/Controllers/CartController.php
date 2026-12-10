<?php

namespace App\Http\Controllers;

use App\Models\DeliveryPrice;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * The cart lives in the session: [product_id => quantity].
     */
    public function index(Request $request): JsonResponse
    {
        return response()->json($this->payload($request));
    }

    public function add(Request $request): JsonResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
        ]);

        $product = Product::findOrFail($data['product_id']);

        if ($product->stock < 1) {
            return response()->json(['message' => 'This product is sold out.'], 422);
        }

        $cart = $request->session()->get('cart', []);
        $id = (int) $data['product_id'];
        $cart[$id] = min($product->stock, 99, (int) ($cart[$id] ?? 0) + 1);
        $request->session()->put('cart', $cart);

        return response()->json($this->payload($request));
    }

    /**
     * Set the quantity of one line. A quantity of 0 removes the line.
     */
    public function set(Request $request): JsonResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:0', 'max:99'],
        ]);

        $product = Product::findOrFail($data['product_id']);

        $cart = $request->session()->get('cart', []);
        $id = (int) $data['product_id'];
        $quantity = min((int) $data['quantity'], $product->stock);

        if ($quantity === 0) {
            unset($cart[$id]);
        } else {
            $cart[$id] = $quantity;
        }

        $request->session()->put('cart', $cart);

        return response()->json($this->payload($request));
    }

    public function remove(Request $request): JsonResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer'],
        ]);

        $cart = $request->session()->get('cart', []);
        unset($cart[(int) $data['product_id']]);
        $request->session()->put('cart', $cart);

        return response()->json($this->payload($request));
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(Request $request): array
    {
        $cart = $request->session()->get('cart', []);

        $products = Product::query()
            ->whereIn('id', array_keys($cart))
            ->get()
            ->keyBy('id');

        $items = [];

        foreach ($cart as $id => $quantity) {
            $product = $products->get($id);

            if (! $product) {
                continue;
            }

            $items[] = [
                'id' => $product->id,
                'name' => $product->name,
                'version' => $product->version,
                'price' => $product->price,
                'quantity' => $quantity,
                'stock' => $product->stock,
                'line_total' => round($product->price * $quantity, 2),
                'image' => $product->image,
            ];
        }

        return [
            'items' => $items,
            'count' => array_sum($cart),
            'total' => round(collect($items)->sum('line_total'), 2),
            'delivery_prices' => DeliveryPrice::query()->pluck('price', 'wilaya'),
        ];
    }
}
