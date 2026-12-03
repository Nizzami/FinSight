<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Klien minimal Google Gemini (opsional). Aktif bila GEMINI_API_KEY diisi.
 */
class GeminiClient
{
    public static function enabled(): bool
    {
        return filled(config('services.gemini.key'));
    }

    /**
     * @param  array  $parts  daftar part Gemini (text / inline_data)
     */
    public function generate(array $parts, ?string $system = null, bool $json = false): ?string
    {
        if (! self::enabled()) {
            return null;
        }

        $payload = [
            'contents' => [['role' => 'user', 'parts' => $parts]],
            'generationConfig' => ['temperature' => 0.4] + ($json ? ['responseMimeType' => 'application/json'] : []),
        ];
        if ($system) {
            $payload['systemInstruction'] = ['parts' => [['text' => $system]]];
        }

        try {
            $model = config('services.gemini.model', 'gemini-2.5-flash');
            $res = Http::timeout(60)
                ->withHeaders(['x-goog-api-key' => config('services.gemini.key')])
                ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent", $payload);

            if ($res->failed()) {
                Log::warning('Gemini error', ['status' => $res->status(), 'body' => $res->body()]);

                return null;
            }

            return collect($res->json('candidates.0.content.parts', []))->pluck('text')->implode('');
        } catch (\Throwable $e) {
            Log::warning('Gemini exception: '.$e->getMessage());

            return null;
        }
    }
}
