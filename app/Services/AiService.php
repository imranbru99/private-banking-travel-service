<?php

namespace App\Services;

use App\Models\ChatLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AiService
{
    /** @var array<int, array{q: string, a: string}> */
    protected array $faq = [
        [
            'q' => 'private banking travel service boston villa suite lodging',
            'a' => 'Ledgercrest runs client briefs, villa-match desks, voyage itinerary stacks, kit packet routing, suite lodging logistics, and voyage-week support for Boston private-banking clients.',
        ],
        [
            'q' => 'client brief goals privacy companions',
            'a' => 'Ledgercrest stores villa windows and the first suite hold with the brief.',
        ],
        [
            'q' => 'villa match desk stay protocol notes',
            'a' => 'Match jobs publish stay times and protocol notes.',
        ],
        [
            'q' => 'voyage itinerary transfer schedule backup',
            'a' => 'Voyage jobs store transfer notes and schedule backups.',
        ],
        [
            'q' => 'boston cambridge brookline back bay service area',
            'a' => 'We serve Boston, New England, and U.S. private-banking travel corridors.',
        ],
        [
            'q' => 'cost price private banking travel estimate',
            'a' => 'Fees depend on days and villa depth. Ledgercrest quotes after the brief.',
        ],
        [
            'q' => 'whatsapp private voyage status',
            'a' => 'Message Ledgercrest on WhatsApp or call (617) 555-4205 for voyage status.',
        ],
    ];

    public function chat(string $message, ?string $sessionId = null): array
    {
        $reply = null;
        $source = 'demo';

        if ($key = config('services.openai.key')) {
            try {
                $reply = $this->callOpenAi($message, $key);
                $source = 'openai';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply && ($gemini = config('services.gemini.key'))) {
            try {
                $reply = $this->callGemini($message, $gemini);
                $source = 'gemini';
            } catch (\Throwable) {
                $reply = null;
            }
        }

        if (! $reply) {
            $reply = $this->demoReply($message);
            $source = 'demo';
        }

        ChatLog::query()->create([
            'session_id' => $sessionId,
            'message' => $message,
            'reply' => $reply,
            'source' => $source,
        ]);

        return ['reply' => $reply, 'source' => $source];
    }

    public function generate(string $type, string $prompt): string
    {
        $message = match ($type) {
            'blog' => "Write a concise blog post outline and intro for a private banking travel service about: {$prompt}",
            'description' => "Write a compelling service description for a private banking travel service: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for a private banking travel service ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this private banking travel service operations issue with clear steps: {$prompt}",
            default => $prompt,
        };

        $result = $this->chat($message);

        return $result['reply'];
    }

    protected function demoReply(string $message): string
    {
        $hay = Str::lower($message);
        $best = null;
        $bestScore = 0;

        foreach ($this->faq as $item) {
            $score = 0;
            foreach (explode(' ', $item['q']) as $word) {
                if ($word !== '' && str_contains($hay, $word)) {
                    $score++;
                }
            }
            if ($score > $bestScore) {
                $bestScore = $score;
                $best = $item['a'];
            }
        }

        if ($best && $bestScore > 0) {
            return $best;
        }

        return 'Thanks for reaching Ledgercrest Private Voyages. We plan Boston private-banking travel and villa matches. Ask about planning - or call (617) 555-4205.';
    }

    protected function callOpenAi(string $message, string $key): string
    {
        $response = Http::withToken($key)
            ->timeout(30)
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => config('services.openai.model', 'gpt-4o-mini'),
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are the Ledgercrest Private Voyages assistant for a Boston, MA private-banking travel service. Be concise about briefs, villas, and lodging. Never invent investment advice, guaranteed privacy outcomes, or legal guarantees.',
                    ],
                    ['role' => 'user', 'content' => $message],
                ],
                'temperature' => 0.4,
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'choices.0.message.content', 'Unable to generate a response.');
    }

    protected function callGemini(string $message, string $key): string
    {
        $model = config('services.gemini.model', 'gemini-1.5-flash');
        $response = Http::timeout(30)
            ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$key}", [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => "You are the Ledgercrest Private Voyages assistant for a Boston, MA private-banking travel service. Be concise about briefs, villas, and lodging. Never invent investment advice, guaranteed privacy outcomes, or legal guarantees.
{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
