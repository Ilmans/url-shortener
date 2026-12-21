@props(['title' => 'Dashboard'])

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#090a0b">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}" sizes="any">
    <title>{{ $title }} · LinkForge</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-[#f4f5f2] antialiased">
    <div class="min-h-screen">
        <aside class="fixed inset-y-0 left-0 z-20 hidden w-64 flex-col border-r border-white/[0.07] bg-[#0c0d0f] px-5 py-6 lg:flex">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-2" aria-label="LinkForge dashboard">
                <span class="grid h-9 w-9 place-items-center rounded-xl bg-forge text-[#11150a]">
                    <x-icon name="link" class="h-5 w-5" />
                </span>
                <span class="text-[15px] font-semibold tracking-[-0.035em]">LinkForge</span>
            </a>

            <div class="mt-11 px-3 text-[10px] font-semibold uppercase tracking-[0.18em] text-white/35">Workspace</div>
            <nav class="mt-3 space-y-1" aria-label="Main navigation">
                <a href="{{ route('dashboard') }}" @class([
                    'flex items-center gap-3 rounded-lg px-3 py-2.5 text-[13px] font-medium transition',
                    'bg-white/[0.08] text-white' => request()->routeIs('dashboard'),
                    'text-white/55 hover:bg-white/[0.04] hover:text-white' => ! request()->routeIs('dashboard'),
                ])>
                    <x-icon name="grid" class="h-[17px] w-[17px]" />
                    Overview
                </a>
                <a href="{{ route('dashboard') }}#links" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-[13px] font-medium text-white/55 transition hover:bg-white/[0.04] hover:text-white">
                    <x-icon name="link" class="h-[17px] w-[17px]" />
                    Your links
                </a>
                @if (auth()->user()->is_admin)
                    <a href="{{ route('admin.dashboard') }}" @class([
                        'flex items-center gap-3 rounded-lg px-3 py-2.5 text-[13px] font-medium transition',
                        'bg-white/[0.08] text-white' => request()->routeIs('admin.*'),
                        'text-white/55 hover:bg-white/[0.04] hover:text-white' => ! request()->routeIs('admin.*'),
                    ])>
                        <x-icon name="shield" class="h-[17px] w-[17px]" />
                        Admin
                    </a>
                @endif
            </nav>

            <div class="mt-auto rounded-xl border border-white/[0.07] bg-white/[0.025] p-4">
                <div class="flex items-center gap-3">
                    <div class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-[#252a20] text-xs font-semibold text-forge">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-xs font-medium text-white">{{ auth()->user()->name }}</p>
                        <p class="mt-0.5 truncate text-[11px] text-white/40">{{ auth()->user()->email }}</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="mt-4">
                    @csrf
                    <button class="flex w-full items-center gap-2 rounded-lg px-2 py-2 text-xs text-white/45 transition hover:bg-white/[0.05] hover:text-white">
                        <x-icon name="logout" class="h-4 w-4" />
                        Sign out
                    </button>
                </form>
            </div>
        </aside>

        <div class="border-b border-white/[0.07] bg-[#0c0d0f] px-5 py-3 lg:hidden">
            <div class="flex items-center justify-between">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5">
                    <span class="grid h-8 w-8 place-items-center rounded-lg bg-forge text-[#11150a]">
                        <x-icon name="link" class="h-4 w-4" />
                    </span>
                    <span class="text-sm font-semibold tracking-[-0.035em]">LinkForge</span>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button aria-label="Sign out" class="rounded-lg p-2 text-white/50 hover:bg-white/[0.06] hover:text-white">
                        <x-icon name="logout" class="h-4 w-4" />
                    </button>
                </form>
            </div>
            <nav class="mt-3 flex gap-2 overflow-x-auto pb-1 text-xs" aria-label="Mobile navigation">
                <a href="{{ route('dashboard') }}" class="rounded-md px-2.5 py-1.5 text-white/70 hover:bg-white/[0.06]">Overview</a>
                <a href="{{ route('dashboard') }}#links" class="rounded-md px-2.5 py-1.5 text-white/70 hover:bg-white/[0.06]">Your links</a>
                @if (auth()->user()->is_admin)
                    <a href="{{ route('admin.dashboard') }}" class="rounded-md px-2.5 py-1.5 text-white/70 hover:bg-white/[0.06]">Admin</a>
                @endif
            </nav>
        </div>

        <div class="lg:pl-64">
            <header class="hidden h-[65px] items-center justify-between border-b border-white/[0.07] px-8 lg:flex">
                <div class="flex items-center gap-2 text-xs text-white/45">
                    <span>Workspace</span>
                    <span class="text-white/20">/</span>
                    <span class="text-white/80">{{ $title }}</span>
                </div>
                <div class="flex items-center gap-2 text-xs text-white/45">
                    <span class="h-1.5 w-1.5 rounded-full bg-forge"></span>
                    All systems operational
                </div>
            </header>
            <main class="mx-auto max-w-[1440px] px-5 py-8 sm:px-7 lg:px-10 lg:py-10">
                {{ $slot }}
            </main>
        </div>
    </div>

    <dialog id="qr-dialog" class="m-auto w-[min(92vw,420px)] rounded-2xl border border-white/[0.1] bg-[#111315] p-0 text-white shadow-2xl backdrop:bg-black/75">
        <div class="flex items-start justify-between border-b border-white/[0.08] px-6 py-5">
            <div>
                <h2 class="text-base font-semibold tracking-tight">Link QR code</h2>
                <p id="qr-message" class="mt-1 text-xs text-white/45">Scan to open this short link</p>
            </div>
            <button type="button" data-close-qr aria-label="Close QR code" class="rounded-lg p-1.5 text-white/45 hover:bg-white/[0.06] hover:text-white">
                <x-icon name="close" class="h-4 w-4" />
            </button>
        </div>
        <div class="px-6 py-6">
            <div class="mx-auto grid w-fit place-items-center rounded-xl bg-white p-3">
                <canvas id="qr-canvas" class="block h-64 w-64 max-w-full"></canvas>
            </div>
            <a id="qr-download" href="#" download hidden class="mt-5 flex w-full items-center justify-center gap-2 rounded-lg bg-forge px-4 py-3 text-sm font-semibold text-[#11150a] transition hover:bg-[#d4f889]">
                <x-icon name="arrow" class="h-4 w-4" />
                Download PNG
            </a>
        </div>
    </dialog>
</body>
</html>
