@extends('admin.layout')

@section('title', 'Dashboard')

@section('content')
    <div class="mb-10">
        <p class="mb-2 text-[10px] uppercase tracking-[0.3em] text-black/40">Dashboard</p>
        <h1 class="font-display text-4xl font-light">The shop</h1>
    </div>

    {{-- Products: add, edit, delete --}}
    <section class="mb-10">
        <div class="mb-4 flex items-end justify-between gap-4">
            <h2 class="text-[10px] uppercase tracking-[0.3em] text-black/45">Products</h2>
            <p class="text-[10px] uppercase tracking-[0.2em] text-black/35">{{ $products->count() }} in the shop</p>
        </div>

        <details class="mb-6 rounded-sm border border-black/10 bg-white">
            <summary class="cursor-pointer px-4 py-3 text-[10px] uppercase tracking-[0.24em] hover:bg-black/[0.03]">
                + Add a new product
            </summary>

            <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data"
                  class="grid gap-4 border-t border-black/10 p-4 sm:grid-cols-2">
                @csrf

                <div class="sm:col-span-2">
                    <label for="new-name" class="mb-1 block text-[10px] uppercase tracking-[0.2em] text-black/45">Name</label>
                    <input id="new-name" type="text" name="name" required maxlength="120" value="{{ old('name') }}" class="field w-full py-2">
                </div>

                <div>
                    <label for="new-version" class="mb-1 block text-[10px] uppercase tracking-[0.2em] text-black/45">Edition</label>
                    <select id="new-version" name="version" class="field w-full py-2">
                        <option value="him" @selected(old('version') === 'him')>Pour Homme</option>
                        <option value="her" @selected(old('version') === 'her')>Pour Femme</option>
                    </select>
                </div>

                <div>
                    <label for="new-price" class="mb-1 block text-[10px] uppercase tracking-[0.2em] text-black/45">Price in USD</label>
                    <input id="new-price" type="number" step="0.01" min="0" name="price" required value="{{ old('price') }}" class="field w-full py-2">
                </div>

                <div>
                    <label for="new-stock" class="mb-1 block text-[10px] uppercase tracking-[0.2em] text-black/45">Quantity in stock</label>
                    <input id="new-stock" type="number" min="0" max="9999" name="stock" required value="{{ old('stock', 0) }}" class="field w-full py-2">
                </div>

                <div>
                    <label for="new-notes" class="mb-1 block text-[10px] uppercase tracking-[0.2em] text-black/45">Notes</label>
                    <input id="new-notes" type="text" name="notes" maxlength="255" placeholder="Bergamot · Vetiver · Amber" value="{{ old('notes') }}" class="field w-full py-2">
                </div>

                <div class="sm:col-span-2">
                    <label for="new-description" class="mb-1 block text-[10px] uppercase tracking-[0.2em] text-black/45">Description</label>
                    <textarea id="new-description" name="description" rows="3" maxlength="2000" class="field w-full py-2">{{ old('description') }}</textarea>
                </div>

                <div>
                    <label for="new-image" class="mb-1 block text-[10px] uppercase tracking-[0.2em] text-black/45">Image from your computer</label>
                    <input id="new-image" type="file" name="image" accept="image/*" class="w-full text-sm text-black/60">
                </div>

                <div>
                    <label for="new-image-url" class="mb-1 block text-[10px] uppercase tracking-[0.2em] text-black/45">Or an image address</label>
                    <input id="new-image-url" type="text" name="image_url" maxlength="255" placeholder="/images/him.jpg" value="{{ old('image_url') }}" class="field w-full py-2">
                </div>

                <div class="sm:col-span-2">
                    <button type="submit" class="rounded-full bg-black px-6 py-2.5 text-[10px] uppercase tracking-[0.22em] text-white transition hover:bg-black/80 active:bg-black">
                        Add the product
                    </button>
                </div>
            </form>
        </details>

        <div class="grid gap-4 sm:grid-cols-2">
            @foreach ($products as $product)
                <article class="rounded-sm border border-black/10 bg-white p-4">
                    <div class="flex items-start gap-4">
                        <img src="{{ $product->image }}" alt="{{ $product->name }}" class="h-20 w-16 rounded-sm object-cover">

                        <div class="min-w-0 flex-1">
                            <p class="font-display text-lg leading-tight">{{ $product->name }}</p>
                            <p class="mt-1 text-[10px] uppercase tracking-[0.2em] text-black/40">
                                ${{ number_format($product->price, 2) }} · {{ $product->version === 'him' ? 'Pour Homme' : 'Pour Femme' }}
                            </p>
                            <p class="mt-1 text-[10px] uppercase tracking-[0.2em] text-black/40">{{ $product->stock }} in stock</p>

                            @if ($product->stock === 0)
                                <p class="mt-1 text-[10px] uppercase tracking-[0.2em] text-red-600">Sold out on the shop</p>
                            @endif
                        </div>
                    </div>

                    <details class="mt-4 border-t border-black/10 pt-3">
                        <summary class="cursor-pointer text-[10px] uppercase tracking-[0.22em] text-black/50 hover:text-black">
                            Edit this product
                        </summary>

                        <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data"
                              class="mt-4 grid gap-3 sm:grid-cols-2">
                            @csrf

                            <div class="sm:col-span-2">
                                <label for="name-{{ $product->id }}" class="mb-1 block text-[10px] uppercase tracking-[0.2em] text-black/45">Name</label>
                                <input id="name-{{ $product->id }}" type="text" name="name" required maxlength="120"
                                       value="{{ $product->name }}" class="field w-full py-2">
                            </div>

                            <div>
                                <label for="version-{{ $product->id }}" class="mb-1 block text-[10px] uppercase tracking-[0.2em] text-black/45">Edition</label>
                                <select id="version-{{ $product->id }}" name="version" class="field w-full py-2">
                                    <option value="him" @selected($product->version === 'him')>Pour Homme</option>
                                    <option value="her" @selected($product->version === 'her')>Pour Femme</option>
                                </select>
                            </div>

                            <div>
                                <label for="price-{{ $product->id }}" class="mb-1 block text-[10px] uppercase tracking-[0.2em] text-black/45">Price in USD</label>
                                <input id="price-{{ $product->id }}" type="number" step="0.01" min="0" name="price" required
                                       value="{{ number_format($product->price, 2, '.', '') }}" class="field w-full py-2">
                            </div>

                            <div>
                                <label for="stock-{{ $product->id }}" class="mb-1 block text-[10px] uppercase tracking-[0.2em] text-black/45">Quantity in stock</label>
                                <input id="stock-{{ $product->id }}" type="number" min="0" max="9999" name="stock" required
                                       value="{{ $product->stock }}" class="field w-full py-2">
                            </div>

                            <div>
                                <label for="notes-{{ $product->id }}" class="mb-1 block text-[10px] uppercase tracking-[0.2em] text-black/45">Notes</label>
                                <input id="notes-{{ $product->id }}" type="text" name="notes" maxlength="255"
                                       value="{{ $product->notes }}" class="field w-full py-2">
                            </div>

                            <div class="sm:col-span-2">
                                <label for="description-{{ $product->id }}" class="mb-1 block text-[10px] uppercase tracking-[0.2em] text-black/45">Description</label>
                                <textarea id="description-{{ $product->id }}" name="description" rows="3" maxlength="2000"
                                          class="field w-full py-2">{{ $product->description }}</textarea>
                            </div>

                            <div>
                                <label for="image-{{ $product->id }}" class="mb-1 block text-[10px] uppercase tracking-[0.2em] text-black/45">Change the image</label>
                                <input id="image-{{ $product->id }}" type="file" name="image" accept="image/*" class="w-full text-sm text-black/60">
                            </div>

                            <div>
                                <label for="image-url-{{ $product->id }}" class="mb-1 block text-[10px] uppercase tracking-[0.2em] text-black/45">Or an image address</label>
                                <input id="image-url-{{ $product->id }}" type="text" name="image_url" maxlength="255"
                                       placeholder="{{ $product->image }}" class="field w-full py-2">
                            </div>

                            <div class="sm:col-span-2">
                                <button type="submit" class="rounded-full bg-black px-5 py-2 text-[10px] uppercase tracking-[0.22em] text-white transition hover:bg-black/80 active:bg-black">
                                    Save changes
                                </button>
                            </div>
                        </form>

                        <form method="POST" action="{{ route('admin.products.destroy', $product) }}" class="mt-3 border-t border-black/10 pt-3"
                              onsubmit="return confirm('Delete {{ $product->name }} from the shop?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rounded-full border border-red-300 px-5 py-2 text-[10px] uppercase tracking-[0.22em] text-red-600 transition hover:border-red-500 hover:bg-red-50">
                                Delete this product
                            </button>
                        </form>
                    </details>
                </article>
            @endforeach
        </div>
    </section>

    {{-- Delivery prices --}}
    <section class="mb-10">
        <div class="mb-4 flex items-end justify-between gap-4">
            <h2 class="text-[10px] uppercase tracking-[0.3em] text-black/45">Delivery prices by wilaya</h2>
            <p class="text-[10px] uppercase tracking-[0.2em] text-black/35">In USD</p>
        </div>

        <form method="POST" action="{{ route('admin.delivery.update') }}" class="rounded-sm border border-black/10 bg-white p-4">
            @csrf

            <div class="grid max-h-80 gap-x-6 gap-y-2 overflow-y-auto pr-2 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($deliveries as $row)
                    <div class="flex items-center gap-3">
                        <label for="w-{{ $row->id }}" class="flex-1 text-sm text-black/70">{{ $row->wilaya }}</label>
                        <input id="w-{{ $row->id }}" type="number" step="0.01" min="0" name="delivery[{{ $row->wilaya }}]"
                               value="{{ number_format($row->price, 2, '.', '') }}" class="field w-24 py-1.5 text-right">
                    </div>
                @endforeach
            </div>

            <button type="submit" class="mt-5 rounded-full bg-black px-6 py-2 text-[10px] uppercase tracking-[0.22em] text-white transition hover:bg-black/80 active:bg-black">
                Save delivery prices
            </button>
        </form>
    </section>

    {{-- Orders --}}
    <section>
        <div class="mb-4 flex items-end justify-between gap-4">
            <h2 class="text-[10px] uppercase tracking-[0.3em] text-black/45">Orders</h2>
            <p class="text-[10px] uppercase tracking-[0.2em] text-black/35">{{ $orders->count() }} shown</p>
        </div>

        @if ($orders->isEmpty())
            <p class="rounded-sm border border-black/10 bg-white p-6 text-sm text-black/50">No orders here.</p>
        @else
            @include('admin._orders-table', ['orders' => $orders, 'withActions' => true])
        @endif

        <p class="mt-3 text-[10px] uppercase tracking-[0.18em] text-black/40">
            Yellow: confirmed by phone · Blue: in our magazine · Purple: in the delivery company · Red: cancelled
        </p>
    </section>

    {{-- Done orders: the client took the parcel --}}
    <section class="mt-10">
        <div class="mb-4 flex items-end justify-between gap-4">
            <h2 class="text-[10px] uppercase tracking-[0.3em] text-black/45">Done orders</h2>
            <p class="text-[10px] uppercase tracking-[0.2em] text-black/35">{{ $doneOrders->count() }} order{{ $doneOrders->count() === 1 ? '' : 's' }}</p>
        </div>

        @if ($doneOrders->isEmpty())
            <p class="rounded-sm border border-black/10 bg-white p-6 text-sm text-black/50">No done order yet.</p>
        @else
            @include('admin._orders-table', ['orders' => $doneOrders, 'withActions' => false])
        @endif
    </section>
@endsection
