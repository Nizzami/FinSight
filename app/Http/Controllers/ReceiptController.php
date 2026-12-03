<?php

namespace App\Http\Controllers;

use App\Services\GeminiClient;
use App\Services\ReceiptScanner;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ReceiptController extends Controller
{
    public function index(Request $request)
    {
        return view('receipts.scan', [
            'gemini' => GeminiClient::enabled(),
            'accounts' => $request->user()->accounts()->where('is_active', true)->get(),
            'categories' => $request->user()->categories()->where('type', 'expense')->orderBy('name')->get(),
        ]);
    }

    /** Upload gambar: simpan sementara, coba AI. Jika AI tidak tersedia, klien lanjut OCR. */
    public function upload(Request $request)
    {
        $request->validate(['receipt' => 'required|image|max:8192']);
        $file = $request->file('receipt');
        $tmp = $file->storeAs('tmp/'.$request->user()->id, Str::uuid().'.'.$file->extension(), 'local');
        $result = (new ReceiptScanner($request->user()))->scanWithAi($file);

        return response()->json(['stored' => $tmp, 'result' => $result, 'needs_ocr' => $result === null]);
    }

    public function parse(Request $request)
    {
        $data = $request->validate(['text' => 'required|string|max:20000']);

        return response()->json(['result' => (new ReceiptScanner($request->user()))->parseText($data['text'])]);
    }
}
