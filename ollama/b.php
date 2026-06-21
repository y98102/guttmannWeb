<?php

// 设置允许跨域的头部
header("Access-Control-Allow-Origin: *");  // 允许所有来源
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");  // 允许的方法
header("Access-Control-Allow-Headers: Content-Type");  // 允许的头部

// 获取前端传来的 JSON 数据
$data = json_decode(file_get_contents('php://input'), true);

// 设置 API 请求的 URL
$apiUrl = 'http://36.212.39.149:11434/api/generate';

// 准备 POST 数据
$postData = json_encode([
    'model' => $data['model'],
    'prompt' => $data['prompt']
]);

// 初始化 cURL 请求
$ch = curl_init($apiUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
]);

// 执行请求并获取响应
$response = curl_exec($ch);

// 获取响应头
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$contentType = curl_getinfo($ch, CURLINFO_CONTENT_TYPE);

curl_close($ch);

// 返回 Content-Type 信息
if ($response === false) {
    $error = curl_error($ch);
    echo json_encode(['success' => false, 'error' => $error]);
    exit;
}

// 如果响应类型是其他的，直接返回错误信息
if (strpos($contentType, 'application/x-ndjson') === false) {
    echo json_encode(['success' => false, 'error' => "Unexpected response type: $contentType"]);
    exit;
}

// 解析返回的内容
$lines = explode("\n",
