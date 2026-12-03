<x-app-layout title="AI Financial Assistant" subtitle="Analisis pengeluaran, deteksi anomali, peringatan & rekomendasi penghematan dari data aktual">
@php $ctx = $insights['context']; $totalSaving = collect($insights['savings'])->sum('saving'); @endphp

<div class="relative overflow-hidden rounded-3xl bg-[#0b1020] p-6 text-white shadow-2xl">
    <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(500px_250px_at_0%_0%,rgba(217,70,239,.35),transparent),radial-gradient(500px_300px_at_100%_100%,rgba(99,102,241,.4),transparent)]"></div>
    <div class="relative flex flex-wrap items-start gap-5">
        <div class="grid h-14 w-14 shrink-0 place-items-center rounded-2xl bg-gradient-to-br from-fuchsia-500 to-indigo-500 text-2xl shadow-lg shadow-fuchsia-500/30">🤖</div>
        <div class="min-w-0 flex-1">
            <div class="flex flex-wrap items-center gap-2">
                <span class="text-lg font-bold">Ringkasan Eksekutif</span>
                <span class="rounded-full bg-white/15 px-2.5 py-0.5 text-[11px] font-semibold">{{ $gemini ? '✨ Gemini AI' : '⚙ Mesin analitik lokal' }}</span>
            </div>
            <p class="mt-2 max-w-4xl text-[15px] leading-relaxed text-slate-200">{!! nl2br(e(str_replace('**', '', $narrative))) !!}</p>
        </div>
        <form method="POST" action="{{ route('assistant.scan') }}">@csrf<button class="rounded-xl bg-white/15 px-4 py-2.5 text-sm font-semibold backdrop-blur hover:bg-white/25">🔍 Jalankan analisis & buat alert</button></form>
    </div>
    <div class="relative mt-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ([
            ['Skor kesehatan', $ctx['health']['score'].'/100', $ctx['health']['label']],
            ['Proyeksi pengeluaran bln ini', rupiah($ctx['forecast_month_end']['expense'], true), 'bulan lalu '.rupiah($ctx['last_month']['expense'], true)],
            ['Potensi penghematan', rupiah($totalSaving, true).'/bln', count($insights['savings']).' rekomendasi'],
            ['Anomali terdeteksi', $anomalies->count(), '60 hari terakhir'],
        ] as [$l, $v, $h])
            <div class="rounded-2xl border border-white/10 bg-white/5 p-4 backdrop-blur"><div class="text-xs text-slate-400">{{ $l }}</div><div class="mt-1 text-xl font-extrabold">{{ $v }}</div><div class="text-[11px] text-slate-400">{{ $h }}</div></div>
        @endforeach
    </div>
</div>

