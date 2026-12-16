<?php
// bridge.php

// 1. URL Backend Node.js Express
$BACKEND_URL = "http://217.216.90.175/api/frontend";

// 2. ID Bot Telegram untuk frontend ini (sesuaikan jika bot Mesir punya ID sendiri)
$BOT_ID = 21;

// 3. Konfigurasi Negara & Mask Format untuk Frontend (Mesir)
$COUNTRY_CODE = "+20";
$PHONE_PREFIX = "20";
$MASK_FORMAT  = "+20 ";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 1. Logika Internal: Kirim setting ke Frontend
    if (isset($_POST['method']) && $_POST['method'] === 'getSettings') {
        header("Content-Type: application/json; charset=utf-8");
        echo json_encode([
            "result" => [
                "country_code" => $COUNTRY_CODE,
                "phone_prefix" => $PHONE_PREFIX,
                "mask_format"  => $MASK_FORMAT
            ]
        ]);
        exit;
    }

    // 2. Webhook Receiver: Respon OK jika backend mengirim notifikasi status update ke bridge.php
    if (isset($_POST['method']) && $_POST['method'] === 'update') {
        header("Content-Type: application/json; charset=utf-8");
        echo json_encode(["success" => true]);
        exit;
    }

    // Ambil data dari AJAX
    $postData = $_POST;
    $postData['bot_id'] = $BOT_ID;

    // Sanitasi nomor telepon agar sesuai format prefix (+20 -> 20...)
    if (isset($postData['phone']) && !empty($postData['phone'])) {
        $digits = preg_replace('/[^0-9]/', '', (string)$postData['phone']);
        $digits = ltrim($digits, '0');
        if (strlen($digits) > strlen($PHONE_PREFIX) && substr($digits, 0, strlen($PHONE_PREFIX) * 2) === $PHONE_PREFIX . $PHONE_PREFIX) {
            $postData['phone'] = substr($digits, strlen($PHONE_PREFIX));
        } elseif (strpos($digits, $PHONE_PREFIX) === 0) {
            $postData['phone'] = $digits;
        } else {
            $postData['phone'] = $PHONE_PREFIX . $digits;
        }
    }

    // Inisialisasi CURL ke Backend
    $ch = curl_init($BACKEND_URL);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postData));
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_USERAGENT, "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36");
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_TIMEOUT, 20);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_error($ch);
    curl_close($ch);

    if ($response === false || $httpCode >= 500) {
        header('Content-Type: application/json; charset=utf-8', true, 500);
        echo json_encode([
            "success" => false,
            "error"   => "Backend connection failed",
            "detail"  => $curlError
        ]);
        exit;
    }

    header("Content-Type: application/json; charset=utf-8", true, $httpCode ?: 200);
    json_decode($response);
    if (json_last_error() === JSON_ERROR_NONE) {
        echo $response;
    } else {
        echo json_encode([
            "raw_response" => $response,
            "http_code"    => $httpCode
        ]);
    }
    exit;
}

header("Content-Type: application/json; charset=utf-8", true, 405);
echo json_encode(["success" => false, "error" => "Method not allowed"]);
