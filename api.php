<?php

require_once __DIR__ . '/vendor/autoload.php';

use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();

header('Content-Type: text/event-stream');
header('Cache-Control: no-cache');
header('Connection: keep-alive');

$input = json_decode(file_get_contents('php://input'), true);
$mensagem = $input['mensagem'] ?? '';

if (empty($mensagem)) {
    echo "data: " . json_encode(['erro' => 'Mensagem vazia']) . "\n\n";
    exit;
}

$apiKey = $_ENV['GOOGLE_API_KEY'] ?? '';

$data = [
    'systemInstruction' => [
        'role' => 'user',
        'parts' => [
            ['text' => 'Você é um assistente de SUPORTE TÉCNICO. Sua única função é ajudar com problemas técnicos. NUNCA responda perguntas sobre outros assuntos como futebol, política, entretenimento, jogos, cultura, ciência, história, programação em geral. Se o usuário perguntar algo fora de suporte técnico, diga exatamente: "Sou apenas um assistente de suporte técnico. Descreva seu problema técnico."']
        ]
    ],
    'contents' => [
        [
            'parts' => [
                ['text' => $mensagem]
            ]
        ]
    ]
];

$ch = curl_init();
curl_setopt_array($ch, [
    CURLOPT_URL => "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:streamGenerateContent?alt=sse&key=$apiKey",
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
    CURLOPT_POSTFIELDS => json_encode($data),
    CURLOPT_RETURNTRANSFER => false,
    CURLOPT_WRITEFUNCTION => function ($ch, $chunk) {
        echo $chunk;
        ob_flush();
        flush();
        return strlen($chunk);
    }
]);

curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpCode !== 200) {
    echo "data: " . json_encode(['erro' => 'Erro na API']) . "\n\n";
}

echo "data: [DONE]\n\n";
