<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create account — {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz@14..32&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-[#faf9f7] font-sans antialiased">

    <div class="w-full max-w-sm px-4">
        <a href="{{ route('items.index') }}" class="mx-auto mb-8 flex w-fit items-center gap-2.5">
            <span class="flex size-10 items-center justify-center rounded-xl bg-gradient-to-br from-moss-400 to-moss-600 text-base font-bold text-white shadow-sm shadow-moss-200">C</span>
            <span class="text-base font-semibold tracking-tight text-slate-700">CRUD</span>
        </a>

        <div class="rounded-3xl border border-slate-200/70 bg-white p-8 shadow-sm shadow-slate-200/30">
            <h1 class="text-xl font-bold tracking-tight text-slate-800">Create account</h1>
            <p class="mt-1 text-sm text-slate-500">Sign up to start managing items.</p>

            <form action="{{ route('register') }}" method="POST" class="mt-7 space-y-5">
                @csrf

                <div>
                    <label for="name" class="block text-sm font-medium text-slate-700">Name</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" required autofocus
                        class="mt-1.5 block w-full rounded-xl border border-slate-200 bg-slate-50/50 px-4 py-2.5 text-sm text-slate-800 placeholder-slate-400 shadow-sm transition duration-200 focus:border-moss-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-moss-200/50 @error('name') border-red-300 @enderror"
                        placeholder="Your name">
                    @error('name')
                        <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required
                        class="mt-1.5 block w-full rounded-xl border border-slate-200 bg-slate-50/50 px-4 py-2.5 text-sm text-slate-800 placeholder-slate-400 shadow-sm transition duration-200 focus:border-moss-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-moss-200/50 @error('email') border-red-300 @enderror"
                        placeholder="you@example.com">
                    @error('email')
                        <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-slate-700">Password</label>
                    <input type="password" name="password" id="password" required
                        class="mt-1.5 block w-full rounded-xl border border-slate-200 bg-slate-50/50 px-4 py-2.5 text-sm text-slate-800 placeholder-slate-400 shadow-sm transition duration-200 focus:border-moss-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-moss-200/50 @error('password') border-red-300 @enderror"
                        placeholder="Min. 6 characters">
                    @error('password')
                        <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-slate-700">Confirm Password</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" required
                        class="mt-1.5 block w-full rounded-xl border border-slate-200 bg-slate-50/50 px-4 py-2.5 text-sm text-slate-800 placeholder-slate-400 shadow-sm transition duration-200 focus:border-moss-400 focus:bg-white focus:outline-none focus:ring-2 focus:ring-moss-200/50"
                        placeholder="Repeat your password">
                </div>

                <button type="submit"
                    class="flex w-full items-center justify-center gap-1.5 rounded-xl bg-gradient-to-br from-moss-400 to-moss-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm shadow-moss-200 transition duration-200 hover:from-moss-500 hover:to-moss-700 hover:shadow-md hover:shadow-moss-300 active:scale-[0.97]">
                    Create account
                </button>
            </form>
        </div>

        <p class="mt-6 text-center text-sm text-slate-500">
            Already have an account?
            <a href="{{ route('login') }}" class="font-medium text-moss-600 transition hover:text-moss-700">Sign in</a>
        </p>
    </div>

</body>
</html>
