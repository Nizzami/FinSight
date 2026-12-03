@php $r = $r ?? new \App\Models\RecurringTransaction(['type' => 'expense', 'frequency' => 'monthly', 'interval' => 1, 'start_date' => today(), 'payment_method' => 'transfer', 'is_active' => true]); @endphp
<div class="grid gap-4 sm:grid-cols-2" x-data="{ type: '{{ $r->type }}' }">
    <div class="sm:col-span-2 grid grid-cols-2 gap-2">
        <label class="card-flat cursor-pointer p-2.5 text-center text-sm font-semibold has-[:checked]:border-rose-500 has-[:checked]:bg-rose-500/10"><input type="radio" name="type" value="expense" x-model="type" class="sr-only"> 💸 Pengeluaran</label>
        <label class="card-flat cursor-pointer p-2.5 text-center text-sm font-semibold has-[:checked]:border-emerald-500 has-[:checked]:bg-emerald-500/10"><input type="radio" name="type" value="income" x-model="type" class="sr-only"> 💰 Pemasukan</label>
    </div>
    <div class="sm:col-span-2"><label class="label">Deskripsi</label><input name="description" value="{{ $r->description }}" class="input" required placeholder="mis. Langganan Zoom, Sewa kantor"></div>
    <div><label class="label">Jumlah</label><input type="number" step="any" name="amount" value="{{ $r->amount }}" class="input" required></div>
    <div><label class="label">Rekening</label><select name="account_id" class="input">@foreach ($accounts as $a)<option value="{{ $a->id }}" @selected($r->account_id == $a->id)>{{ $a->name }}</option>@endforeach</select></div>
    <div><label class="label">Kategori</label><select name="category_id" class="input"><option value="">—</option>@foreach ($categories as $c)<option value="{{ $c->id }}" x-show="type === '{{ $c->type }}'" @selected($r->category_id == $c->id)>{{ $c->icon }} {{ $c->name }}</option>@endforeach</select></div>
    <div><label class="label">Metode</label><select name="payment_method" class="input">@foreach (\App\Models\Transaction::PAYMENT_METHODS as $k => $v)<option value="{{ $k }}" @selected($r->payment_method === $k)>{{ $v }}</option>@endforeach</select></div>
    <div><label class="label">Frekuensi</label><select name="frequency" class="input">@foreach (\App\Models\RecurringTransaction::FREQUENCIES as $k => $v)<option value="{{ $k }}" @selected($r->frequency === $k)>{{ $v }}</option>@endforeach</select></div>
    <div><label class="label">Setiap (interval)</label><input type="number" name="interval" min="1" max="24" value="{{ $r->interval }}" class="input"></div>
    <div><label class="label">Mulai</label><input type="date" name="start_date" value="{{ $r->start_date?->toDateString() }}" class="input" required></div>
    <div><label class="label">Berakhir (opsional)</label><input type="date" name="end_date" value="{{ $r->end_date?->toDateString() }}" class="input"></div>
</div>
