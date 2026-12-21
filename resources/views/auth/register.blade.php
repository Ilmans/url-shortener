<x-marketing-layout title="Create account">
    <main class="relative flex min-h-screen flex-col justify-center overflow-hidden px-5 py-12">
        <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_at_50%_0%,rgba(200,241,105,0.07),transparent_52%)]"></div>
        <a href="{{ route('home') }}" class="relative mx-auto flex items-center gap-3" aria-label="LinkForge home">
            <span class="grid h-10 w-10 place-items-center rounded-xl bg-forge text-[#11150a]"><x-icon name="link" class="h-5 w-5" /></span>
            <span class="text-lg font-semibold tracking-[-0.04em]">LinkForge</span>
        </a>

        <section class="relative mx-auto mt-9 w-full max-w-[420px] rounded-2xl border border-white/[0.09] bg-[#101214] p-6 shadow-[0_24px_70px_-32px_rgba(0,0,0,0.8)] sm:p-8">
            <h1 class="text-2xl font-semibold tracking-[-0.05em]">Make your links work harder.</h1>
            <p class="mt-2 text-sm text-white/50">Create an account to start shortening and tracking links.</p>

            @if ($errors->any())
                <div role="alert" class="mt-5 rounded-lg border border-rose-300/20 bg-rose-300/[0.06] px-3.5 py-3 text-xs leading-5 text-rose-200">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}" class="mt-7 space-y-4">
                @csrf
                <div>
                    <label for="name" class="mb-2 block text-xs font-medium text-white/70">Your name</label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" autocomplete="name" required maxlength="120" autofocus class="h-11 w-full rounded-lg border border-white/[0.11] bg-[#090a0b] px-3.5 text-sm text-white placeholder:text-white/30 focus:border-forge/60 focus:outline-none focus:ring-2 focus:ring-forge/15">
                </div>
                <div>
                    <label for="email" class="mb-2 block text-xs font-medium text-white/70">Email address</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required class="h-11 w-full rounded-lg border border-white/[0.11] bg-[#090a0b] px-3.5 text-sm text-white placeholder:text-white/30 focus:border-forge/60 focus:outline-none focus:ring-2 focus:ring-forge/15">
                </div>
                <div>
                    <label for="password" class="mb-2 block text-xs font-medium text-white/70">Password</label>
                    <input id="password" name="password" type="password" autocomplete="new-password" required class="h-11 w-full rounded-lg border border-white/[0.11] bg-[#090a0b] px-3.5 text-sm text-white focus:border-forge/60 focus:outline-none focus:ring-2 focus:ring-forge/15">
                </div>
                <div>
                    <label for="password_confirmation" class="mb-2 block text-xs font-medium text-white/70">Confirm password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required class="h-11 w-full rounded-lg border border-white/[0.11] bg-[#090a0b] px-3.5 text-sm text-white focus:border-forge/60 focus:outline-none focus:ring-2 focus:ring-forge/15">
                </div>
                <button type="submit" class="mt-2 flex h-11 w-full items-center justify-center gap-2 rounded-lg bg-forge px-4 text-sm font-semibold text-[#11150a] transition hover:bg-[#d5f58e]">
                    Create account
                    <x-icon name="arrow" class="h-4 w-4" />
                </button>
            </form>
        </section>
        <p class="relative mt-6 text-center text-sm text-white/45">Already have an account? <a href="{{ route('login') }}" class="font-medium text-white underline decoration-white/25 underline-offset-4 transition hover:text-forge hover:decoration-forge">Sign in</a></p>
        <a href="{{ route('home') }}" class="relative mx-auto mt-8 text-xs text-white/35 transition hover:text-white/70">Back to home</a>
    </main>
</x-marketing-layout>
