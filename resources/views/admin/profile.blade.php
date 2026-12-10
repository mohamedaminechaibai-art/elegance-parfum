@extends('admin.layout')

@section('content')
<div class="max-w-xl mx-auto p-6">
    <h1 class="text-2xl font-semibold mb-6">Admin Security &amp; Credentials</h1>

    @if (session('status'))
        <div class="mb-4 p-3 rounded bg-emerald-500/15 border border-emerald-500/40 text-emerald-300 text-sm">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('admin.profile.update') }}" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-medium mb-1" for="name">Name</label>
            <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required
                   class="w-full rounded border px-3 py-2 bg-transparent">
            @error('name') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium mb-1" for="email">Admin Email</label>
            <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required
                   class="w-full rounded border px-3 py-2 bg-transparent">
            @error('email') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <hr class="my-4 opacity-20">

        <div>
            <label class="block text-sm font-medium mb-1" for="current_password">
                Current Password <span class="text-red-400">*</span>
            </label>
            <input id="current_password" name="current_password" type="password" required autocomplete="current-password"
                   class="w-full rounded border px-3 py-2 bg-transparent">
            @error('current_password') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium mb-1" for="password">
                New Password <span class="text-xs opacity-70">(leave blank to keep current)</span>
            </label>
            <input id="password" name="password" type="password" autocomplete="new-password"
                   class="w-full rounded border px-3 py-2 bg-transparent">
            <p class="text-xs opacity-70 mt-1">Minimum 12 characters with uppercase, lowercase, number, and symbol.</p>
            @error('password') <p class="text-red-400 text-xs mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="block text-sm font-medium mb-1" for="password_confirmation">Confirm New Password</label>
            <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password"
                   class="w-full rounded border px-3 py-2 bg-transparent">
        </div>

        <button type="submit" class="px-5 py-2.5 rounded bg-indigo-600 hover:bg-indigo-500 text-white font-medium">
            Save Credentials
        </button>
    </form>
</div>
@endsection