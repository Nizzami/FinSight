<?php

namespace App\Http\Controllers;

use App\Services\AlertService;
use App\Services\AnomalyDetector;
use App\Services\FinancialAssistant;
use App\Services\GeminiClient;
use Illuminate\Http\Request;

class AssistantController extends Controller
{
    public function index(Request $request)
    {
        $ai = new FinancialAssistant($request->user());
        $insights = $ai->insights();

        return view('assistant.index', [
            'insights' => $insights,
            'narrative' => $ai->narrative($insights['context']),
            'anomalies' => (new AnomalyDetector($request->user()))->detect(60),
            'gemini' => GeminiClient::enabled(),
        ]);
    }

    public function ask(Request $request)
    {
        $data = $request->validate(['question' => 'required|string|max:1000', 'history' => 'array']);

        return response()->json((new FinancialAssistant($request->user()))->ask($data['question'], $data['history'] ?? []));
    }

    public function scan(Request $request)
    {
        $n = (new AlertService($request->user()))->refresh();

        return back()->with('success', $n ? "Analisis selesai: {$n} peringatan baru dibuat." : 'Analisis selesai: tidak ada peringatan baru.');
    }
}
