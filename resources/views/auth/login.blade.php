<x-guest-layout title="Masuk">
    <h1 class="text-2xl font-extrabold tracking-tight">Selamat datang kembali 👋</h1>
    <p class="muted mt-1 text-sm">Masuk untuk melihat kondisi keuangan Anda.</p>
    <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-4">
        @csrf
        <div><label class="label">Email</label><input name="email" type="email" value="{{ old('email', 'demo@finsight.test') }}" class="input @error('email') input-error @enderror" required autofocus>
            @error('email')<p class="mt-1 text-xs text-rose-500">{{ $message }}</p>@enderror</div>
        <div><label class="label">Password</label><input name="password" type="password" class="input" required placeholder="••••••••"></div>
        <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="remember" class="rounded"> Ingat saya</label>
        <button class="btn-primary w-full !py-3">Masuk</button>
    </form>
    <div class="card-flat mt-6 p-3 text-xs"><b>Akun demo:</b> demo@finsight.test / password</div>
    <p class="muted mt-6 text-center text-sm">Belum punya akun? <a href="{{ route('register') }}" class="font-semibold text-indigo-500">Daftar</a></p>
</x-guest-layout>
