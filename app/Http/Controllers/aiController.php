<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class aiController extends Controller
{


    public function aiResponse(Request $request)
    {
        $request->validate([
            'user_text' => 'required|string|max:1000'
        ]);

        $text = $request->user_text;

        $postData = [
            "contents" => [
                [
                    "role" => "user",
                    "parts" => [["text" => $text]]
                ]
            ],
            "generationConfig" => [
                "temperature" => 0.7,
                "topK" => 40,
                "topP" => 0.95,
                "maxOutputTokens" => 2048
            ]
        ];

        $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_URL => 'https://generativelanguage.googleapis.com/v1beta/models/gemini-3-flash-preview:generateContent',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($postData),
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'x-goog-api-key: ' . env('GEMINI_API_KEY'),
                'Cache-Control: no-cache'
            ],
            // Latency kam karne ke liye optimized settings
            CURLOPT_TIMEOUT => 30,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4,
            CURLOPT_TCP_NODELAY => 1
        ]);

        $response = curl_exec($curl);

        if (curl_errno($curl)) {
            return response()->json(['answer' => 'Connection error, please try again.'], 500);
        }

        curl_close($curl);

        $result = json_decode($response, true);

       // Log::debug('debug', $result);

        // Response structure check
        $aiText = $result['candidates'][0]['content']['parts'][0]['text']
            ?? 'Sorry, I could not generate a response at this moment.';

        return response()->json(['answer' => $aiText]);
    }


}
