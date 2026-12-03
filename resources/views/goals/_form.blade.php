@php $g = $g ?? new \App\Models\Goal(['type' => 'savings', 'color' => '#10b981']); @endphp
<div class="grid gap-4 sm:grid-cols-2" x-data="{ type: '{{ $g->type }}' }">
    <div class="sm:col-span-2"><label class="label">Jenis Target</label>
        <div class="grid grid-cols-2 gap-2 sm:grid-cols-4">
            @foreach (\App\Models\Goal::TYPES as $k => $t)
                <label class="card-flat cursor-pointer p-3 text-center text-xs font-semibold has-[:checked]:border-indigo-500 has-[:checked]:bg-indigo-500/10"><input type="radio" name="type" value="{{ $k }}" x-model="type" class="sr-only" @checked($g->type === $k)><div class="text-xl">{{ $t['icon'] }}</div>{{ $t['label'] }}</label>
            @endforeach
        </div></div>
    <div class="sm:col-span-2"><label class="label">Nama Target</label><input name="name" value="{{ $g->name }}" class="input" required placeholder="mis. Dana darurat 6 bulan"></div>
    <div><label class="label">Nominal Target</label><input type="number" step="any" name="target_amount" value="{{ $g->target_amount }}" class="input" required></div>
    <div><label class="label">Tenggat</label><input type="date" name="deadline" value="{{ $g->deadline?->toDateString() }}" class="input"></div>
    <div x-show="type !== 'profit'"><label class="label">Hubungkan Rekening</label><select name="account_id" class="input"><option value="">— lacak manual —</option>@foreach ($accounts as $a)<option value="{{ $a->id }}" @selected($g->account_id == $a->id)>{{ $a->name }}</option>@endforeach</select></div>
    <div x-show="type !== 'profit'"><label class="label">Dana Terkumpul (manual)</label><input type="number" step="any" name="current_amount" value="{{ $g->current_amount }}" class="input"></div>
    <div x-show="type === 'profit'" class="card-flat p-3 text-xs sm:col-span-2">🎯 Progres target profit dihitung otomatis dari laba bersih tahun berjalan.</div>
    <div><label class="label">Warna</label><input type="color" name="color" value="{{ $g->color }}" class="input h-[42px] !p-1"></div>
    <div class="sm:col-span-2"><label class="label">Catatan</label><textarea name="notes" rows="2" class="input">{{ $g->notes }}</textarea></div>
</div>
