<?php
// 设置响应头，允许跨域请求
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');

// 获取前端请求的数据
$data = json_decode(file_get_contents('php://input'), true);

// 检查数据是否存在
if (!isset($data['prompt']) || empty($data['prompt'])) {
    echo json_encode(["error" => "Prompt is required"]);
    exit;
}

// Ollama 服务器的 API 地址
$ollama_url = 'http://36.212.39.149:11434/api/generate';

// 设置要发送的请求数据
$request_data = [
    'model' => 'qwen2.5:7b',
    'prompt' => $data['prompt']
];

// 使用 cURL 发送请求到 Ollama 服务器
$ch = curl_init($ollama_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($request_data));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
]);

$response = curl_exec($ch);

// 检查 cURL 请求是否成功
if ($response === false) {
    echo json_encode(["error" => "Request failed: " . curl_error($ch)]);
    curl_close($ch);
    exit;
}

// 输出原始响应，帮助调试
echo json_encode(["raw_response" => $response]);

// 检查 Ollama 返回的数据是否是有效的 JSON
if (isJson($response)) {
    // 输出有效的 JSON 响应
    echo $response;
} else {
    echo json_encode(["error" => "Invalid JSON response from Ollama server", "response" => $response]);
}

// 关闭 cURL 连接
curl_close($ch);

// 函数：检查是否是有效的 JSON
function isJson($string)
{
    json_decode($string);
    return (json_last_error() == JSON_ERROR_NONE);
}
?>
