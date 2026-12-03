<x-guest-layout title="Daftar">
    <h1 class="text-2xl font-extrabold tracking-tight">Buat akun baru</h1>
    <p class="muted mt-1 text-sm">Kategori & rekening default akan disiapkan otomatis.</p>
    <form method="POST" action="{{ route('register') }}" class="mt-8 space-y-4">
        @csrf
        <div><label class="label">Nama</label><input name="name" value="{{ old('name') }}" class="input" required>@error('name')<p class="mt-1 text-xs text-rose-500">{{ $message }}</p>@enderror</div>
        <div><label class="label">Nama Usaha (opsional)</label><input name="company_name" value="{{ old('company_name') }}" class="input"></div>
        <div><label class="label">Email</label><input name="email" type="email" value="{{ old('email') }}" class="input" required>@error('email')<p class="mt-1 text-xs text-rose-500">{{ $message }}</p>@enderror</div>
        <div><label class="label">Password</label><input name="password" type="password" class="input" required>@error('password')<p class="mt-1 text-xs text-rose-500">{{ $message }}</p>@enderror</div>
        <div><label class="label">Ulangi Password</label><input name="password_confirmation" type="password" class="input" required></div>
        <button class="btn-primary w-full !py-3">Daftar</button>
    </form>
    <p class="muted mt-6 text-center text-sm">Sudah punya akun? <a href="{{ route('login') }}" class="font-semibold text-indigo-500">Masuk</a></p>
</x-guest-layout>
