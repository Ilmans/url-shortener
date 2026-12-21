<x-app-layout title="Admin">
    <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-end">
        <div>
            <h1 class="text-[2rem] font-semibold tracking-[-0.055em] text-white sm:text-[2.35rem]">Admin workspace.</h1>
            <p class="mt-2 max-w-[65ch] text-sm leading-6 text-white/50">A clear view of LinkForge accounts, links, and activity.</p>
        </div>
        <a href="{{ route('dashboard') }}" class="inline-flex w-fit items-center gap-2 text-xs font-medium text-white/55 transition hover:text-white">
            <x-icon name="grid" class="h-4 w-4" />
            Back to your links
        </a>
    </div>

    <section class="mt-9 grid grid-cols-1 divide-y divide-white/[0.08] border-y border-white/[0.08] sm:grid-cols-3 sm:divide-x sm:divide-y-0" aria-label="Platform overview">
        <div class="py-5 sm:py-6 sm:pr-7">
            <p class="text-xs text-white/45">Accounts</p>
            <p class="mt-2 text-2xl font-semibold tracking-[-0.04em] tabular-nums">{{ number_format($stats['users']) }}</p>
        </div>
        <div class="py-5 sm:px-7 sm:py-6">
            <p class="text-xs text-white/45">Short links</p>
            <p class="mt-2 text-2xl font-semibold tracking-[-0.04em] tabular-nums">{{ number_format($stats['links']) }}</p>
        </div>
        <div class="py-5 sm:pl-7 sm:py-6">
            <p class="text-xs text-white/45">Recorded clicks</p>
            <p class="mt-2 text-2xl font-semibold tracking-[-0.04em] tabular-nums">{{ number_format($stats['clicks']) }}</p>
        </div>
    </section>

    <div class="mt-10 grid gap-10 xl:grid-cols-[minmax(0,1fr)_minmax(0,1fr)]">
        <section>
            <div class="mb-4 flex items-end justify-between gap-3">
                <div>
                    <h2 class="text-lg font-semibold tracking-[-0.035em]">Accounts</h2>
                    <p class="mt-1 text-xs text-white/45">Registered users and their link totals.</p>
                </div>
                <span class="text-xs text-white/40">{{ $users->total() }} total</span>
            </div>
            <div class="overflow-hidden rounded-xl border border-white/[0.08] bg-[#101214]">
                <div class="grid grid-cols-[minmax(0,1fr)_80px_70px] gap-3 border-b border-white/[0.07] px-4 py-3 text-[10px] font-semibold uppercase tracking-[0.12em] text-white/35 sm:px-5">
                    <span>User</span><span>Role</span><span class="text-right">Links</span>
                </div>
                <div class="divide-y divide-white/[0.07]">
                    @forelse ($users as $user)
                        <div class="grid grid-cols-[minmax(0,1fr)_80px_70px] items-center gap-3 px-4 py-3.5 sm:px-5">
                            <div class="min-w-0">
                                <p class="truncate text-xs font-medium text-white">{{ $user->name }}</p>
                                <p class="mt-1 truncate text-[10px] text-white/40">{{ $user->email }}</p>
                            </div>
                            <span class="text-[10px] {{ $user->is_admin ? 'text-[#d6f19f]' : 'text-white/45' }}">{{ $user->is_admin ? 'Admin' : 'Member' }}</span>
                            <span class="text-right text-xs tabular-nums text-white/70">{{ number_format($user->short_links_count) }}</span>
                        </div>
                    @empty
                        <p class="px-5 py-10 text-center text-xs text-white/45">No accounts yet.</p>
                    @endforelse
                </div>
                @if ($users->hasPages())
                    <div class="border-t border-white/[0.07] px-5 py-3 text-xs text-white/55">{{ $users->links() }}</div>
                @endif
            </div>
        </section>

        <section>
            <div class="mb-4">
                <h2 class="text-lg font-semibold tracking-[-0.035em]">Recently created links</h2>
                <p class="mt-1 text-xs text-white/45">The latest short URLs across all accounts.</p>
            </div>
            <div class="overflow-hidden rounded-xl border border-white/[0.08] bg-[#101214]">
                <div class="grid grid-cols-[minmax(0,1fr)_minmax(90px,0.7fr)_58px] gap-3 border-b border-white/[0.07] px-4 py-3 text-[10px] font-semibold uppercase tracking-[0.12em] text-white/35 sm:px-5">
                    <span>Short link</span><span>Created by</span><span class="text-right">Clicks</span>
                </div>
                <div class="divide-y divide-white/[0.07]">
                    @forelse ($recentLinks as $link)
                        <div class="grid grid-cols-[minmax(0,1fr)_minmax(90px,0.7fr)_58px] items-center gap-3 px-4 py-3.5 sm:px-5">
                            <a href="{{ url('/'.$link->code) }}" target="_blank" rel="noopener noreferrer" class="truncate text-xs font-medium text-[#d6f19f] hover:underline hover:underline-offset-4">{{ url('/'.$link->code) }}</a>
                            <span class="truncate text-[10px] text-white/50">{{ $link->user?->name ?? 'Deleted user' }}</span>
                            <span class="text-right text-xs tabular-nums text-white/70">{{ number_format($link->click_count) }}</span>
                        </div>
                    @empty
                        <p class="px-5 py-10 text-center text-xs text-white/45">No links yet.</p>
                    @endforelse
                </div>
            </div>
        </section>
    </div>
</x-app-layout>
