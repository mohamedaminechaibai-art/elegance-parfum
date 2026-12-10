<script setup>
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';

const props = defineProps({
    products: { type: Array, required: true },
    currency: { type: String, default: 'USD' },
});

const active = ref(document.documentElement.dataset.theme || 'him');
const addedId = ref(null);
let addedTimer = null;
let themeObserver = null;

const options = [
    { value: 'him', label: 'For Him' },
    { value: 'her', label: 'For Her' },
];

const money = computed(
    () =>
        new Intl.NumberFormat('en-US', {
            style: 'currency',
            currency: props.currency,
            maximumFractionDigits: 0,
        }),
);

function format(price) {
    return money.value.format(Number(price));
}

function parseNotes(notes) {
    if (!notes) return [];
    return String(notes)
        .split(/[,·•|]+/)
        .map((n) => n.trim())
        .filter(Boolean);
}

function isSelected(product) {
    if (active.value === 'her') {
        return product.version === 'her' || product.version === 'she';
    }
    return product.version === active.value;
}

function select(version) {
    const normalized = version === 'she' ? 'her' : version;
    if (!normalized) return;
    active.value = normalized;
    document.documentElement.dataset.theme = normalized;
}

function addToCart(product) {
    if (product.stock < 1) return;

    select(product.version);
    window.dispatchEvent(
        new CustomEvent('cart:add', { detail: { productId: product.id } }),
    );

    addedId.value = product.id;
    window.clearTimeout(addedTimer);
    addedTimer = window.setTimeout(() => {
        if (addedId.value === product.id) addedId.value = null;
    }, 1500);
}

const selectedProduct = computed(
    () => props.products.find((p) => isSelected(p)) || null,
);

onMounted(() => {
    if (!document.documentElement.dataset.theme) {
        document.documentElement.dataset.theme = active.value;
    }

    themeObserver = new MutationObserver(() => {
        const currentTheme = document.documentElement.dataset.theme;
        if (currentTheme && currentTheme !== active.value) {
            active.value = currentTheme;
        }
    });

    themeObserver.observe(document.documentElement, {
        attributes: true,
        attributeFilter: ['data-theme'],
    });
});

onBeforeUnmount(() => {
    window.clearTimeout(addedTimer);
    themeObserver?.disconnect();
});
</script>

