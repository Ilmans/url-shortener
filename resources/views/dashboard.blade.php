<x-app-layout title="Overview">
    <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-end">
        <div>
            <h1 class="text-[2rem] font-semibold tracking-[-0.055em] text-white sm:text-[2.35rem]">Your links, at a glance.</h1>
            <p class="mt-2 max-w-[65ch] text-sm leading-6 text-white/50">Create a short link, share it anywhere, and see how it performs.</p>
        </div>
        <p class="text-xs text-white/40">{{ now()->format('l, F j') }}</p>
    </div>

    @if (session('status'))
        <div role="status" class="mt-7 flex items-center gap-2 rounded-lg border border-forge/20 bg-forge/[0.07] px-4 py-3 text-sm text-[#d9f4a8]">
            <x-icon name="check" class="h-4 w-4 shrink-0" />
            {{ session('status') }}
        </div>
    @endif

    <section class="mt-8 rounded-2xl border border-white/[0.09] bg-[#101214] p-5 sm:p-7" aria-labelledby="create-link-heading">
        <div class="mb-5 flex items-start justify-between gap-4">
            <div>
                <h2 id="create-link-heading" class="text-base font-semibold tracking-[-0.025em]">Create a short link</h2>
                <p class="mt-1 text-xs text-white/45">Paste a destination. Give it a custom name if you like.</p>
            </div>
            <span class="hidden rounded-full border border-white/[0.09] px-2.5 py-1 text-[10px] font-medium uppercase tracking-[0.12em] text-white/45 sm:inline-flex">New link</span>
        </div>

        <form method="POST" action="{{ route('links.store') }}" class="grid gap-4 lg:grid-cols-[minmax(0,1fr)_minmax(230px,0.62fr)_auto] lg:items-end">
            @csrf
            <div>
                <label for="destination_url" class="mb-2 block text-xs font-medium text-white/70">Destination URL</label>
                <div class="relative">
                    <x-icon name="globe" class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-white/35" />
                    <input id="destination_url" name="destination_url" type="url" value="{{ old('destination_url') }}" required maxlength="2048" placeholder="https://example.com/your-long-url" class="h-11 w-full rounded-lg border border-white/[0.11] bg-[#090a0b] pl-10 pr-3 text-sm text-white placeholder:text-white/30 transition focus:border-forge/60 focus:outline-none focus:ring-2 focus:ring-forge/15">
                </div>
                @error('destination_url')
                    <p class="mt-1.5 text-xs text-rose-300">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="custom_alias" class="mb-2 block text-xs font-medium text-white/70">Custom alias <span class="font-normal text-white/35">· optional</span></label>
                <div class="flex h-11 overflow-hidden rounded-lg border border-white/[0.11] bg-[#090a0b] focus-within:border-forge/60 focus-within:ring-2 focus-within:ring-forge/15">
                    <span class="flex shrink-0 items-center border-r border-white/[0.08] px-3 text-xs text-white/40">{{ rtrim(url('/'), '/') }}/</span>
                    <input id="custom_alias" name="custom_alias" value="{{ old('custom_alias') }}" maxlength="50" placeholder="your-name" class="min-w-0 flex-1 bg-transparent px-3 text-sm text-white placeholder:text-white/30 focus:outline-none">
                </div>
                @error('custom_alias')
                    <p class="mt-1.5 text-xs text-rose-300">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="inline-flex h-11 items-center justify-center gap-2 rounded-lg bg-forge px-5 text-sm font-semibold text-[#11150a] transition hover:bg-[#d5f58e] focus-visible:outline-offset-2">
                <x-icon name="plus" class="h-4 w-4" />
                Shorten URL
            </button>

            <div class="lg:col-span-3">
                <details class="group">
                    <summary class="inline-flex cursor-pointer list-none items-center gap-2 text-xs font-medium text-white/45 transition hover:text-white/75">
                        <x-icon name="clock" class="h-3.5 w-3.5" />
                        Add an expiration date
                        <x-icon name="chevron" class="h-3.5 w-3.5 transition group-open:rotate-180" />
                    </summary>
                    <div class="mt-3 max-w-xs">
                        <label for="expires_at" class="mb-2 block text-xs font-medium text-white/60">Link expires at</label>
                        <input id="expires_at" name="expires_at" type="datetime-local" value="{{ old('expires_at') }}" min="{{ now()->format('Y-m-d\TH:i') }}" class="h-10 w-full rounded-lg border border-white/[0.11] bg-[#090a0b] px-3 text-sm text-white [color-scheme:dark] focus:border-forge/60 focus:outline-none focus:ring-2 focus:ring-forge/15">
                        @error('expires_at')
                            <p class="mt-1.5 text-xs text-rose-300">{{ $message }}</p>
                        @enderror
                    </div>
                </details>
            </div>
        </form>
    </section>

    <section class="mt-8 grid grid-cols-1 divide-y divide-white/[0.08] border-y border-white/[0.08] sm:grid-cols-3 sm:divide-x sm:divide-y-0" aria-label="Link overview">
        <div class="py-5 sm:py-6 sm:pr-7">
            <p class="text-xs text-white/45">Total links</p>
            <p class="mt-2 text-2xl font-semibold tracking-[-0.04em] tabular-nums">{{ number_format($stats['links']) }}</p>
        </div>
        <div class="py-5 sm:px-7 sm:py-6">
            <p class="text-xs text-white/45">Total clicks</p>
            <p class="mt-2 text-2xl font-semibold tracking-[-0.04em] tabular-nums">{{ number_format($stats['clicks']) }}</p>
        </div>
        <div class="py-5 sm:pl-7 sm:py-6">
            <p class="text-xs text-white/45">Active links</p>
            <p class="mt-2 text-2xl font-semibold tracking-[-0.04em] tabular-nums">{{ number_format($stats['active']) }}</p>
        </div>
    </section>

    <section class="mt-9 grid gap-8 xl:grid-cols-[minmax(0,1.55fr)_minmax(280px,0.8fr)]">
        <div class="min-w-0">
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                <div>
                    <h2 class="text-lg font-semibold tracking-[-0.035em]">Recent activity</h2>
                    <p class="mt-1 text-xs text-white/45">Clicks across your links over the last seven days.</p>
                </div>
                <span class="text-xs text-white/40">Last 7 days</span>
            </div>
            @php($maxClicks = max(1, (int) $chart->max('count')))
            <div class="mt-5 rounded-xl border border-white/[0.08] bg-[#101214] px-4 pb-4 pt-5 sm:px-5">
                <div class="flex h-36 items-end gap-2 sm:gap-4" role="img" aria-label="Daily clicks over the last seven days">
                    @foreach ($chart as $day)
                        @php($height = $day['count'] > 0 ? max(12, (int) round($day['count'] / $maxClicks * 100)) : 5)
                        <div class="flex h-full min-w-0 flex-1 flex-col items-center justify-end gap-2">
                            <span class="text-[10px] tabular-nums text-white/45">{{ $day['count'] ?: '' }}</span>
                            <div class="w-full rounded-t-sm {{ $day['count'] > 0 ? 'bg-forge/80' : 'bg-white/[0.08]' }}" style="height: {{ $height }}%"></div>
                            <span class="text-[10px] text-white/40">{{ $day['label'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="min-w-0">
            <div class="flex items-end justify-between gap-3">
                <div>
                    <h2 class="text-lg font-semibold tracking-[-0.035em]">Your links</h2>
                    <p class="mt-1 text-xs text-white/45">Manage and share your short URLs.</p>
                </div>
                <span class="text-xs tabular-nums text-white/40">{{ $links->total() }} total</span>
            </div>
            <form method="GET" action="{{ route('dashboard') }}" class="relative mt-4">
                <x-icon name="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-white/35" />
                <input type="search" name="q" value="{{ $search }}" placeholder="Search aliases or destinations" aria-label="Search links" class="h-10 w-full rounded-lg border border-white/[0.09] bg-[#101214] pl-9 pr-3 text-xs text-white placeholder:text-white/35 focus:border-forge/50 focus:outline-none focus:ring-2 focus:ring-forge/10">
            </form>
        </div>
    </section>

    <section id="links" class="mt-4 overflow-hidden rounded-xl border border-white/[0.08] bg-[#101214]">
        @if ($links->isEmpty())
            <div class="px-5 py-14 text-center sm:py-16">
                <span class="mx-auto grid h-11 w-11 place-items-center rounded-xl border border-white/[0.1] bg-white/[0.03] text-white/55">
                    <x-icon name="link" class="h-5 w-5" />
                </span>
                <h3 class="mt-4 text-sm font-semibold text-white">{{ $search ? 'No links match that search.' : 'Your first link starts here.' }}</h3>
                <p class="mx-auto mt-1.5 max-w-sm text-xs leading-5 text-white/45">{{ $search ? 'Try a different alias or destination URL.' : 'Paste a destination above to create a short, shareable URL.' }}</p>
            </div>
        @else
            <div class="hidden grid-cols-[minmax(180px,1.2fr)_minmax(160px,1fr)_70px_100px_116px] gap-5 border-b border-white/[0.07] px-5 py-3 text-[10px] font-semibold uppercase tracking-[0.12em] text-white/35 md:grid">
                <span>Short link</span>
                <span>Destination</span>
                <span>Clicks</span>
                <span>Expires</span>
                <span class="text-right">Actions</span>
            </div>
            <div class="divide-y divide-white/[0.07]">
                @foreach ($links as $link)
                    @php($shortUrl = url('/'.$link->code))
                    <div class="grid gap-3 px-4 py-4 sm:px-5 md:grid-cols-[minmax(180px,1.2fr)_minmax(160px,1fr)_70px_100px_116px] md:items-center md:gap-5">
                        <div class="min-w-0">
                            <div class="flex items-center gap-2">
                                <a href="{{ $shortUrl }}" target="_blank" rel="noopener noreferrer" class="truncate text-sm font-medium text-[#d6f19f] underline decoration-transparent underline-offset-4 transition hover:decoration-current">{{ $shortUrl }}</a>
                                <a href="{{ $shortUrl }}" target="_blank" rel="noopener noreferrer" aria-label="Open {{ $link->code }}" class="shrink-0 text-white/35 hover:text-white"><x-icon name="external" class="h-3.5 w-3.5" /></a>
                            </div>
                            <p class="mt-1 truncate text-[11px] text-white/40 md:hidden">{{ $link->destination_url }}</p>
                        </div>
                        <p class="hidden truncate text-xs text-white/55 md:block" title="{{ $link->destination_url }}">{{ $link->destination_url }}</p>
                        <div class="flex items-center justify-between text-xs md:block">
                            <span class="text-white/40 md:hidden">Clicks</span>
                            <span class="font-medium tabular-nums text-white">{{ number_format($link->click_count) }}</span>
                        </div>
                        <div class="flex items-center justify-between text-xs md:block">
                            <span class="text-white/40 md:hidden">Expires</span>
                            @if ($link->expires_at)
                                <span class="{{ $link->isExpired() ? 'text-rose-300' : 'text-white/50' }}">{{ $link->isExpired() ? 'Expired' : $link->expires_at->format('M j, Y') }}</span>
                            @else
                                <span class="text-white/35">Never</span>
                            @endif
                        </div>
                        <div class="flex items-center gap-1.5 border-t border-white/[0.06] pt-3 md:justify-end md:border-0 md:pt-0">
                            <button type="button" data-copy="{{ $shortUrl }}" data-label="Copy" aria-label="Copy {{ $link->code }}" class="inline-flex h-8 items-center gap-1.5 rounded-md border border-white/[0.09] px-2.5 text-[11px] font-medium text-white/65 transition hover:bg-white/[0.06] hover:text-white">
                                <x-icon name="copy" class="h-3.5 w-3.5" />
                                Copy
                            </button>
                            <button type="button" data-qr-url="{{ $shortUrl }}" data-qr-alias="{{ $link->code }}" aria-label="Generate QR code for {{ $link->code }}" class="grid h-8 w-8 place-items-center rounded-md border border-white/[0.09] text-white/65 transition hover:bg-white/[0.06] hover:text-white">
                                <x-icon name="qr" class="h-4 w-4" />
                            </button>
                            <form method="POST" action="{{ route('links.destroy', $link) }}" onsubmit="return confirm('Delete this short link? Its click history will also be removed.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" aria-label="Delete {{ $link->code }}" class="grid h-8 w-8 place-items-center rounded-md border border-white/[0.09] text-white/45 transition hover:border-rose-300/30 hover:bg-rose-300/[0.08] hover:text-rose-200">
                                    <x-icon name="trash" class="h-3.5 w-3.5" />
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
            @if ($links->hasPages())
                <div class="border-t border-white/[0.07] px-5 py-3 text-xs text-white/55">
                    {{ $links->links() }}
                </div>
            @endif
        @endif
    </section>
</x-app-layout>
