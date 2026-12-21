<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use RuntimeException;
use Throwable;

class AiService
{
    public function reply(array $messages, ?string $systemPrompt = null, float $temperature = 0.7): string
    {
        $apiKey = trim((string) config('services.gemini.api_key', ''));
        $model = trim((string) config('services.gemini.model', 'gemini-2.5-flash'));
        $baseUrl = rtrim(trim((string) config('services.gemini.base_url', 'https://generativelanguage.googleapis.com/v1beta')), '/');
        $timeout = max(5, (int) config('services.gemini.timeout', 60));

        if ($apiKey === '') {
            throw new RuntimeException('Gemini API is not configured. Add GEMINI_API_KEY to .env.');
        }

        if ($model === '') {
            throw new RuntimeException('Gemini model is not configured. Set GEMINI_MODEL in .env.');
        }

        $normalizedModel = preg_replace('#^models/#', '', $model);
        $encodedModel = rawurlencode($normalizedModel);
        $endpoint = "{$baseUrl}/models/{$encodedModel}:generateContent";

        $contents = $this->formatContents($messages);

        $payload = [
            'contents' => $contents,
            'generationConfig' => [
                'temperature' => $temperature,
            ],
        ];

        if ($systemPrompt !== null && trim($systemPrompt) !== '') {
            $payload['system_instruction'] = [
                'parts' => [
                    ['text' => trim($systemPrompt)],
                ],
            ];
        }

        $response = Http::withHeaders([
            'x-goog-api-key' => $apiKey,
        ])
            ->acceptJson()
            ->asJson()
            ->connectTimeout(10)
            ->timeout($timeout)
            ->retry(
                2,
                500,
                function (Throwable $exception): bool {
                    if ($exception instanceof ConnectionException) {
                        return true;
                    }

                    if ($exception instanceof RequestException) {
                        $status = $exception->response->status();
                        return $status === 429 || $status >= 500;
                    }

                    return false;
                },
                false
            )
            ->post($endpoint, $payload);

        if ($response->failed()) {
            $detail = trim((string) data_get($response->json(), 'error.message', ''));
            $message = 'Gemini API request failed with HTTP ' . $response->status();
            if ($detail !== '') {
                $message .= ': ' . $detail;
            }

            throw new RuntimeException($message);
        }

        $parts = data_get($response->json(), 'candidates.0.content.parts', []);
        $texts = [];

        if (is_array($parts)) {
            foreach ($parts as $part) {
                if (!is_array($part) || !empty($part['thought'])) {
                    continue;
                }

                $text = $part['text'] ?? null;
                if (is_string($text) && trim($text) !== '') {
                    $texts[] = $text;
                }
            }
        }

        $content = trim(implode("\n", $texts));

        if ($content === '') {
            $blockReason = data_get($response->json(), 'promptFeedback.blockReason');
            $finishReason = data_get($response->json(), 'candidates.0.finishReason');
            $reason = $blockReason ?: ($finishReason ?: 'unknown');

            throw new RuntimeException('Gemini API returned an empty response (reason: ' . $reason . ').');
        }

        return $content;
    }

    private function formatContents(array $messages): array
    {
        $contents = [];

        foreach ($messages as $message) {
            $text = trim((string) ($message['content'] ?? ''));
            if ($text === '') {
                continue;
            }

            $rawRole = strtolower((string) ($message['role'] ?? 'user'));
            $role = in_array($rawRole, ['assistant', 'model'], true) ? 'model' : 'user';

            if ($contents === [] && $role === 'model') {
                continue;
            }

            $lastIndex = count($contents) - 1;
            if ($lastIndex >= 0 && $contents[$lastIndex]['role'] === $role) {
                $contents[$lastIndex]['parts'][] = ['text' => $text];
            } else {
                $contents[] = [
                    'role' => $role,
                    'parts' => [['text' => $text]],
                ];
            }
        }

        if ($contents === []) {
            throw new RuntimeException('Cannot send an empty conversation to Gemini API.');
        }

        return $contents;
    }
}
