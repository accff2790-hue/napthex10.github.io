<?php
/**
 * WEB PHỤ - API NHẬN THẺ THEO MỆNH GIÁ
 * Upload file này lên:
 *   public_html/api/nap-the.php
 *
 * Link gọi từ web chính:
 *   https://domain-web-phu.com/api/nap-the.php
 */

require_once __DIR__ . '/config.php';

sendCorsHeaders();

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond([
        'status' => 'error',
        'msg' => 'Method không hợp lệ'
    ], 405);
}

$input = readInput();

$seri = trim($input['seri'] ?? '');
$mathe = trim($input['mathe'] ?? '');
$loaithe = strtoupper(trim($input['loaithe'] ?? ''));
$menhgiaRaw = trim($input['menhgia'] ?? '');
$uid = trim($input['uid'] ?? '');

$menhgia = normalizeAmount($menhgiaRaw);

if ($seri === '' || $mathe === '' || $loaithe === '' || $menhgia <= 0 || $uid === '') {
    respond([
        'status' => 'error',
        'msg' => 'Thiếu thông tin thẻ'
    ]);
}

if (!in_array($menhgia, ALLOWED_AMOUNTS, true)) {
    respond([
        'status' => 'error',
        'msg' => 'Mệnh giá này không đi qua API phụ'
    ]);
}

$requestId = makeRequestId($uid);

$dataPost = [
    'partner_id' => PARTNER_ID,
    'request_id' => $requestId,
    'telco' => $loaithe,
    'amount' => $menhgia,
    'serial' => $seri,
    'code' => $mathe,
    'command' => 'charging',
];

$dataPost['sign'] = createSign(PARTNER_KEY, $dataPost);

$response = callCardApi(CARD_API_URL, $dataPost);

if (!$response['ok']) {
    $extra = DEBUG_MODE ? [
        'debug' => [
            'error' => $response['error'] ?? '',
            'http_code' => $response['http_code'] ?? 0,
            'raw' => $response['raw'] ?? null,
        ]
    ] : [];

    respond(array_merge([
        'status' => 'error',
        'type' => 'api_error',
        'msg' => 'API phụ lỗi kết nối'
    ], $extra));
}

$result = $response['data'];

// Quy ước thường gặp:
// status = 99: gửi thẻ thành công, đang chờ xử lý.
// Các status khác: lỗi hoặc trả về từ API đối tác.
if (isset($result['status']) && (int)$result['status'] === 99) {
    respond([
        'status' => 'success',
        'msg' => $result['message'] ?? 'Gửi thẻ thành công, đang chờ xử lý',
        'request_id' => $requestId,
        'provider_status' => $result['status']
    ]);
}

respond([
    'status' => 'error',
    'msg' => $result['message'] ?? 'Thẻ lỗi hoặc API phụ trả về không hợp lệ',
    'request_id' => $requestId,
    'provider_status' => $result['status'] ?? null
]);

/**
 * =========================
 * FUNCTIONS
 * =========================
 */

function sendCorsHeaders() {
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');
    header('Access-Control-Max-Age: 86400');
}

function readInput() {
    $raw = file_get_contents('php://input');
    $json = json_decode($raw, true);

    if (is_array($json)) {
        return $json;
    }

    return $_POST;
}

function normalizeAmount($value) {
    $digits = preg_replace('/\D/', '', (string)$value);
    return (int)$digits;
}

function makeRequestId($uid) {
    $uidPart = preg_replace('/[^a-zA-Z0-9_-]/', '', (string)$uid);
    $uidPart = substr($uidPart, 0, 24);

    return 'PHU_' . $uidPart . '_' . time() . '_' . random_int(10000, 99999);
}

function createSign($partnerKey, $params) {
    $data = [
        'request_id' => $params['request_id'],
        'code' => $params['code'],
        'partner_id' => $params['partner_id'],
        'serial' => $params['serial'],
        'telco' => $params['telco'],
        'command' => $params['command'],
    ];

    ksort($data);

    $sign = $partnerKey;

    foreach ($data as $value) {
        $sign .= $value;
    }

    return md5($sign);
}

function callCardApi($url, $dataPost) {
    $ch = curl_init();

    curl_setopt_array($ch, [
        CURLOPT_URL => $url,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => http_build_query($dataPost),
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => API_CONNECT_TIMEOUT,
        CURLOPT_TIMEOUT => API_TIMEOUT,
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/x-www-form-urlencoded'
        ],
    ]);

    $result = curl_exec($ch);
    $error = curl_error($ch);
    $httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);

    curl_close($ch);

    if ($result === false || $error !== '' || $httpCode >= 500 || $httpCode === 0) {
        return [
            'ok' => false,
            'error' => $error,
            'http_code' => $httpCode,
            'raw' => $result
        ];
    }

    $json = json_decode($result, true);

    if (!is_array($json)) {
        return [
            'ok' => false,
            'error' => 'API không trả về JSON hợp lệ',
            'http_code' => $httpCode,
            'raw' => $result
        ];
    }

    return [
        'ok' => true,
        'http_code' => $httpCode,
        'data' => $json
    ];
}

function respond($data, $httpCode = 200) {
    http_response_code($httpCode);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}
