import { useCallback, useEffect, useRef, useState } from 'react';
import { createPortal } from 'react-dom';

const money = new Intl.NumberFormat('en-US', { style: 'currency', currency: 'DZD' });

const wilayaList = JSON.parse(
    document.getElementById('cart-root')?.dataset.wilayas ?? '[]',
);

function token() {
    return document.querySelector('meta[name="csrf-token"]')?.content ?? '';
}

const emptyForm = { first_name: '', last_name: '', phone: '', wilaya: '' };

export default function Cart() {
    const [cart, setCart] = useState({ items: [], total: 0, count: 0, delivery_prices: {} });
    const [open, setOpen] = useState(false);
    const [busy, setBusy] = useState(false);
    const [pendingId, setPendingId] = useState(null);
    const [notice, setNotice] = useState(null);
    const [step, setStep] = useState('cart');
    const [form, setForm] = useState(emptyForm);
    const [errors, setErrors] = useState({});
    const [order, setOrder] = useState(null);
    const [copiedRef, setCopiedRef] = useState(false);

    const noticeTimerRef = useRef(null);

    const flashNotice = useCallback((message, duration = 2200) => {
        setNotice(message);
        window.clearTimeout(noticeTimerRef.current);
        if (duration > 0) {
            noticeTimerRef.current = window.setTimeout(() => setNotice(null), duration);
        }
    }, []);

    const load = useCallback(async () => {
        try {
            const response = await fetch('/cart', { headers: { Accept: 'application/json' } });
            if (response.ok) setCart(await response.json());
        } catch {
            // Silent fail on initial background fetch
        }
    }, []);

    const send = useCallback(async (url, body, itemId = null) => {
        setBusy(true);
        if (itemId !== null) setPendingId(itemId);

        try {
            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': token(),
                },
                body: JSON.stringify(body),
            });

            const data = await response.json().catch(() => ({}));

            if (!response.ok) {
                if (response.status === 422 && data.errors) setErrors(data.errors);
                setNotice(data.message ?? 'Something went wrong. Try again.');
                return null;
            }

            setErrors({});
            return data;
        } catch {
            setNotice('No connection. Try again.');
            return null;
        } finally {
            setBusy(false);
            setPendingId(null);
        }
    }, []);

    async function setQuantity(item, quantity) {
        const maxQty = Math.min(99, Number(item.stock ?? 99));
        const next = Math.max(0, Math.min(maxQty, quantity));
        const data = await send('/cart/set', { product_id: item.id, quantity: next }, item.id);

        if (data) {
            setCart(data);
            setNotice(null);
        }
    }

    async function removeItem(item) {
        const data = await send('/cart/remove', { product_id: item.id }, item.id);

        if (data) {
            setCart(data);
            setNotice(null);
        }
    }

    async function clearCart() {
        for (const item of cart.items) {
            const data = await send('/cart/remove', { product_id: item.id }, item.id);
            if (data) setCart(data);
        }
        setNotice(null);
    }

    const add = useCallback(
        async (productId) => {
            setStep('cart');
            setNotice(null);
            const data = await send('/cart/add', { product_id: productId }, productId);

            if (data) {
                setCart(data);
                flashNotice('Added to your cart');
            }
        },
        [send, flashNotice],
    );

    async function confirmOrder(event) {
        event.preventDefault();
        setNotice(null);

        const submittedWilaya = form.wilaya;
        const data = await send('/order', {
            first_name: form.first_name.trim(),
            last_name: form.last_name.trim(),
            phone: '+213' + form.phone.replace(/\D/g, ''),
            wilaya: submittedWilaya,
        });

        if (data) {
            setOrder({ ...data, wilaya: submittedWilaya });
            setCart((prev) => ({ items: [], total: 0, count: 0, delivery_prices: prev.delivery_prices }));
            setForm(emptyForm);
            setCopiedRef(false);
            setStep('done');
        }
    }

    const close = useCallback(() => {
        setOpen(false);
        setNotice(null);
        setErrors({});
        setStep((prev) => (prev === 'done' ? 'cart' : prev));
    }, []);

    async function copyReference() {
        if (!order?.reference) return;
        try {
            await navigator.clipboard.writeText(order.reference);
            setCopiedRef(true);
            window.setTimeout(() => setCopiedRef(false), 1800);
        } catch {
            // Clipboard unavailable
        }
    }

    useEffect(() => {
        load();

        const onAdd = (event) => {
            setOpen(true);
            if (event.detail?.productId) {
                add(event.detail.productId);
            }
        };
        const onOpen = () => setOpen(true);

        window.addEventListener('cart:add', onAdd);
        window.addEventListener('cart:open', onOpen);

        return () => {
            window.removeEventListener('cart:add', onAdd);
            window.removeEventListener('cart:open', onOpen);
            window.clearTimeout(noticeTimerRef.current);
        };
    }, [load, add]);

    useEffect(() => {
        if (!open) return;

        document.body.style.overflow = 'hidden';
        const onKeyDown = (e) => {
            if (e.key === 'Escape') close();
        };
        window.addEventListener('keydown', onKeyDown);

        return () => {
            document.body.style.overflow = '';
            window.removeEventListener('keydown', onKeyDown);
        };
    }, [open, close]);

    const phoneDigits = form.phone.replace(/\D/g, '').slice(0, 9);
    const deliveryPrice = Number(cart.delivery_prices?.[form.wilaya] ?? 0);
    const grandTotal = Number(cart.total) + deliveryPrice;

    return (
        <>
            <button
                type="button"
                onClick={() => setOpen(true)}
                aria-expanded={open}
                aria-haspopup="dialog"
                className="group relative flex items-center gap-3 rounded-full border border-black/15 bg-white px-5 py-2.5 text-[10px] uppercase tracking-[0.24em] transition-colors hover:border-black/40"
                aria-label={`Open cart (${cart.count} items)`}
            >
                Cart
                <span
                    className="flex h-5 min-w-5 items-center justify-center rounded-full px-1.5 text-[10px] tracking-normal tabular-nums transition-transform duration-300 group-hover:scale-105"
                    style={{ backgroundColor: 'var(--accent-strong)', color: '#ffffff' }}
                >
                    {cart.count}
                </span>
            </button>

            {open &&
                createPortal(
                    <div
                        className="fixed inset-0 z-50 flex justify-end"
                        role="dialog"
                        aria-modal="true"
                        aria-labelledby="cart-drawer-title"
                    >
                        <div
                            className="animate-fade-in absolute inset-0 bg-black/30 backdrop-blur-[2px]"
                            onClick={close}
                        />

                        <aside className="animate-slide-in relative flex h-full w-full max-w-md flex-col bg-white shadow-2xl">
                            <header className="flex items-center justify-between border-b border-black/10 px-6 py-5">
                                <div>
                                    <p className="text-[10px] uppercase tracking-[0.3em] text-black/40">
                                        {step === 'done'
                                            ? 'Confirmed'
                                            : step === 'form'
                                              ? 'Delivery details'
                                              : 'Your selection'}
                                    </p>
                                    <h2 id="cart-drawer-title" className="font-display text-2xl font-light">
                                        {step === 'done'
                                            ? 'Thank you'
                                            : step === 'form'
                                              ? 'Confirm the order'
                                              : 'Shopping cart'}
                                    </h2>
                                </div>
                                <button
                                    type="button"
                                    onClick={close}
                                    className="flex h-9 w-9 items-center justify-center rounded-full border border-black/15 text-lg leading-none transition-colors hover:border-black/40 hover:bg-black/5"
                                    aria-label="Close cart"
                                >
                                    ×
                                </button>
                            </header>

                            {step === 'done' ? (
                                <div className="flex flex-1 flex-col items-center justify-center gap-4 px-8 text-center">
                                    <span
                                        className="flex h-16 w-16 items-center justify-center rounded-full text-2xl"
                                        style={{ backgroundColor: 'var(--accent)' }}
                                        aria-hidden="true"
                                    >
                                        ✓
                                    </span>
                                    <p className="font-display text-3xl font-light">Order received</p>
                                    <p className="max-w-[30ch] text-sm leading-relaxed text-black/55">
                                        We will call <span className="text-black">{order?.customer}</span> to confirm
                                        delivery in <span className="text-black">{order?.wilaya}</span>.
                                    </p>

                                    <button
                                        type="button"
                                        onClick={copyReference}
                                        title="Click to copy reference"
                                        className="mt-2 inline-flex items-center gap-2 rounded-full border border-black/15 px-5 py-2 text-[11px] uppercase tracking-[0.24em] transition-colors hover:border-black/40"
                                    >
                                        <span>{order?.reference}</span>
                                        <span className="text-[9px] text-black/45">
                                            {copiedRef ? 'Copied' : 'Copy'}
                                        </span>
                                    </button>

                                    <p className="text-[10px] uppercase tracking-[0.22em] text-black/40">
                                        Total {money.format(order?.total ?? 0)} · Cash on delivery
                                    </p>
                                    <button
                                        type="button"
                                        onClick={close}
                                        className="mt-4 rounded-full border border-black/80 px-8 py-3 text-[11px] uppercase tracking-[0.24em] transition-colors hover:bg-black hover:text-white"
                                    >
                                        Continue shopping
                                    </button>
                                </div>
                            ) : step === 'form' ? (
                                <>
                                    <form
                                        id="checkout-form"
                                        onSubmit={confirmOrder}
                                        className="flex-1 overflow-y-auto px-6 py-6"
                                    >
                                        <button
                                            type="button"
                                            onClick={() => {
                                                setStep('cart');
                                                setErrors({});
                                                setNotice(null);
                                            }}
                                            className="mb-6 text-[10px] uppercase tracking-[0.22em] text-black/45 underline underline-offset-4 transition-colors hover:text-black"
                                        >
                                            ← Back to the cart
                                        </button>

                                        <div className="grid gap-4">
                                            <label className="block">
                                                <span className="mb-1.5 block text-[10px] uppercase tracking-[0.22em] text-black/45">
                                                    First name
                                                </span>
                                                <input
                                                    type="text"
                                                    className="field"
                                                    value={form.first_name}
                                                    onChange={(e) => setForm({ ...form, first_name: e.target.value })}
                                                    required
                                                    maxLength={60}
                                                    autoComplete="given-name"
                                                />
                                                {errors.first_name && (
                                                    <span className="mt-1 block text-[11px] text-red-600">
                                                        {errors.first_name[0]}
                                                    </span>
                                                )}
                                            </label>

                                            <label className="block">
                                                <span className="mb-1.5 block text-[10px] uppercase tracking-[0.22em] text-black/45">
                                                    Family name
                                                </span>
                                                <input
                                                    type="text"
                                                    className="field"
                                                    value={form.last_name}
                                                    onChange={(e) => setForm({ ...form, last_name: e.target.value })}
                                                    required
                                                    maxLength={60}
                                                    autoComplete="family-name"
                                                />
                                                {errors.last_name && (
                                                    <span className="mt-1 block text-[11px] text-red-600">
                                                        {errors.last_name[0]}
                                                    </span>
                                                )}
                                            </label>

                                            <label className="block">
                                                <span className="mb-1.5 block text-[10px] uppercase tracking-[0.22em] text-black/45">
                                                    Phone number
                                                </span>
                                                <div className="flex items-stretch">
                                                    <span
                                                        className="flex items-center rounded-l-[2px] border border-r-0 border-black/20 px-3 text-sm text-black/60 select-none"
                                                        style={{ backgroundColor: 'var(--surface)' }}
                                                    >
                                                        +213
                                                    </span>
                                                    <input
                                                        type="tel"
                                                        inputMode="numeric"
                                                        className="field rounded-l-none"
                                                        value={phoneDigits}
                                                        onChange={(e) =>
                                                            setForm({
                                                                ...form,
                                                                phone: e.target.value.replace(/\D/g, '').slice(0, 9),
                                                            })
                                                        }
                                                        placeholder="555 12 34 56"
                                                        required
                                                        pattern="[0-9]{8,9}"
                                                        title="8 or 9 digits after +213"
                                                        autoComplete="tel-national"
                                                    />
                                                </div>
                                                <span className="mt-1 block text-[10px] tracking-[0.06em] text-black/40">
                                                    8 or 9 digits after +213.
                                                </span>
                                                {errors.phone && (
                                                    <span className="mt-1 block text-[11px] text-red-600">
                                                        {errors.phone[0]}
                                                    </span>
                                                )}
                                            </label>

                                            <label className="block">
                                                <span className="mb-1.5 block text-[10px] uppercase tracking-[0.22em] text-black/45">
                                                    Wilaya
                                                </span>
                                                <select
                                                    className="field"
                                                    value={form.wilaya}
                                                    onChange={(e) => setForm({ ...form, wilaya: e.target.value })}
                                                    required
                                                >
                                                    <option value="">Choose your wilaya</option>
                                                    {wilayaList.map((name) => {
                                                        const fee = cart.delivery_prices?.[name];
                                                        return (
                                                            <option key={name} value={name}>
                                                                {fee !== undefined
                                                                    ? `${name} — ${money.format(Number(fee))}`
                                                                    : name}
                                                            </option>
                                                        );
                                                    })}
                                                </select>
                                                {errors.wilaya && (
                                                    <span className="mt-1 block text-[11px] text-red-600">
                                                        {errors.wilaya[0]}
                                                    </span>
                                                )}
                                            </label>
                                        </div>

                                        <p className="mt-6 text-xs leading-relaxed text-black/40">
                                            Payment is collected in cash upon delivery. We only use these details to
                                            confirm your order by phone.
                                        </p>
                                    </form>

                                    <footer className="border-t border-black/10 px-6 py-5">
                                        <div className="mb-1 flex items-center justify-between text-sm text-black/60">
                                            <span>Products</span>
                                            <span>{money.format(cart.total)}</span>
                                        </div>
                                        <div className="mb-4 flex items-center justify-between text-sm text-black/60">
                                            <span>Delivery{form.wilaya ? ` (${form.wilaya})` : ''}</span>
                                            <span>{form.wilaya ? money.format(deliveryPrice) : '—'}</span>
                                        </div>
                                        <div className="mb-4 flex items-center justify-between border-t border-black/10 pt-4">
                                            <span className="text-[10px] uppercase tracking-[0.3em] text-black/40">
                                                Total
                                            </span>
                                            <span className="font-display text-3xl">{money.format(grandTotal)}</span>
                                        </div>
                                        <button
                                            type="submit"
                                            form="checkout-form"
                                            disabled={busy}
                                            className="w-full rounded-full py-3.5 text-[11px] uppercase tracking-[0.26em] text-white transition hover:opacity-90 hover:shadow-lg disabled:opacity-50"
                                            style={{ backgroundColor: 'var(--accent-strong)' }}
                                        >
                                            {busy ? 'Sending…' : 'Confirm my order'}
                                        </button>
                                        {notice && (
                                            <p role="alert" className="mt-3 text-center text-[11px] text-red-600">
                                                {notice}
                                            </p>
                                        )}
                                    </footer>
                                </>
                            ) : (
                                <>
                                    <div className="flex-1 overflow-y-auto px-6 py-5">
                                        {cart.items.length === 0 ? (
                                            <div className="flex h-full flex-col items-center justify-center gap-3 text-center">
                                                <p className="font-display text-2xl font-light">Your cart is empty</p>
                                                <p className="max-w-[24ch] text-sm text-black/50">
                                                    Choose the male or the female edition to begin.
                                                </p>
                                                <button
                                                    type="button"
                                                    onClick={close}
                                                    className="mt-3 rounded-full border border-black/20 px-6 py-2.5 text-[10px] uppercase tracking-[0.22em] transition-colors hover:border-black"
                                                >
                                                    Explore collection
                                                </button>
                                            </div>
                                        ) : (
                                            <>
                                                {cart.items.length > 1 && (
                                                    <div className="mb-4 flex justify-end">
                                                        <button
                                                            type="button"
                                                            disabled={busy}
                                                            onClick={clearCart}
                                                            className="text-[10px] uppercase tracking-[0.2em] text-black/40 transition-colors hover:text-red-600 disabled:opacity-40"
                                                        >
                                                            Clear all
                                                        </button>
                                                    </div>
                                                )}

                                                <ul className="flex flex-col gap-6">
                                                    {cart.items.map((item) => {
                                                        const isItemBusy = busy && pendingId === item.id;
                                                        const maxStock = Math.min(99, Number(item.stock ?? 99));

                                                        return (
                                                            <li
                                                                key={item.id}
                                                                className={`flex gap-4 transition-opacity duration-200 ${isItemBusy ? 'opacity-60' : ''}`}
                                                            >
                                                                <img
                                                                    src={item.image}
                                                                    alt={item.name}
                                                                    className="h-24 w-20 rounded-sm object-cover"
                                                                    style={{ backgroundColor: 'var(--accent-soft)' }}
                                                                />
                                                                <div className="flex flex-1 flex-col">
                                                                    <div className="flex justify-between gap-3">
                                                                        <p className="font-display text-lg leading-tight">
                                                                            {item.name}
                                                                        </p>
                                                                        <p className="whitespace-nowrap text-sm tabular-nums">
                                                                            {money.format(item.line_total)}
                                                                        </p>
                                                                    </div>
                                                                    <p className="mt-1 text-[10px] uppercase tracking-[0.2em] text-black/40">
                                                                        {money.format(item.price)} each
                                                                    </p>

                                                                    <div className="mt-2 flex items-center gap-2">
                                                                        <div className="flex items-center rounded-full border border-black/20">
                                                                            <button
                                                                                type="button"
                                                                                disabled={busy}
                                                                                onClick={() =>
                                                                                    setQuantity(item, item.quantity - 1)
                                                                                }
                                                                                className="flex h-7 w-7 items-center justify-center rounded-l-full text-base leading-none transition-colors hover:bg-black/5 hover:text-black disabled:opacity-40"
                                                                                aria-label={`Remove one ${item.name}`}
                                                                            >
                                                                                −
                                                                            </button>
                                                                            <span className="w-7 text-center text-[12px] tabular-nums">
                                                                                {item.quantity}
                                                                            </span>
                                                                            <button
                                                                                type="button"
                                                                                disabled={busy || item.quantity >= maxStock}
                                                                                onClick={() =>
                                                                                    setQuantity(item, item.quantity + 1)
                                                                                }
                                                                                className="flex h-7 w-7 items-center justify-center rounded-r-full text-base leading-none transition-colors hover:bg-black/5 hover:text-black disabled:opacity-40"
                                                                                aria-label={`Add one ${item.name}`}
                                                                            >
                                                                                +
                                                                            </button>
                                                                        </div>

                                                                        <button
                                                                            type="button"
                                                                            disabled={busy}
                                                                            onClick={() => removeItem(item)}
                                                                            className="ml-auto text-[10px] uppercase tracking-[0.2em] text-black/40 underline underline-offset-4 transition-colors hover:text-black disabled:opacity-40"
                                                                        >
                                                                            Remove
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                            </li>
                                                        );
                                                    })}
                                                </ul>
                                            </>
                                        )}
                                    </div>

                                    <footer className="border-t border-black/10 px-6 py-5">
                                        <div className="flex items-center justify-between">
                                            <span className="text-[10px] uppercase tracking-[0.3em] text-black/40">
                                                Total
                                            </span>
                                            <span className="font-display text-3xl tabular-nums">
                                                {money.format(cart.total)}
                                            </span>
                                        </div>
                                        <p className="mt-2 text-xs text-black/40">
                                            {cart.count} item{cart.count === 1 ? '' : 's'} · pay on delivery
                                        </p>

                                        <button
                                            type="button"
                                            disabled={busy || cart.items.length === 0}
                                            onClick={() => {
                                                setErrors({});
                                                setNotice(null);
                                                setStep('form');
                                            }}
                                            className="mt-4 w-full rounded-full py-3.5 text-[11px] uppercase tracking-[0.26em] text-white transition hover:opacity-90 hover:shadow-lg disabled:opacity-40"
                                            style={{ backgroundColor: 'var(--accent-strong)' }}
                                        >
                                            Confirm the order
                                        </button>

                                        {notice && (
                                            <p
                                                aria-live="polite"
                                                className="mt-3 text-center text-[10px] uppercase tracking-[0.2em] text-black/55"
                                            >
                                                {notice}
                                            </p>
                                        )}
                                    </footer>
                                </>
                            )}
                        </aside>
                    </div>,
                    document.body,
                )}
        </>
    );
}