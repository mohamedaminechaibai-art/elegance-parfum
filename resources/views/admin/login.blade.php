@extends('admin.layout')

@section('title', 'Login')

@section('content')
    <div class="mx-auto max-w-sm">
        <p class="mb-2 text-[10px] uppercase tracking-[0.3em] text-black/40">Private area</p>
        <h1 class="mb-8 font-display text-4xl font-light">Admin login</h1>

        @if ($lockedMinutes > 0)
            <div class="rounded-sm border border-black/15 bg-white p-6 text-sm leading-relaxed">
                Too many tries. The login is locked.
                <span class="mt-2 block text-[11px] uppercase tracking-[0.2em] text-black/50">
                    Try again in {{ $lockedMinutes }} minute{{ $lockedMinutes === 1 ? '' : 's' }}.
                </span>
            </div>
        @else
            <form method="POST" action="{{ route('admin.login.store') }}" class="flex flex-col gap-5 rounded-sm border border-black/10 bg-white p-6">
                @csrf

                <label class="block">
                    <span class="mb-1.5 block text-[10px] uppercase tracking-[0.22em] text-black/45">Email</span>
                    <input type="email" name="email" value="{{ old('email') }}" required
                           class="field" autocomplete="username">
                    @error('email')
                        <span class="mt-1 block text-[11px] text-red-600">{{ $message }}</span>
                    @enderror
                </label>

                <label class="block">
                    <span class="mb-1.5 block text-[10px] uppercase tracking-[0.22em] text-black/45">Password</span>
                    <input type="password" name="password" required class="field" autocomplete="current-password">
                    @error('password')
                        <span class="mt-1 block text-[11px] text-red-600">{{ $message }}</span>
                    @enderror
                </label>

                <label class="block">
                    <span class="mb-1.5 block text-[10px] uppercase tracking-[0.22em] text-black/45">
                        Check that you are human: {{ $captcha['a'] }} + {{ $captcha['b'] }} = ?
                    </span>
                    <input type="number" name="answer" required class="field" inputmode="numeric">
                    @error('answer')
                        <span class="mt-1 block text-[11px] text-red-600">{{ $message }}</span>
                    @enderror
                </label>

                <button type="submit" class="rounded-full bg-black py-3 text-[11px] uppercase tracking-[0.26em] text-white transition-opacity hover:opacity-80">
                    Sign in
                </button>

                <p class="text-center text-[10px] uppercase tracking-[0.2em] text-black/40">
                    3 tries allowed. Then a 5 minute wait.
                </p>
            </form>
        @endif
    </div>
@endsection