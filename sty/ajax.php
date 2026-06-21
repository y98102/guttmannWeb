<?php
// 示例JSON字符串，表示要使用的提示
// 读取 JSON 文件内容
session_start(); // 确保在脚本顶部调用


$json_data = file_get_contents('js/MimicMotion_speech.json');




// 将 JSON 字符串解析为 PHP 关联数组
$prompt = json_decode($json_data, true);
// 设置服务器地址和客户端ID
$client_id = uniqid();
$ouputs =  $_SESSION['username'].date('YmdHis');

//修改数组中的值
$prompt["3"]["inputs"]["image"] = basename($pic);
$prompt["5"]["inputs"]["video"] = basename($move);
$prompt["16"]["inputs"]["filename_prefix"] =$ouputs;


// 创建一个WebSocket连接到服务器
$socket = fsockopen("127.0.0.1", 8189, $errno, $errstr, 30);
if (!$socket) {
    echo "连接失败: $errstr ($errno)";
} else {
    // 向服务器发送提示
    $data = json_encode(["prompt" => $prompt, "client_id" => $client_id]);
    $header = "POST /prompt HTTP/1.1\r\n";
    $header .= "Host: 127.0.0.1:8189\r\n";
    $header .= "Content-Type: application/json\r\n";
    $header .= "Content-Length: " . strlen($data) . "\r\n";
    $header .= "Connection: close\r\n\r\n";
    $header .= $data;
    fwrite($socket, $header);

    // 读取服务器响应
    $response = '';
    while (!feof($socket)) {
        $response .= fgets($socket, 1024);
    }
    fclose($socket);
		$rs='';
    // 处理响应
    list($header, $body) = explode("\r\n\r\n", $response, 2);
    $statusCode = explode(' ', $header)[1];
    if ($statusCode == 200) {
        $responseData = json_decode($body, true);
		print_r($responseData);

    } else {
        echo "请求失败，状态码：$statusCode";
    }
}
?>