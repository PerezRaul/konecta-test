@extends('layouts.app')

@section('title', 'Sign in')

@section('content')
    <main class="mx-auto flex min-h-screen max-w-7xl items-center justify-center px-5 py-10 sm:px-8">
        <section class="w-full max-w-md rounded-3xl border border-white/10 bg-slate-900/80 p-6 shadow-2xl shadow-black/30 backdrop-blur sm:p-9">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-3 text-sm font-semibold tracking-wide text-white">
                <span class="grid size-10 place-items-center rounded-xl bg-indigo-400 text-lg font-black text-slate-950">K</span>
                <span>{{ config('app.name') }}</span>
            </a>

            <div class="mb-8 mt-10">
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-indigo-300">Welcome back</p>
                <h1 class="mt-3 text-3xl font-semibold tracking-tight text-white">Sign in to your account</h1>
            </div>

            <form method="POST" action="{{ route('login.store') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="mb-2 block text-sm font-medium text-slate-200">Email address</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus
                        class="w-full rounded-xl border border-slate-700 bg-slate-950/70 px-4 py-3 text-white outline-none transition placeholder:text-slate-500 focus:border-indigo-400 focus:ring-4 focus:ring-indigo-400/10"
                        placeholder="you@example.com">
                    @error('email') <p class="mt-2 text-sm text-rose-300">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="password" class="mb-2 block text-sm font-medium text-slate-200">Password</label>
                    <input id="password" name="password" type="password" autocomplete="current-password" required
                        class="w-full rounded-xl border border-slate-700 bg-slate-950/70 px-4 py-3 text-white outline-none transition placeholder:text-slate-500 focus:border-indigo-400 focus:ring-4 focus:ring-indigo-400/10"
                        placeholder="Your password">
                    @error('password') <p class="mt-2 text-sm text-rose-300">{{ $message }}</p> @enderror
                </div>

                <label for="remember" class="flex items-center gap-3 text-sm text-slate-300">
                    <input id="remember" name="remember" type="checkbox" value="1"
                        class="size-4 rounded border-slate-600 bg-slate-950 text-indigo-400 focus:ring-indigo-400">
                    Remember me
                </label>

                <button type="submit"
                    class="flex w-full items-center justify-center rounded-xl bg-indigo-400 px-5 py-3.5 font-semibold text-slate-950 transition hover:bg-indigo-300 focus:outline-none focus:ring-4 focus:ring-indigo-300/30">
                    Sign in
                </button>
            </form>

            <p class="mt-7 text-center text-sm text-slate-400">
                New here?
                <a href="{{ route('register') }}" class="font-semibold text-indigo-300 hover:text-indigo-200">Create an account</a>
            </p>
        </section>
    </main>
@endsection
