<!DOCTYPE html>
<html lang="en" data-theme="{{ $defaultTheme }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Élégance — Eau de Parfum</title>
    <meta name="description" content="Élégance: one house, two signatures. A male and a female eau de parfum, 100 ml.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;1,300&family=Handlee&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">

    <style>
        .font-brand {
            font-family: 'Handlee', cursive;
        }
    </style>

    {{-- Apply the saved day/night choice before the page paints --}}
    <script>
        try {
            if (localStorage.getItem('elysee-mode') === 'dark') {
                document.documentElement.dataset.mode = 'dark';
            }
        } catch (error) {
            // Storage is blocked: keep the light page.
        }
    </script>

    {{-- Live reload for the React cart in dev --}}
    @viteReactRefresh
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen overflow-x-hidden antialiased">

    {{-- Header --}}
    <header class="sticky top-0 z-40 border-b border-black/5 bg-white/85 backdrop-blur-md">
        <div class="mx-auto flex max-w-6xl items-center justify-between gap-6 px-6 py-5 lg:px-10">
            <a href="/" class="font-brand text-3xl tracking-[0.12em] leading-none">Élégance</a>

            <nav class="hidden items-center gap-9 text-[10px] uppercase tracking-[0.28em] text-black/50 md:flex">
                <a href="#collection" class="transition-colors hover:text-black">The Collection</a>
                <a href="#house" class="transition-colors hover:text-black">The House</a>
                <a href="#notes" class="transition-colors hover:text-black">Notes</a>
            </nav>

            <div class="flex items-center gap-2">
                <button
                    id="mode-toggle"
                    type="button"
                    class="flex h-10 w-10 items-center justify-center rounded-full border border-black/15 transition-colors hover:border-black/40"
                    aria-label="Switch between day and night mode"
                    aria-pressed="false"
                >
                    <svg class="mode-icon-moon h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" aria-hidden="true">
                        <path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8Z" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <svg class="mode-icon-sun h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" aria-hidden="true">
                        <circle cx="12" cy="12" r="4" />
                        <path d="M12 2v2M12 20v2M2 12h2M20 12h2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M19.1 4.9l-1.4 1.4M6.3 17.7l-1.4 1.4" stroke-linecap="round" />
                    </svg>
                </button>

                <div id="cart-root" data-wilayas='@json($wilayas)'></div>
            </div>
        </div>
    </header>

    <main>
        {{-- Hero --}}
        <section class="relative mx-auto max-w-6xl overflow-hidden px-6 pb-16 pt-14 lg:px-10 lg:pb-24 lg:pt-20">
            <div
                class="theme-tint-soft pointer-events-none absolute -right-24 top-4 hidden h-[520px] w-[520px] rounded-full opacity-90 md:block lg:right-10"
                aria-hidden="true"
            ></div>

            <div class="relative grid items-center gap-14 lg:grid-cols-[1.05fr_1fr]">
                <div class="animate-rise">
                    <p class="mb-6 flex items-center gap-3 text-[10px] uppercase tracking-[0.34em] text-black/45">
                        <span class="theme-tint h-px w-10"></span>
                        Eau de Parfum · 100 ml
                    </p>

                    <h1 class="font-display text-5xl leading-[0.95] font-light sm:text-6xl lg:text-7xl">
                        One house.<br>
                        <em class="italic">Two</em> signatures.
                    </h1>

                    <p class="mt-7 max-w-[46ch] text-[15px] leading-relaxed text-black/55">
                        <span class="font-brand text-lg text-black/80">Élégance</span> is built on a single idea: the same quiet elegance, worn two ways.
                        Choose the male edition or the female edition. The room changes colour with you.
                    </p>

                    <div class="mt-9 flex flex-wrap items-center gap-x-10 gap-y-5">
                        <a
                            href="#collection"
                            class="theme-tint inline-flex items-center gap-3 rounded-full border border-black/10 px-8 py-4 text-[10px] uppercase tracking-[0.28em] transition-transform duration-500 hover:-translate-y-0.5"
                        >
                            Shop the pair
                            <span aria-hidden="true">→</span>
                        </a>
                        <div class="text-[11px] uppercase tracking-[0.22em] text-black/40">
                            From $120 · Free shipping
                        </div>
                    </div>

                    <dl class="mt-14 grid max-w-md grid-cols-3 gap-6 border-t border-black/10 pt-6 text-[11px] tracking-[0.06em] text-black/50">
                        <div>
                            <dt class="text-[9px] uppercase tracking-[0.26em] text-black/35">Composed in</dt>
                            <dd class="mt-1 text-black/70">Grasse, France</dd>
                        </div>
                        <div>
                            <dt class="text-[9px] uppercase tracking-[0.26em] text-black/35">Concentration</dt>
                            <dd class="mt-1 text-black/70">Eau de Parfum</dd>
                        </div>
                        <div>
                            <dt class="text-[9px] uppercase tracking-[0.26em] text-black/35">Longevity</dt>
                            <dd class="mt-1 text-black/70">8–10 hours</dd>
                        </div>
                    </dl>
                </div>

                <div class="relative animate-spread">
                    <div class="theme-tint absolute inset-x-6 bottom-6 top-10 rounded-sm transition-colors duration-700" aria-hidden="true"></div>

                    <div class="relative grid grid-cols-2 gap-4">
                        <figure class="animate-float overflow-hidden rounded-sm shadow-[0_30px_60px_-40px_rgba(20,16,15,0.7)]">
                            <img src="{{ asset('images/him.jpg') }}" alt="Élégance pour Homme bottle" class="h-full w-full object-cover" width="880" height="1184">
                        </figure>
                        <figure class="animate-float mt-14 overflow-hidden rounded-sm shadow-[0_30px_60px_-40px_rgba(20,16,15,0.7)]" style="animation-delay: 1.6s">
                            <img src="{{ asset('images/her.jpg') }}" alt="Élégance pour Femme bottle" class="h-full w-full object-cover" width="880" height="1184">
                        </figure>
                    </div>

                    <p class="mt-6 text-center text-[10px] uppercase tracking-[0.3em] text-black/40">
                        Pour Homme &nbsp;·&nbsp; Pour Femme
                    </p>
                </div>
            </div>
        </section>

        {{-- Vue: theme switch + the two products --}}
        <div id="shop-app" data-products='@json($products)'></div>

        {{-- The house --}}
        <section id="house" class="border-y border-black/5">
            <div class="mx-auto grid max-w-6xl gap-12 px-6 py-20 lg:grid-cols-[0.9fr_1.1fr] lg:px-10 lg:py-28">
                <div data-reveal>
                    <p class="mb-3 text-[10px] uppercase tracking-[0.32em] text-black/40">The House</p>
                    <h2 class="font-display text-4xl leading-[1.05] font-light md:text-5xl">
                        Clean light,<br>quiet trails.
                    </h2>
                </div>

                <div class="grid gap-10 sm:grid-cols-2" data-reveal>
                    <p class="text-[15px] leading-relaxed text-black/60">
                        We work with two perfumers and a small lab outside Grasse. Every batch rests for six weeks
                        before it is bottled. Nothing is rushed, nothing is loud.
                    </p>
                    <p class="text-[15px] leading-relaxed text-black/60">
                        The bottles are heavy glass with a matte cap, made to be refilled. The white box is
                        uncoated paper, printed in one ink.
                    </p>
                </div>
            </div>
        </section>

        {{-- Notes --}}
        <section id="notes" class="mx-auto max-w-6xl px-6 py-20 lg:px-10 lg:py-28">
            <div class="mb-12 text-center" data-reveal>
                <p class="mb-3 text-[10px] uppercase tracking-[0.32em] text-black/40">The Notes</p>
                <h2 class="font-display text-4xl font-light md:text-5xl">What stays on the skin</h2>
            </div>

            <div class="grid gap-px overflow-hidden rounded-sm border border-black/10 bg-black/10 md:grid-cols-3">
                @foreach ([
                    ['01', 'Opening', 'Bergamot and pink pepper. Bright, dry, and gone in twenty minutes.'],
                    ['02', 'Heart', 'Iris for her, vetiver for him. The character of each edition lives here.'],
                    ['03', 'Base', 'White musk, amber and cedar. Warm skin, close to the body, all evening.'],
                ] as [$num, $title, $text])
                    <article class="bg-white p-8 lg:p-10" data-reveal>
                        <p class="mb-6 text-[10px] tracking-[0.3em] text-black/30">{{ $num }}</p>
                        <h3 class="mb-3 font-display text-2xl font-light">{{ $title }}</h3>
                        <p class="text-sm leading-relaxed text-black/55">{{ $text }}</p>
                    </article>
                @endforeach
            </div>
        </section>
    </main>

    <footer class="border-t border-black/10">
        <div class="mx-auto flex max-w-6xl flex-col gap-6 px-6 py-10 text-[10px] uppercase tracking-[0.26em] text-black/40 sm:flex-row sm:items-center sm:justify-between lg:px-10">
            <p class="font-brand text-2xl normal-case tracking-[0.12em] text-black">Élégance</p>
            <p>© {{ date('Y') }} <span class="font-brand text-sm normal-case tracking-[0.08em]">Élégance</span> Parfums</p>
            <p>Composed in Grasse</p>
        </div>
    </footer>
</body>
</html>
