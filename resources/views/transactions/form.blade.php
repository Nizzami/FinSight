@php $editing = $t->exists; @endphp
<x-app-layout :title="$editing ? 'Edit Transaksi' : 'Transaksi Baru'" subtitle="Catat pemasukan, pengeluaran, atau transfer antar rekening">
<form method="POST" enctype="multipart/form-data" action="{{ $editing ? route('transactions.update', $t) : route('transactions.store') }}"
      x-data="{ type: '{{ old('type', $t->type) }}', file: null, preview: null }" class="mx-auto grid max-w-5xl gap-5 lg:grid-cols-3">
    @csrf @if ($editing) @method('PUT') @endif
    @if (request('scanned'))<input type="hidden" name="scanned_attachment" value="{{ request('scanned') }}">@endif

    <div class="card space-y-5 lg:col-span-2">
        <div class="grid grid-cols-3 gap-2 rounded-2xl bg-slate-500/10 p-1.5">
            @foreach (['expense' => ['💸', 'Pengeluaran', 'bg-rose-500'], 'income' => ['💰', 'Pemasukan', 'bg-emerald-500'], 'transfer' => ['⇄', 'Transfer', 'bg-sky-500']] as $k => [$i, $l, $bg])
                <label class="cursor-pointer">
                    <input type="radio" name="type" value="{{ $k }}" x-model="type" class="peer sr-only">
                    <div class="rounded-xl py-2.5 text-center text-sm font-semibold transition peer-checked:{{ $bg }} peer-checked:text-white peer-checked:shadow-lg" :class="type === '{{ $k }}' ? '{{ $bg }} text-white shadow-lg' : 'muted'">{{ $i }} {{ $l }}</div>
                </label>
            @endforeach
        </div>

        <div x-data="moneyInput('{{ old('amount', $t->amount) }}')">
            <label class="label">Jumlah</label>
            <div class="relative">
                <span class="muted absolute left-4 top-1/2 -translate-y-1/2 text-lg font-bold">Rp</span>
                <input type="text" inputmode="numeric" x-model="display" class="input !py-4 pl-14 text-2xl font-extrabold" placeholder="0" required>
                <input type="hidden" name="amount" :value="raw">
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div class="sm:col-span-2"><label class="label">Deskripsi</label><input name="description" value="{{ old('description', $t->description) }}" class="input" required placeholder="mis. Pembayaran invoice klien, Beli ATK…"></div>
            <div><label class="label">Tanggal</label><input type="date" name="date" value="{{ old('date', optional($t->date)->toDateString() ?? $t->date) }}" class="input" required></div>
            <div><label class="label">Metode Pembayaran</label>
                <select name="payment_method" class="input">@foreach (\App\Models\Transaction::PAYMENT_METHODS as $k => $v)<option value="{{ $k }}" @selected(old('payment_method', $t->payment_method) === $k)>{{ $v }}</option>@endforeach</select></div>
            <div><label class="label" x-text="type === 'transfer' ? 'Dari Rekening' : 'Rekening'">Rekening</label>
                <select name="account_id" class="input" required>@foreach ($accounts as $a)<option value="{{ $a->id }}" @selected(old('account_id', $t->account_id) == $a->id)>{{ $a->icon }} {{ $a->name }}</option>@endforeach</select></div>
            <div x-show="type === 'transfer'" x-cloak><label class="label">Ke Rekening</label>
                <select name="to_account_id" class="input" :disabled="type !== 'transfer'"><option value="">— pilih —</option>@foreach ($accounts as $a)<option value="{{ $a->id }}" @selected(old('to_account_id', $t->to_account_id) == $a->id)>{{ $a->icon }} {{ $a->name }}</option>@endforeach</select></div>
            <div x-show="type !== 'transfer'"><label class="label">Kategori</label>
                <select name="category_id" class="input" :disabled="type === 'transfer'">
                    <option value="">Tanpa kategori</option>
                    @foreach ($categories as $c)<option value="{{ $c->id }}" data-type="{{ $c->type }}" x-show="type === '{{ $c->type }}'" @selected(old('category_id', $t->category_id) == $c->id)>{{ $c->icon }} {{ $c->name }}</option>@endforeach
                </select></div>
            <div><label class="label">No. Referensi / Invoice</label><input name="reference" value="{{ old('reference', $t->reference) }}" class="input" placeholder="opsional"></div>
            <div class="sm:col-span-2"><label class="label">Catatan</label><textarea name="notes" rows="3" class="input" placeholder="opsional">{{ old('notes', $t->notes) }}</textarea></div>
        </div>
    </div>

    <div class="space-y-5">
        <div class="card">
            <div class="card-title">Bukti Transaksi</div>
            <p class="muted mt-1 text-xs">Nota, invoice, atau bukti transfer (JPG/PNG/PDF, maks 5MB).</p>
            <label class="mt-4 flex cursor-pointer flex-col items-center justify-center rounded-2xl border-2 border-dashed border-theme p-6 text-center transition hover:border-indigo-500 hover:bg-indigo-500/5">
                <input type="file" name="attachment" accept="image/*,application/pdf" class="sr-only" @change="file = $event.target.files[0]; preview = file && file.type.startsWith('image/') ? URL.createObjectURL(file) : null">
                <template x-if="preview"><img :src="preview" class="mb-3 max-h-48 rounded-xl object-contain"></template>
                <div class="text-3xl" x-show="!preview">📎</div>
                <div class="mt-2 text-sm font-semibold" x-text="file ? file.name : 'Klik untuk unggah'"></div>
            </label>
            @if (request('scanned'))
                <div class="badge-green mt-3">✓ Foto struk hasil scan akan dilampirkan</div>
            @endif
            @if ($editing && $t->attachment_path)
                <div class="card-flat mt-4 p-3 text-sm">
                    <a href="{{ $t->attachment_url }}" target="_blank" class="font-semibold text-indigo-500">📄 {{ $t->attachment_name }}</a>
                    <label class="mt-2 flex items-center gap-2 text-xs text-rose-500"><input type="checkbox" name="remove_attachment" value="1"> Hapus lampiran</label>
                </div>
            @endif
        </div>
        <div class="card space-y-3">
            <button class="btn-primary w-full !py-3">{{ $editing ? 'Simpan Perubahan' : 'Simpan Transaksi' }}</button>
            <a href="{{ url()->previous() === url()->current() ? route('transactions.index') : url()->previous() }}" class="btn-ghost w-full">Batal</a>
        </div>
        <div class="card-flat p-4 text-xs muted">💡 Ingin mencatat tagihan rutin? Gunakan <a href="{{ route('recurring.index') }}" class="font-semibold text-indigo-500">Transaksi Berulang</a> agar tercatat otomatis.</div>
    </div>
</form>
</x-app-layout>
