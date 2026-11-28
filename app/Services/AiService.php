<?php

namespace App\Services;

use App\Models\ChatLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AiService
{
    /** @var array<int, array{q: string, a: string}> */
    protected array $faq = [
        0 => [
            'q' => 'leed bdc new construction renovation credit documentation',
            'a' => 'LEED BD+C consulting covers credit roadmaps, owner workshops, and documentation through construction. Leafmark keeps evidence packages review-ready. Call (312) 555-0173.',
        ],
        1 => [
            'q' => 'leed om existing building operations maintenance performance',
            'a' => 'O+M programs help facility teams set policies, metering, and performance periods that match LEED O+M without overwhelming staff.',
        ],
        2 => [
            'q' => 'credit strategy workshop target level midwest climate',
            'a' => 'Credit strategy workshops pressure-test target levels against Midwest climate, utilities, and budget so high-risk credits are flagged early.',
        ],
        3 => [
            'q' => 'documentation management templates qa gbci submission',
            'a' => 'Documentation management uses task queues, templates, and internal QA before GBCI submission to reduce review loops.',
        ],
        4 => [
            'q' => 'commissioning coordination cx enhanced fundamental',
            'a' => 'We align commissioning agents with LEED credit evidence so fundamental and enhanced Cx scopes stay on schedule.',
        ],
        5 => [
            'q' => 'recertification om performance period data',
            'a' => 'Recertification support builds calendars, refreshes evidence, and coaches submissions for existing certified assets.',
        ],
        6 => [
            'q' => 'schedule quote chicago naperville milwaukee indianapolis cost price',
            'a' => 'Call or text (312) 555-0173, use the contact form, or WhatsApp us. Consults across Chicago, Naperville, Milwaukee, and Indianapolis are usually available within two weeks.',
        ],
        7 => [
            'q' => 'certification timeline how long registration review',
            'a' => 'Timelines depend on rating system and team readiness. Leafmark shares a milestone plan in the proposal — registration to final review often spans the full design and construction calendar.',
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
            'blog' => "Write a concise SEO blog post outline and intro for a LEED consulting firm about: {$prompt}",
            'description' => "Write a compelling service description for LEED consulting: {$prompt}",
            'automation' => "Suggest 5 practical AI automations for a LEED consulting SME ERP related to: {$prompt}",
            'troubleshoot' => "Troubleshoot this LEED consulting operations issue with clear steps: {$prompt}",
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

        return 'Thanks for reaching Leafmark LEED Advisors. We support LEED BD+C, O+M, credit strategy, documentation, commissioning coordination, and recertification across Chicago and the Midwest. Call (312) 555-0173 for a consult.';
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
                        'content' => 'You are the Leafmark LEED Advisors assistant for a Chicago, IL LEED consulting firm. Be concise and practical about BD+C, O+M, credit strategy, documentation, commissioning coordination, recertification, and scheduling. Never invent guaranteed certification outcomes.',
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
                            ['text' => "You are Leafmark LEED Advisors assistant (Chicago LEED consulting). Answer briefly:\n{$message}"],
                        ],
                    ],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', 'Unable to generate a response.');
    }
}