<div class="mt-5 grid gap-5 xl:grid-cols-5">
    <div class="space-y-5 xl:col-span-3">
        <div class="card">
            <div class="card-title">⚡ Peringatan & Insight</div>
            <div class="mt-4 grid gap-3 md:grid-cols-2">
                @forelse ($insights['cards'] as $c)
                    @php $tone = ['danger' => 'border-rose-500/30 bg-rose-500/[.06]', 'warning' => 'border-amber-500/30 bg-amber-500/[.07]', 'success' => 'border-emerald-500/30 bg-emerald-500/[.06]', 'info' => 'border-sky-500/30 bg-sky-500/[.06]'][$c['level']] ?? ''; @endphp
                    <div class="rounded-2xl border p-4 {{ $tone }}">
                        <div class="flex items-start gap-3"><span class="text-xl">{{ $c['icon'] }}</span><div><div class="text-sm font-bold leading-snug">{{ $c['title'] }}</div><div class="muted mt-1 text-xs leading-relaxed">{{ $c['body'] }}</div></div></div>
                    </div>
                @empty
                    <div class="muted col-span-2 py-6 text-center text-sm">✅ Tidak ada peringatan. Keuangan Anda terkendali.</div>
                @endforelse
            </div>
        </div>

        <div class="card">
            <div class="flex items-center justify-between"><div class="card-title">💡 Rekomendasi Penghematan</div><span class="badge-green">± {{ rupiah($totalSaving) }}/bulan</span></div>
            <div class="mt-4 space-y-3">
                @forelse ($insights['savings'] as $i => $r)
                    <div class="card-flat flex gap-4 p-4">
                        <div class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-indigo-500 text-sm font-bold text-white">{{ $i + 1 }}</div>
                        <div class="min-w-0 flex-1"><div class="flex flex-wrap items-center justify-between gap-2"><span class="font-bold">{{ $r['title'] }}</span><span class="amount-in text-sm font-bold">hemat ~{{ rupiah($r['saving'], true) }}/bln</span></div>
                            <p class="muted mt-1 text-sm">{{ $r['body'] }}</p></div>
                    </div>
                @empty
                    <div class="muted py-6 text-center text-sm">Belum ada rekomendasi — data masih sedikit.</div>
                @endforelse
            </div>
        </div>

        <div class="card !p-0">
            <div class="px-5 pt-5"><div class="card-title">🔍 Deteksi Anomali</div><div class="muted text-xs">Outlier statistik, lonjakan kategori, transaksi ganda & pengeluaran besar baru (60 hari)</div></div>
            <div class="mt-3 divide-theme">
                @forelse ($anomalies as $a)
                    <div class="flex items-start gap-3 px-5 py-3">
                        <span class="{{ ['danger' => 'badge-red', 'warning' => 'badge-amber', 'info' => 'badge-blue'][$a['severity']] }} mt-0.5">{{ ['outlier' => 'Outlier', 'spike' => 'Lonjakan', 'duplicate' => 'Duplikat', 'new_vendor' => 'Baru'][$a['type']] }}</span>
                        <div class="min-w-0 flex-1"><div class="text-sm font-semibold">{{ $a['title'] }}</div><div class="muted text-xs">{{ $a['message'] }}</div></div>
                        @isset($a['transaction_id'])<a href="{{ route('transactions.show', $a['transaction_id']) }}" class="btn-ghost btn-sm">Periksa</a>@endisset
                    </div>
                @empty
                    <div class="muted px-5 py-8 text-center text-sm">✅ Tidak ada anomali.</div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="xl:col-span-2">
        <div class="card sticky top-20 flex h-[calc(100vh-7rem)] min-h-[520px] flex-col !p-0"
             x-data="assistantChat('{{ route('assistant.ask') }}', ['Di mana saya bisa berhemat?', 'Apa pengeluaran terbesar bulan ini?', 'Ada transaksi mencurigakan?', 'Bagaimana status anggaran?', 'Proyeksi akhir bulan?', 'Ringkas utang piutang'])">
            <div class="flex items-center gap-3 border-b border-theme px-5 py-4">
                <div class="grid h-9 w-9 place-items-center rounded-xl bg-gradient-to-br from-fuchsia-500 to-indigo-500 text-white">✦</div>
                <div><div class="font-bold">Tanya Asisten</div><div class="muted text-[11px]">Jawaban berdasarkan data keuangan Anda</div></div>
            </div>
            <div x-ref="log" class="flex-1 space-y-4 overflow-y-auto p-5 scrollbar-thin">
                <div class="card-flat max-w-[90%] p-3.5 text-sm">Halo! Saya bisa menganalisis pengeluaran, mendeteksi anomali, dan memberi saran penghematan. Mau mulai dari mana?</div>
                <template x-for="(m, i) in messages" :key="i">
                    <div :class="m.role === 'user' ? 'flex justify-end' : ''">
                        <div x-show="m.role === 'user'" class="max-w-[85%] rounded-2xl rounded-br-md bg-gradient-to-r from-indigo-600 to-violet-600 px-4 py-2.5 text-sm text-white" x-text="m.content"></div>
                        <div x-show="m.role !== 'user'" class="card-flat prose-ai max-w-[95%] p-3.5 text-sm" x-html="miniMd(m.content)"></div>
                    </div>
                </template>
                <div x-show="loading" class="card-flat inline-flex gap-1 p-3.5"><span class="h-2 w-2 animate-bounce rounded-full bg-indigo-500"></span><span class="h-2 w-2 animate-bounce rounded-full bg-indigo-500 [animation-delay:.15s]"></span><span class="h-2 w-2 animate-bounce rounded-full bg-indigo-500 [animation-delay:.3s]"></span></div>
            </div>
            <div class="border-t border-theme p-4">
                <div class="mb-3 flex flex-wrap gap-1.5" x-show="messages.length < 2">
                    <template x-for="s in suggestions"><button @click="send(s)" class="rounded-full border border-theme px-3 py-1 text-xs hover:border-indigo-500 hover:text-indigo-500" x-text="s"></button></template>
                </div>
                <form @submit.prevent="send()" class="flex gap-2">
                    <input x-model="input" class="input" placeholder="Tanyakan sesuatu tentang keuangan Anda…" :disabled="loading">
                    <button class="btn-primary !px-4" :disabled="loading || !input.trim()">➤</button>
                </form>
            </div>
        </div>
    </div>
</div>
</x-app-layout>
