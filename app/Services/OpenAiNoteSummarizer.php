<?php
/**
 * Created by PhpStorm.
 * User: user
 * Date: 10/26/25
 * Time: 12:22 AM
 */

namespace App\Services;

use App\Services\Contracts\NoteSummarizer;
use OpenAI;

class OpenAiNoteSummarizer implements NoteSummarizer
{
    public function summarize(string $raw): array
    {
        $client = OpenAI::client(config('services.openai.key'));

        $prompt = <<<PROMPT
You are a medical note translator. Convert the following clinical note into
patient-friendly language (8th grade reading level). Provide:
1) A concise summary (<= 250 words).
2) A glossary: array of {term, definition} for key medical terms.
Avoid diagnosis or treatment recommendations. Mark uncertain items clearly.

NOTE:
{$raw}
PROMPT;

        $resp = $client->chat()->create([
            'model' => 'gpt-4o-mini', // or your preferred model
            'messages' => [
                ['role' => 'system', 'content' => 'You are a careful medical explainer.'],
                ['role' => 'user', 'content' => $prompt],
            ],
            'temperature' => 0.2,
        ]);

        $text = $resp->choices[0]->message->content ?? '';
        // You can parse using JSON mode instead for structured glossary
        // e.g., with response_format: { "type": "json_object" }

        // Minimal example parser (improve in production)
        $summary  = $text;
        $glossary = [];
        $meta     = ['model' => 'gpt-4o-mini', 'tokens' => $resp->usage?->totalTokens];

        return [$summary, $glossary, $meta];
    }
}