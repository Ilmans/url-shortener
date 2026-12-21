<x-marketing-layout title="Link expired">
    <main class="grid min-h-screen place-items-center px-5 py-12">
        <section class="max-w-md text-center">
            <span class="mx-auto grid h-12 w-12 place-items-center rounded-xl border border-white/[0.1] bg-white/[0.03] text-white/60">
                <x-icon name="clock" class="h-5 w-5" />
            </span>
            <h1 class="mt-6 text-2xl font-semibold tracking-[-0.05em]">This link has expired.</h1>
            <p class="mt-2 text-sm leading-6 text-white/50">The person who shared this link set an expiration date. Ask them for an updated URL.</p>
            <a href="{{ route('home') }}" class="mt-6 inline-flex items-center gap-2 text-sm font-medium text-forge underline decoration-forge/30 underline-offset-4 hover:decoration-forge">
                Go to LinkForge
                <x-icon name="arrow" class="h-4 w-4" />
            </a>
        </section>
    </main>
</x-marketing-layout>
