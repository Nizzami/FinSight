<?php

namespace App\Http\Controllers;

use App\Models\FinancialAlert;
use Illuminate\Http\Request;

class AlertController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->user()->financialAlerts()->latest();
        if ($request->filled('type')) {
            $q->where('type', $request->type);
        }

        return view('alerts.index', ['alerts' => $q->paginate(20)->withQueryString()]);
    }

    public function read(FinancialAlert $alert)
    {
        owned($alert)->update(['read_at' => now()]);

        return $alert->link ? redirect($alert->link) : back();
    }

    public function readAll(Request $request)
    {
        $request->user()->financialAlerts()->whereNull('read_at')->update(['read_at' => now()]);

        return back()->with('success', 'Semua notifikasi ditandai sudah dibaca.');
    }

    public function destroy(FinancialAlert $alert)
    {
        owned($alert)->delete();

        return back();
    }
}
