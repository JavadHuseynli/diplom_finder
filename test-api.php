<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Set session save path to project directory
$session_path = __DIR__ . '/sessions';
if (!file_exists($session_path)) {
    mkdir($session_path, 0777, true);
}
session_save_path($session_path);
session_start();

// Check if user is logged in
if (!isset($_SESSION['istifadeci'])) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'İcazə yoxdur']);
    exit();
}

// Load API configuration
$config_file = __DIR__ . '/config/api_config.php';
if (!file_exists($config_file)) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'API konfiqurasiyası tapılmadı']);
    exit();
}

include $config_file;

$provider = $_GET['provider'] ?? '';

header('Content-Type: application/json');

if ($provider === 'gemini') {
    if (empty(GEMINI_API_KEY)) {
        echo json_encode(['success' => false, 'message' => 'Gemini API açarı təyin edilməyib']);
        exit();
    }

    // Test Gemini API
    $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-pro:generateContent?key=" . GEMINI_API_KEY;

    $data = [
        'contents' => [
            [
                'parts' => [
                    ['text' => 'Salam de']
                ]
            ]
        ]
    ];

    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json'
    ]);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);

    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($http_code === 200) {
        $result = json_decode($response, true);
        if (isset($result['candidates'])) {
            echo json_encode(['success' => true, 'message' => 'Gemini API uğurla test edildi! Bağlantı işləyir.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gemini cavab verdi, lakin gözlənilməz format']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Gemini API xətası: HTTP ' . $http_code]);
    }

} elseif ($provider === 'openai') {
    if (empty(OPENAI_API_KEY)) {
        echo json_encode(['success' => false, 'message' => 'OpenAI API açarı təyin edilməyib']);
        exit();
    }

    // Test OpenAI API
    $ch = curl_init('https://api.openai.com/v1/chat/completions');

    $data = [
        'model' => 'gpt-4o-mini',
        'messages' => [
            ['role' => 'user', 'content' => 'Salam de']
        ],
        'max_tokens' => 10
    ];

    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Authorization: Bearer ' . OPENAI_API_KEY
    ]);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);

    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($http_code === 200) {
        $result = json_decode($response, true);
        if (isset($result['choices'])) {
            echo json_encode(['success' => true, 'message' => 'OpenAI API uğurla test edildi! Bağlantı işləyir.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'OpenAI cavab verdi, lakin gözlənilməz format']);
        }
    } else {
        $result = json_decode($response, true);
        $error_msg = $result['error']['message'] ?? 'HTTP ' . $http_code;
        echo json_encode(['success' => false, 'message' => 'OpenAI API xətası: ' . $error_msg]);
    }

} else {
    echo json_encode(['success' => false, 'message' => 'Naməlum provayder']);
}
?>
