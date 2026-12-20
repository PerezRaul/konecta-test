<main class="mx-auto min-h-screen max-w-7xl px-5 py-8 sm:px-8 lg:px-12">
    <header class="flex items-center justify-between border-b border-white/10 pb-6">
        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-3 text-sm font-semibold tracking-wide text-white">
            <span class="grid size-10 place-items-center rounded-xl bg-indigo-400 text-lg font-black text-slate-950">K</span>
            <span>{{ config('app.name') }}</span>
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="rounded-lg px-4 py-2 text-sm font-medium text-slate-300 transition hover:bg-white/10 hover:text-white">
                Sign out
            </button>
        </form>
    </header>

    <section class="py-12 sm:py-16">
        <p class="text-sm font-semibold uppercase tracking-[0.2em] text-indigo-300">Your workspace</p>
        <h1 class="mt-3 text-3xl font-semibold tracking-tight text-white sm:text-4xl">
            Welcome back, {{ auth()->user()->name }}.
        </h1>
        <p class="mt-3 max-w-2xl text-slate-400">
            Your account is ready. This is your starting point for everything you’ll build with {{ config('app.name') }}.
        </p>

        <div class="mt-10 grid gap-5 md:grid-cols-2">
            <article class="rounded-2xl border border-white/10 bg-slate-900/70 p-6">
                <p class="text-sm font-medium text-slate-400">Account email</p>
                <p class="mt-3 break-all text-lg font-semibold text-white">{{ auth()->user()->email }}</p>
            </article>
            <article class="rounded-2xl border border-white/10 bg-slate-900/70 p-6">
                <p class="text-sm font-medium text-slate-400">Member since</p>
                <p class="mt-3 text-lg font-semibold text-white">{{ auth()->user()->created_at?->format('Y-m-d H:i:s') }}</p>
            </article>
        </div>
    </section>
</main>
