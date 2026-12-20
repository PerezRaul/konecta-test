@extends('layouts.app')

@section('title', 'Create your account')

@section('content')
    <main class="mx-auto flex min-h-screen max-w-7xl items-center px-5 py-10 sm:px-8 lg:px-12">
        <div class="grid w-full items-center gap-12 lg:grid-cols-[1.05fr_0.95fr] lg:gap-20">
            <section class="mx-auto max-w-xl lg:mx-0">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-3 text-sm font-semibold tracking-wide text-white">
                    <span class="grid size-10 place-items-center rounded-xl bg-indigo-400 text-lg font-black text-slate-950 shadow-lg shadow-indigo-950/50">K</span>
                    <span>{{ config('app.name') }}</span>
                </a>

                <p class="mt-14 text-sm font-semibold uppercase tracking-[0.24em] text-indigo-300">A better way to get started</p>
                <p class="mt-6 max-w-lg text-lg leading-8 text-slate-300">
                    Create your account and bring your work, ideas, and next steps together in one clear space.
                </p>
            </section>

            <section class="mx-auto w-full max-w-md rounded-3xl border border-white/10 bg-slate-900/80 p-6 shadow-2xl shadow-black/30 backdrop-blur sm:p-9">
                <div class="mb-8">
                    <h2 class="text-2xl font-semibold text-white">Create your account</h2>
                    <p class="mt-2 text-sm text-slate-400">It takes less than a minute to get started.</p>
                </div>

                <form method="POST" action="{{ route('register.store') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label for="name" class="mb-2 block text-sm font-medium text-slate-200">Full name</label>
                        <input id="name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" required autofocus
                            class="w-full rounded-xl border border-slate-700 bg-slate-950/70 px-4 py-3 text-white outline-none transition placeholder:text-slate-500 focus:border-indigo-400 focus:ring-4 focus:ring-indigo-400/10"
                            placeholder="Alex Morgan">
                        @error('name') <p class="mt-2 text-sm text-rose-300">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="email" class="mb-2 block text-sm font-medium text-slate-200">Email address</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required
                            class="w-full rounded-xl border border-slate-700 bg-slate-950/70 px-4 py-3 text-white outline-none transition placeholder:text-slate-500 focus:border-indigo-400 focus:ring-4 focus:ring-indigo-400/10"
                            placeholder="you@example.com">
                        @error('email') <p class="mt-2 text-sm text-rose-300">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="password" class="mb-2 block text-sm font-medium text-slate-200">Password</label>
                        <input id="password" name="password" type="password" autocomplete="new-password" minlength="8" required
                            class="w-full rounded-xl border border-slate-700 bg-slate-950/70 px-4 py-3 text-white outline-none transition placeholder:text-slate-500 focus:border-indigo-400 focus:ring-4 focus:ring-indigo-400/10"
                            placeholder="At least 8 characters">
                        @error('password') <p class="mt-2 text-sm text-rose-300">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="mb-2 block text-sm font-medium text-slate-200">Confirm password</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="8" required
                            class="w-full rounded-xl border border-slate-700 bg-slate-950/70 px-4 py-3 text-white outline-none transition placeholder:text-slate-500 focus:border-indigo-400 focus:ring-4 focus:ring-indigo-400/10"
                            placeholder="Enter your password again">
                    </div>

                    <button type="submit"
                        class="flex w-full items-center justify-center rounded-xl bg-indigo-400 px-5 py-3.5 font-semibold text-slate-950 transition hover:bg-indigo-300 focus:outline-none focus:ring-4 focus:ring-indigo-300/30">
                        Create account
                    </button>
                </form>

                <p class="mt-7 text-center text-sm text-slate-400">
                    Already have an account?
                    <a href="{{ route('login') }}" class="font-semibold text-indigo-300 hover:text-indigo-200">Sign in</a>
                </p>
            </section>
        </div>
    </main>
@endsection
