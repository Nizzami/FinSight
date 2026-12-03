@php $a = $a ?? new \App\Models\Account(['type' => 'bank', 'color' => '#6366f1', 'is_active' => true]); @endphp
<div class="grid gap-4 sm:grid-cols-2">
    <div class="sm:col-span-2"><label class="label">Nama Rekening</label><input name="name" value="{{ $a->name }}" class="input" required placeholder="mis. BCA Operasional"></div>
    <div><label class="label">Jenis</label><select name="type" class="input">@foreach (\App\Models\Account::TYPES as $k => $v)<option value="{{ $k }}" @selected($a->type === $k)>{{ \App\Models\Account::ICONS[$k] }} {{ $v }}</option>@endforeach</select></div>
    <div><label class="label">Institusi</label><input name="institution" value="{{ $a->institution }}" class="input" placeholder="BCA, GoPay, …"></div>
    <div><label class="label">No. Rekening</label><input name="account_number" value="{{ $a->account_number }}" class="input" placeholder="opsional"></div>
    <div><label class="label">Warna</label><input type="color" name="color" value="{{ $a->color }}" class="input h-[42px] !p-1"></div>
    <div><label class="label">Saldo Awal</label><input type="number" step="any" name="opening_balance" value="{{ $a->opening_balance + 0 }}" class="input"></div>
    <div><label class="label">Alert Saldo Minimum</label><input type="number" step="any" name="low_balance_threshold" value="{{ $a->low_balance_threshold }}" class="input" placeholder="opsional"></div>
    <label class="flex items-center gap-2 text-sm sm:col-span-2"><input type="hidden" name="is_active" value="0"><input type="checkbox" name="is_active" value="1" @checked($a->is_active)> Rekening aktif</label>
</div>
