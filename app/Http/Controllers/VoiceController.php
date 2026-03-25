<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Ai\Agents\VoiceBot;

class VoiceController extends Controller
{
    public function textToSpeech(Request $request)
    {
        try {
            $request->validate([
                'text' => 'required|string|max:5000'
            ]);

            $text = $request->input('text');

            $voiceBot = new VoiceBot();
            $audio = $voiceBot->generateSpeech($text);

            return response($audio)
                ->header('Content-Type', 'audio/mpeg')
                ->header('Content-Disposition', 'inline; filename="speech.mp3"');

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
