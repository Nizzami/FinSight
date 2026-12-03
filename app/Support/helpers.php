<?php

if (! function_exists('rupiah')) {
    function rupiah(float|int|null $v, bool $short = false): string
    {
        $v = (float) $v;
        if ($short) {
            $abs = abs($v);
            $sign = $v < 0 ? '-' : '';
            return match (true) {
                $abs >= 1e12 => $sign.'Rp '.number_format($abs / 1e12, 1, ',', '.').' T',
                $abs >= 1e9 => $sign.'Rp '.number_format($abs / 1e9, 1, ',', '.').' M',
                $abs >= 1e6 => $sign.'Rp '.number_format($abs / 1e6, 1, ',', '.').' jt',
                $abs >= 1e3 => $sign.'Rp '.number_format($abs / 1e3, 0, ',', '.').' rb',
                default => $sign.'Rp '.number_format($abs, 0, ',', '.'),
            };
        }

        return ($v < 0 ? '-' : '').'Rp '.number_format(abs($v), 0, ',', '.');
    }
}

if (! function_exists('owned')) {
    /** Pastikan model milik user yang login. */
    function owned($model)
    {
        abort_unless($model && (int) $model->user_id === (int) auth()->id(), 404);

        return $model;
    }
}
