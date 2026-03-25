<?php

namespace App\Ai\Agents;

class VoiceBot
{
    public function generateSpeech(string $text)
    {
        // OpenAI client
        $client = \OpenAI::client(env('OPENAI_API_KEY'));

        $audio = $client->audio()->speech([
            'model' => 'gpt-4o-mini-tts',
            'input' => $text,
            'voice' => 'alloy',
        ]);

        return $audio;
    }
}
