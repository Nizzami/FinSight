<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Http\Request;

/**
 * Filter periode: harian, mingguan, bulanan, tahunan, custom.
 */
class Period
{
    public const OPTIONS = ['daily' => 'Harian', 'weekly' => 'Mingguan', 'monthly' => 'Bulanan', 'yearly' => 'Tahunan', 'custom' => 'Custom'];

    public function __construct(
        public string $type,
        public Carbon $start,
        public Carbon $end,
    ) {}

    public static function fromRequest(Request $request, string $default = 'monthly'): self
    {
        $type = $request->input('period', $default);
        $type = array_key_exists($type, self::OPTIONS) ? $type : $default;
        $ref = $request->filled('date') ? Carbon::parse($request->input('date')) : now();

        if ($type === 'custom' && $request->filled(['start', 'end'])) {
            $s = Carbon::parse($request->input('start'))->startOfDay();
            $e = Carbon::parse($request->input('end'))->endOfDay();
            if ($s->gt($e)) {
                [$s, $e] = [$e->copy()->startOfDay(), $s->copy()->endOfDay()];
            }

            return new self('custom', $s, $e);
        }
        if ($type === 'custom') {
            $type = 'monthly';
        }

        return match ($type) {
            'daily' => new self($type, $ref->copy()->startOfDay(), $ref->copy()->endOfDay()),
            'weekly' => new self($type, $ref->copy()->startOfWeek(), $ref->copy()->endOfWeek()),
            'yearly' => new self($type, $ref->copy()->startOfYear(), $ref->copy()->endOfYear()),
            default => new self('monthly', $ref->copy()->startOfMonth(), $ref->copy()->endOfMonth()),
        };
    }

    /** Periode sebelumnya dengan panjang sama, untuk perbandingan. */
    public function previous(): self
    {
        return match ($this->type) {
            'daily' => new self($this->type, $this->start->copy()->subDay(), $this->end->copy()->subDay()),
            'weekly' => new self($this->type, $this->start->copy()->subWeek(), $this->end->copy()->subWeek()),
            'monthly' => new self($this->type, $this->start->copy()->subMonthNoOverflow()->startOfMonth(), $this->start->copy()->subMonthNoOverflow()->endOfMonth()),
            'yearly' => new self($this->type, $this->start->copy()->subYear(), $this->end->copy()->subYear()),
            default => (function () {
                $days = $this->start->diffInDays($this->end) + 1;

                return new self('custom', $this->start->copy()->subDays((int) ceil($days)), $this->start->copy()->subDay()->endOfDay());
            })(),
        };
    }

    public function label(): string
    {
        return match ($this->type) {
            'daily' => $this->start->translatedFormat('l, d F Y'),
            'weekly' => $this->start->translatedFormat('d M').' – '.$this->end->translatedFormat('d M Y'),
            'monthly' => $this->start->translatedFormat('F Y'),
            'yearly' => 'Tahun '.$this->start->year,
            default => $this->start->translatedFormat('d M Y').' – '.$this->end->translatedFormat('d M Y'),
        };
    }

    /** Granularitas grafik yang cocok untuk rentang ini. */
    public function granularity(): string
    {
        $days = $this->start->diffInDays($this->end);

        return match (true) {
            $days <= 1 => 'day',
            $days <= 62 => 'day',
            $days <= 190 => 'week',
            $days <= 800 => 'month',
            default => 'year',
        };
    }

    public function query(): array
    {
        return ['period' => $this->type, 'start' => $this->start->toDateString(), 'end' => $this->end->toDateString()];
    }
}
