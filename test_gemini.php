<?php
preg_match('/GEMINI_API_KEY=(.+)/', file_get_contents(__DIR__ . '/.env'), $m);
$apiKey = trim($m[1] ?? '');

$models = ['gemini-1.5-flash', 'gemini-1.5-pro', 'gemini-pro', 'gemini-1.0-pro'];

foreach ($models as $model) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}");
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
        'contents' => [['parts' => [['text' => 'Reply with: AI_IS_WORKING']]]],
        'generationConfig' => ['maxOutputTokens' => 10]
    ]));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 15);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

    $response = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    $data = json_decode($response, true);
    $ok = $code === 200 && isset($data['candidates'][0]['content']['parts'][0]['text']);

    if ($ok) {
        echo "✅ WORKING MODEL: {$model}\n";
        echo "Response: " . $data['candidates'][0]['content']['parts'][0]['text'] . "\n";
        break;
    } else {
        $msg = substr($data['error']['message'] ?? $response, 0, 100);
        echo "❌ {$model}: {$msg}\n";
    }
}
