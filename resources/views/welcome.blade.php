<x-marketing-layout>
    <div class="min-h-screen overflow-hidden">
        <header class="relative z-10 mx-auto flex h-[76px] max-w-[1320px] items-center justify-between px-5 sm:px-8">
            <a href="{{ route('home') }}" class="flex items-center gap-3" aria-label="LinkForge home">
                <span class="grid h-9 w-9 place-items-center rounded-xl bg-forge text-[#11150a]">
                    <x-icon name="link" class="h-[18px] w-[18px]" />
                </span>
                <span class="text-[15px] font-semibold tracking-[-0.035em]">LinkForge</span>
            </a>
            <nav class="flex items-center gap-2 sm:gap-5" aria-label="Main navigation">
                <a href="#features" class="hidden text-xs text-white/55 transition hover:text-white sm:inline">Features</a>
                <a href="{{ route('login') }}" class="rounded-lg px-3 py-2 text-xs font-medium text-white/70 transition hover:text-white">Sign in</a>
                <a href="{{ route('register') }}" class="rounded-lg bg-white px-4 py-2.5 text-xs font-semibold text-[#10120d] transition hover:bg-[#e6e9e1]">Get started</a>
            </nav>
        </header>

        <main>
            <section class="relative mx-auto grid max-w-[1320px] items-center gap-16 px-5 pb-24 pt-14 sm:px-8 sm:pt-20 lg:grid-cols-[1.05fr_0.95fr] lg:gap-12 lg:pb-32 lg:pt-24">
                <div class="pointer-events-none absolute -left-56 top-0 h-[540px] w-[540px] rounded-full bg-forge/[0.035] blur-[100px]"></div>
                <div class="relative max-w-[660px] rise-in">
                    <div class="mb-6 inline-flex items-center gap-2 rounded-full border border-white/[0.1] bg-white/[0.025] px-3 py-1.5 text-[11px] font-medium text-white/60">
                        <span class="h-1.5 w-1.5 rounded-full bg-forge"></span>
                        A smarter home for every link
                    </div>
                    <h1 class="max-w-[11ch] text-[3.4rem] font-semibold leading-[0.98] tracking-[-0.075em] text-white sm:text-6xl lg:text-[4.6rem]">
                        Make every link <span class="text-forge">count.</span>
                    </h1>
                    <p class="mt-6 max-w-[55ch] text-base leading-7 text-white/55 sm:text-[17px] sm:leading-8">
                        Turn long URLs into clear, memorable links. Add a QR code, set an expiration, and see the clicks that matter.
                    </p>
                    <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                        <a href="{{ route('register') }}" class="inline-flex h-12 items-center justify-center gap-2 rounded-lg bg-forge px-5 text-sm font-semibold text-[#11150a] transition hover:bg-[#d5f58e]">
                            Create your first link
                            <x-icon name="arrow" class="h-4 w-4" />
                        </a>
                        <a href="{{ route('login') }}" class="inline-flex h-12 items-center justify-center rounded-lg border border-white/[0.12] px-5 text-sm font-medium text-white/75 transition hover:border-white/25 hover:bg-white/[0.035] hover:text-white">Sign in to workspace</a>
                    </div>
                    <p class="mt-5 text-xs text-white/35">Simple to start. Built to keep your links organized.</p>
                </div>

                <div class="relative mx-auto w-full max-w-[560px] lg:ml-auto">
                    <div class="absolute -inset-5 rounded-[28px] border border-white/[0.035]"></div>
                    <div class="relative overflow-hidden rounded-2xl border border-white/[0.1] bg-[#101214] shadow-[0_32px_100px_-42px_rgba(0,0,0,0.9)]">
                        <div class="flex items-center justify-between border-b border-white/[0.08] px-5 py-4">
                            <div class="flex items-center gap-2.5">
                                <span class="grid h-7 w-7 place-items-center rounded-lg bg-forge text-[#11150a]"><x-icon name="link" class="h-3.5 w-3.5" /></span>
                                <span class="text-xs font-semibold text-white/85">LinkForge workspace</span>
                            </div>
                            <span class="rounded-full border border-white/[0.1] px-2.5 py-1 text-[9px] font-medium uppercase tracking-[0.1em] text-white/40">Preview</span>
                        </div>
                        <div class="p-5 sm:p-7">
                            <p class="text-xs font-medium text-white/70">Create a short link</p>
                            <div class="mt-3 flex flex-col gap-2.5 sm:flex-row">
                                <div class="flex h-11 min-w-0 flex-1 items-center gap-2.5 rounded-lg border border-white/[0.1] bg-[#090a0b] px-3.5">
                                    <x-icon name="globe" class="h-4 w-4 shrink-0 text-white/35" />
                                    <span class="truncate text-xs text-white/50">https://yourbrand.com/summer-launch</span>
                                </div>
                                <span class="inline-flex h-11 items-center justify-center gap-2 rounded-lg bg-forge px-4 text-xs font-semibold text-[#11150a]">
                                    <x-icon name="sparkle" class="h-3.5 w-3.5" />
                                    Shorten
                                </span>
                            </div>
                            <div class="mt-6 rounded-xl border border-white/[0.08] bg-[#0c0d0f] p-4 sm:p-5">
                                <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-start">
                                    <div class="min-w-0">
                                        <p class="text-[10px] font-medium uppercase tracking-[0.13em] text-white/35">Your short link</p>
                                        <p class="mt-2 truncate text-sm font-medium text-[#d6f19f]">your-domain/launch</p>
                                        <p class="mt-1 truncate text-[10px] text-white/40">yourbrand.com/summer-launch</p>
                                    </div>
                                    <div class="flex gap-2">
                                        <span class="grid h-9 w-9 place-items-center rounded-lg border border-white/[0.1] text-white/55"><x-icon name="copy" class="h-4 w-4" /></span>
                                        <span class="grid h-9 w-9 place-items-center rounded-lg border border-white/[0.1] text-white/55"><x-icon name="qr" class="h-4 w-4" /></span>
                                    </div>
                                </div>
                                <div class="mt-5 flex items-center gap-5 border-t border-white/[0.07] pt-4">
                                    <div>
                                        <p class="text-[10px] text-white/40">Clicks</p>
                                        <p class="mt-1 text-sm font-medium tabular-nums text-white/80">—</p>
                                    </div>
                                    <div class="h-7 w-px bg-white/[0.08]"></div>
                                    <div>
                                        <p class="text-[10px] text-white/40">Expires</p>
                                        <p class="mt-1 text-sm font-medium text-white/80">Never</p>
                                    </div>
                                    <span class="ml-auto inline-flex items-center gap-1.5 text-[10px] text-white/50"><span class="h-1.5 w-1.5 rounded-full bg-forge"></span>Active</span>
                                </div>
                            </div>
                            <div class="mt-5 flex items-center justify-between gap-3 text-[10px] text-white/35">
                                <span>Custom aliases</span><span class="h-px flex-1 bg-white/[0.08]"></span><span>QR ready</span><span class="h-px flex-1 bg-white/[0.08]"></span><span>Click insights</span>
                            </div>
                        </div>
                    </div>
                    <div class="absolute -bottom-8 right-8 hidden items-center gap-2 rounded-lg border border-white/[0.1] bg-[#17191b] px-3.5 py-2.5 text-[11px] text-white/70 shadow-xl sm:flex">
                        <x-icon name="check" class="h-3.5 w-3.5 text-forge" />
                        One link. Ready to share.
                    </div>
                </div>
            </section>

            <section id="features" class="border-y border-white/[0.07] bg-[#0c0d0f]">
                <div class="mx-auto max-w-[1320px] px-5 py-16 sm:px-8 sm:py-20">
                    <div class="grid gap-10 lg:grid-cols-[0.8fr_1.2fr] lg:gap-16">
                        <div>
                            <h2 class="max-w-[12ch] text-3xl font-semibold leading-tight tracking-[-0.055em] sm:text-4xl">Every link has a little more behind it.</h2>
                            <p class="mt-4 max-w-[45ch] text-sm leading-6 text-white/50">The useful details stay close, from the first share to the latest click.</p>
                        </div>
                        <div class="divide-y divide-white/[0.08]">
                            <article class="grid gap-3 py-5 first:pt-0 sm:grid-cols-[44px_1fr] sm:gap-5">
                                <span class="grid h-9 w-9 place-items-center rounded-lg border border-white/[0.1] text-forge"><x-icon name="link" class="h-4 w-4" /></span>
                                <div>
                                    <h3 class="text-sm font-semibold">Short URLs, your way</h3>
                                    <p class="mt-1.5 max-w-[60ch] text-xs leading-5 text-white/50">Generate a clean link automatically or claim a custom alias that’s easier to recognize and share.</p>
                                </div>
                            </article>
                            <article class="grid gap-3 py-5 sm:grid-cols-[44px_1fr] sm:gap-5">
                                <span class="grid h-9 w-9 place-items-center rounded-lg border border-white/[0.1] text-forge"><x-icon name="qr" class="h-4 w-4" /></span>
                                <div>
                                    <h3 class="text-sm font-semibold">QR codes, ready to download</h3>
                                    <p class="mt-1.5 max-w-[60ch] text-xs leading-5 text-white/50">Turn any short link into a scannable QR code and save it as a PNG for print or digital use.</p>
                                </div>
                            </article>
                            <article class="grid gap-3 py-5 sm:grid-cols-[44px_1fr] sm:gap-5">
                                <span class="grid h-9 w-9 place-items-center rounded-lg border border-white/[0.1] text-forge"><x-icon name="chart" class="h-4 w-4" /></span>
                                <div>
                                    <h3 class="text-sm font-semibold">Clicks with context</h3>
                                    <p class="mt-1.5 max-w-[60ch] text-xs leading-5 text-white/50">See link totals, recent activity, and referrer domains without storing visitors’ IP addresses.</p>
                                </div>
                            </article>
                            <article class="grid gap-3 py-5 pb-0 sm:grid-cols-[44px_1fr] sm:gap-5">
                                <span class="grid h-9 w-9 place-items-center rounded-lg border border-white/[0.1] text-forge"><x-icon name="clock" class="h-4 w-4" /></span>
                                <div>
                                    <h3 class="text-sm font-semibold">Expiration when you need it</h3>
                                    <p class="mt-1.5 max-w-[60ch] text-xs leading-5 text-white/50">Set a date for time-sensitive links. Expired links stop redirecting and explain what happened.</p>
                                </div>
                            </article>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <footer class="mx-auto flex max-w-[1320px] flex-col gap-3 px-5 py-7 text-[11px] text-white/35 sm:flex-row sm:items-center sm:justify-between sm:px-8">
            <a href="{{ route('home') }}" class="flex items-center gap-2 font-medium text-white/55">
                <span class="grid h-6 w-6 place-items-center rounded-md bg-forge text-[#11150a]"><x-icon name="link" class="h-3.5 w-3.5" /></span>
                LinkForge
            </a>
            <span>Simple links. Clearer signals.</span>
        </footer>
    </div>
</x-marketing-layout>
