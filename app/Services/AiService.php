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
            'q' => 'trauma recovery retreat santa fe grounding sanctuary lodging',
            'a' => 'Anchora runs intake briefs, grounding-match desks, sanctuary calendar stacks, care kit routing, lodging logistics, and stay-week support for Santa Fe trauma recovery guests.',
        ],
        [
            'q' => 'intake brief goals dates companions',
            'a' => 'Anchora stores grounding windows and the first quiet hold with the brief.',
        ],
        [
            'q' => 'grounding match desk circle facilitator notes',
            'a' => 'Match jobs publish circle times and facilitator notes.',
        ],
        [
            'q' => 'sanctuary calendar circle quieter backup',
            'a' => 'Calendar jobs store circle notes and quieter backups.',
        ],
        [
            'q' => 'santa fe taos espanola los alamos service area',
            'a' => 'We serve Santa Fe, Northern New Mexico, and U.S. trauma recovery retreat corridors.',
        ],
        [
            'q' => 'cost price trauma recovery retreat estimate',
            'a' => 'Fees depend on days and program depth. Anchora quotes after the intake.',
        ],
        [
            'q' => 'whatsapp sanctuary stay status',
            'a' => 'Message Anchora on WhatsApp or call (505) 555-3804 for stay status.',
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
            'blog' => "Write a concise blog post outline and intro for a trauma recovery retreat about: {$prompt}",
            'description' => "Write a compelling service description for a trauma recovery retreat: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for a trauma recovery retreat ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this trauma recovery retreat operations issue with clear steps: {$prompt}",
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

        return 'Thanks for reaching Anchora Trauma Sanctuaries. We run Santa Fe trauma recovery retreats and grounding desks. Ask about planning - or call (505) 555-3804.';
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
                        'content' => 'You are the Anchora Trauma Sanctuaries assistant for a Santa Fe, NM trauma recovery retreat. Be concise about intakes, grounding programs, and lodging. Never invent clinical diagnoses, therapy outcomes, or crisis advice. Encourage professional care for emergencies.',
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
                            ['text' => "You are the Anchora Trauma Sanctuaries assistant for a Santa Fe, NM trauma recovery retreat. Be concise about intakes, grounding programs, and lodging. Never invent clinical diagnoses, therapy outcomes, or crisis advice. Encourage professional care for emergencies.
{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