<template>
    <section id="collection" class="mx-auto max-w-6xl px-6 py-20 lg:px-10 lg:py-28">
        <!-- Header & Switcher -->
        <div class="mb-12 flex flex-wrap items-end justify-between gap-8">
            <div>
                <p class="mb-3 text-[11px] uppercase tracking-[0.32em] text-black/40">
                    The Collection
                </p>
                <h2 class="font-display text-4xl leading-[1.05] font-light md:text-5xl">
                    Two signatures,<br class="hidden md:block" />
                    one house.
                </h2>
            </div>

            <div
                class="inline-flex rounded-full border border-black/10 bg-white p-1"
                role="tablist"
                aria-label="Choose fragrance edition"
            >
                <button
                    v-for="option in options"
                    :key="option.value"
                    type="button"
                    role="tab"
                    class="rounded-full px-6 py-2.5 text-[11px] uppercase tracking-[0.24em] transition-colors duration-300"
                    :class="
                        active === option.value
                            ? 'font-medium text-black'
                            : 'text-black/45 hover:text-black'
                    "
                    :style="active === option.value ? { backgroundColor: 'var(--accent)' } : {}"
                    :aria-selected="active === option.value"
                    @click="select(option.value)"
                >
                    {{ option.label }}
                </button>
            </div>
        </div>

        <!-- Product Cards Grid -->
        <div class="grid gap-8 md:grid-cols-2">
            <article
                v-for="product in products"
                :key="product.id"
                class="group relative flex cursor-pointer flex-col overflow-hidden rounded-sm border bg-white transition-shadow duration-300"
                :class="
                    isSelected(product)
                        ? 'border-black/30 shadow-xl'
                        : 'border-black/10 hover:border-black/25 hover:shadow-md'
                "
                @click="select(product.version)"
            >
                <!-- Image Stage -->
                <div
                    class="relative aspect-[4/5] overflow-hidden"
                    :style="{
                        backgroundColor: isSelected(product)
                            ? 'var(--accent-soft)'
                            : 'var(--surface)',
                    }"
                >
                    <img
                        :src="product.image"
                        :alt="`${product.name} — ${product.version === 'him' ? 'Pour Homme' : 'Pour Femme'}`"
                        class="absolute inset-0 h-full w-full object-cover"
                    />

                    <!-- Top Status Badges -->
                    <div class="absolute inset-x-4 top-4 flex items-center justify-between gap-2">
                        <span
                            v-if="isSelected(product)"
                            class="rounded-full bg-white/90 px-3.5 py-1 text-[10px] uppercase tracking-[0.22em] text-black shadow-xs"
                        >
                            Selected
                        </span>
                        <span v-else />

                        <span
                            v-if="product.stock > 0 && product.stock <= 5"
                            class="rounded-full bg-amber-950/85 px-3 py-1 text-[10px] uppercase tracking-[0.2em] text-amber-100"
                        >
                            Only {{ product.stock }} left
                        </span>
                        <span
                            v-else-if="product.stock < 1"
                            class="rounded-full bg-black/80 px-3 py-1 text-[10px] uppercase tracking-[0.2em] text-white"
                        >
                            Sold out
                        </span>
                    </div>
                </div>

                <!-- Details & CTA -->
                <div class="flex flex-1 flex-col justify-between p-6 lg:p-8">
                    <div>
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <p class="mb-2 text-[10px] uppercase tracking-[0.3em] text-black/45">
                                    {{ product.version === 'him' ? 'Pour Homme' : 'Pour Femme' }}
                                    · {{ product.volume || '100 ml' }}
                                </p>
                                <h3 class="font-display text-3xl leading-none font-light">
                                    {{ product.name }}
                                </h3>
                            </div>
                            <p class="font-display text-2xl font-light whitespace-nowrap">
                                {{ format(product.price) }}
                            </p>
                        </div>

                        <!-- Fragrance Notes Pills -->
                        <div
                            v-if="parseNotes(product.notes).length"
                            class="mt-5 flex flex-wrap gap-1.5"
                        >
                            <span
                                v-for="note in parseNotes(product.notes)"
                                :key="note"
                                class="rounded-full border border-black/10 px-3 py-1 text-[11px] tracking-[0.06em] text-black/65"
                                :style="
                                    isSelected(product)
                                        ? { backgroundColor: 'var(--accent-soft)' }
                                        : {}
                                "
                            >
                                {{ note }}
                            </span>
                        </div>
                        <p v-else-if="product.notes" class="mt-4 text-sm leading-relaxed text-black/55">
                            {{ product.notes }}
                        </p>
                    </div>

                    <div class="mt-7">
                        <div class="mb-3 flex items-center justify-between text-[10px] uppercase tracking-[0.2em]">
                            <span :class="product.stock > 0 ? 'text-black/45' : 'text-red-600'">
                                {{
                                    product.stock > 5
                                        ? 'In stock · Ready to ship'
                                        : product.stock > 0
                                          ? `${product.stock} bottles remaining`
                                          : 'Currently unavailable'
                                }}
                            </span>
                            <span class="text-black/35">Complimentary samples</span>
                        </div>

                        <button
                            type="button"
                            class="flex w-full items-center justify-center gap-2 rounded-full border py-3.5 text-[11px] uppercase tracking-[0.26em] transition-colors duration-300 disabled:cursor-not-allowed disabled:opacity-40"
                            :class="
                                addedId === product.id
                                    ? 'text-black'
                                    : 'border-black/80 text-black hover:bg-black hover:text-white disabled:hover:bg-transparent disabled:hover:text-black'
                            "
                            :style="
                                addedId === product.id
                                    ? {
                                          backgroundColor: 'var(--accent-strong)',
                                          borderColor: 'var(--accent-strong)',
                                      }
                                    : {}
                            "
                            :disabled="product.stock < 1"
                            @click.stop="addToCart(product)"
                        >
                            {{
                                product.stock < 1
                                    ? 'Sold out'
                                    : addedId === product.id
                                      ? 'Added to cart'
                                      : 'Add to cart'
                            }}
                        </button>
                    </div>
                </div>
            </article>
        </div>

        <!-- Active Edition Indicator -->
        <p
            v-if="selectedProduct"
            class="mt-10 text-center text-[11px] uppercase tracking-[0.22em] text-black/45"
        >
            Active house palette:
            <span class="text-black">
                {{ selectedProduct.name }} ({{ selectedProduct.version === 'him' ? 'Pour Homme' : 'Pour Femme' }})
            </span>
        </p>
    </section>
</template>