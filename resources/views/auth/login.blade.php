<x-layouts.auth title="Free Tailwind Dashboard" :login-layout="true">
    <x-slot:aside>
        <p class="max-w-sm text-4xl font-semibold leading-tight tracking-tight lg:text-5xl">
            Kelola konten dari satu dashboard
        </p>
        <p class="mt-5 max-w-xs text-base leading-relaxed text-slate-300">
            Kelola kategori, post, dan pengguna dari satu tempat.
        </p>
    </x-slot:aside>

    <div class="mb-8">
        <h1 class="text-3xl font-semibold tracking-tight text-gray-950 dark:text-white">Masuk ke dashboard</h1>
        <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
            Gunakan email dan kata sandi akun yang sudah terdaftar.
        </p>
    </div>

    @if (session('status'))
        <div class="mb-5 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700 dark:border-emerald-900 dark:bg-emerald-950 dark:text-emerald-300">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-5 pb-4">
        @csrf

        <div>
            <label for="email" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">Email</label>
            <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email') }}"
                required
                autofocus
                autocomplete="email"
                class="block w-full rounded-xl border border-gray-300 bg-slate-50 px-4 py-3 text-sm text-gray-900 outline-none transition focus:border-indigo-600 focus:ring-4 focus:ring-indigo-600/10 dark:border-gray-800 dark:bg-gray-950 dark:text-white dark:focus:border-indigo-400"
            >
            @error('email')
                <p class="mt-2 text-sm text-rose-600 dark:text-rose-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <div class="mb-2 flex items-center justify-between gap-2">
                <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Kata sandi</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-700 dark:text-indigo-400 dark:hover:text-indigo-300">
                        Lupa kata sandi?
                    </a>
                @endif
            </div>
            <input
                id="password"
                name="password"
                type="password"
                required
                autocomplete="current-password"
                class="block w-full rounded-xl border border-gray-300 bg-slate-50 px-4 py-3 text-sm text-gray-900 outline-none transition focus:border-indigo-600 focus:ring-4 focus:ring-indigo-600/10 dark:border-gray-800 dark:bg-gray-950 dark:text-white dark:focus:border-indigo-400"
            >
            @error('password')
                <p class="mt-2 text-sm text-rose-600 dark:text-rose-400">{{ $message }}</p>
            @enderror
        </div>

        <label class="flex items-center gap-3 text-sm text-gray-600 dark:text-gray-400">
            <input
                name="remember"
                type="checkbox"
                value="1"
                class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600 dark:border-gray-700 dark:bg-gray-950"
                @checked(old('remember'))
            >
            Ingat saya
        </label>

        <button type="submit" class="inline-flex w-full items-center justify-center rounded-xl bg-indigo-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-indigo-700 focus:outline-none focus:ring-4 focus:ring-indigo-600/20">
            Masuk
        </button>
    </form>

    <p class="mt-2 text-center text-sm text-gray-600 dark:text-gray-400">
        Belum punya akun?
        <a href="{{ route('register') }}" class="font-semibold text-indigo-600 hover:text-indigo-700 dark:text-indigo-400 dark:hover:text-indigo-300">
            Daftar akun baru
        </a>
    </p>
</x-layouts.auth>
