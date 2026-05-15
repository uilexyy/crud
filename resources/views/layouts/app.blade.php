<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') — {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz@14..32&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#faf9f7] font-sans text-slate-800 antialiased selection:bg-moss-200/70">

    <div class="relative mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8">
        <header class="relative mb-10 overflow-hidden rounded-3xl border border-white/60 bg-white/70 px-6 py-5 shadow-sm shadow-slate-200/30 backdrop-blur-xl sm:px-8">
            <div class="absolute inset-0 -z-10 bg-gradient-to-r from-moss-50/50 via-white/50 to-white/50"></div>
            <div class="flex items-center justify-between">
                <a href="{{ route('items.index') }}" class="group inline-flex items-center gap-2.5">
                    <span class="flex size-10 items-center justify-center rounded-xl bg-gradient-to-br from-moss-400 to-moss-600 text-base font-bold tracking-tight text-white shadow-sm shadow-moss-200 transition duration-300 group-hover:scale-110 group-hover:shadow-md group-hover:shadow-moss-300">
                        C
                    </span>
                    <div>
                        <span class="text-base font-semibold tracking-tight text-slate-700">CRUD</span>
                        <p class="-mt-0.5 text-[11px] font-medium tracking-wider text-slate-400 uppercase">Items Manager</p>
                    </div>
                </a>
                <nav class="flex items-center gap-3">
                    <a href="{{ route('items.index') }}" class="rounded-xl px-4 py-2.5 text-sm font-medium text-slate-500 transition hover:bg-moss-50 hover:text-moss-700 @if(request()->routeIs('items.index')) bg-moss-50 text-moss-700 @endif">
                        All Items
                    </a>
                    @if (!Auth::check() || !Auth::user()->isAdmin())
                        <a href="{{ route('items.create') }}" class="inline-flex items-center gap-1.5 rounded-xl bg-gradient-to-br from-moss-400 to-moss-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm shadow-moss-200 transition duration-200 hover:from-moss-500 hover:to-moss-700 hover:shadow-md hover:shadow-moss-300 active:scale-[0.97]">
                            <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                            New Item
                        </a>
                    @endif
                </nav>
            </div>
            <div class="mt-3 flex items-center justify-between border-t border-slate-100 pt-3">
                <div class="flex items-center gap-2">
                    @auth
                        @if (Auth::user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="rounded-lg px-3 py-1.5 text-xs font-medium text-amber-600 transition hover:bg-amber-50">Admin</a>
                        @endif
                    @endauth
                </div>
                <div class="flex items-center gap-3">
                    @auth
                        <span class="flex items-center gap-1.5 text-xs text-slate-400">
                            <span class="flex size-5 items-center justify-center rounded-full bg-moss-50 text-[10px] font-bold text-moss-600">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                            {{ Auth::user()->name }}
                        </span>
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="rounded-lg px-3 py-1.5 text-xs font-medium text-slate-400 transition hover:bg-red-50 hover:text-red-500">Sign out</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="rounded-lg px-3 py-1.5 text-xs font-medium text-slate-500 transition hover:bg-moss-50 hover:text-moss-700">Sign in</a>
                        <a href="{{ route('register') }}" class="rounded-lg px-3 py-1.5 text-xs font-medium text-white transition bg-moss-500 hover:bg-moss-600">Register</a>
                    @endauth
                </div>
            </div>
        </header>

        @if (session('success'))
            <div class="mb-8 animate-[slideDown_0.4s_ease-out] rounded-2xl border border-emerald-200/70 bg-emerald-50/90 px-5 py-4 text-sm font-medium text-emerald-700 shadow-sm backdrop-blur-sm" role="alert">
                <div class="flex items-center gap-2.5">
                    <span class="flex size-6 items-center justify-center rounded-full bg-emerald-100">
                        <svg class="size-3.5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                    </span>
                    {{ session('success') }}
                </div>
            </div>
        @endif

        <main class="animate-fade-in">
            @yield('content')
        </main>

        <footer class="mt-16 text-center text-xs text-slate-400">
            <span class="inline-flex items-center gap-2">
                &copy; {{ date('Y') }} {{ config('app.name') }}
                <span class="size-1 rounded-full bg-slate-300"></span>
                crafted with care
            </span>
        </footer>
    </div>

</body>
</html>
