<?php
// 在 PHP 文件的开头添加以下内容，允许跨域请求
header("Access-Control-Allow-Origin: *");  // 允许任何来源进行跨域访问
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");  // 允许的 HTTP 请求方法
header("Access-Control-Allow-Headers: Content-Type");  // 允许的请求头
header("Content-Type: application/json; charset=utf-8");
define("COMFYUI_API", "http://192.168.0.136:7720");
date_default_timezone_set("Asia/Shanghai");
$timestamp = date('YmdHis');
if (!isset($_POST['username']) || $_POST['username'] === '') {
    $_POST['username'] = 'zyy';
}

try {
    // 读取01t2i.json配置文件
    $workflow = json_decode(file_get_contents("./ti2i2.json"), true);
    

    if ($workflow === null) {
        throw new Exception("无法读取或解析配置文件01t2i.json");
    }

    // 获取前端参数
    $promptText = $_POST["prompt"] ?? "一个中国女人，身穿旗袍，绣了一个换色的“美”字";
    $negative_prompt = $_POST["negative_prompt"] ?? "nsfw";
    $seed = $_POST["seed"] ?? random_int(100000, 999999);
    $width = intval($_POST["width"] ?? 1024);
    $height = intval($_POST["height"] ?? 1024);

    // 修改 T2I 配置的内容
    $workflow["3"]["inputs"]["seed"] = intval($seed);
    $workflow["6"]["inputs"]["text"] = $promptText;
    $workflow["7"]["inputs"]["text"] = $negative_prompt;
    $workflow["58"]["inputs"]["width"] = $width;
    $workflow["58"]["inputs"]["height"] = $height;

    // 修改保存图像的文件名
    $workflow["60"]["inputs"]["filename_prefix"] = "zyy/".$_POST['username'] . "_" . $timestamp;

    // === 异步提交任务 ===
    $ch = curl_init(COMFYUI_API . "/prompt");
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(["prompt" => $workflow]));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);   // 设置超时为30秒
    curl_setopt($ch, CURLOPT_NOSIGNAL, 1);
    $response = curl_exec($ch);
    
    if ($response === false) {
        throw new Exception("cURL 请求失败: " . curl_error($ch));
    }

    curl_close($ch);

    // 解析返回的响应
    $res = json_decode($response, true);
    $taskId = $res["prompt_id"] ?? uniqid("task_");

    // 返回 JSON 给前端
    echo json_encode([
        "status" => "ok",
        "taskId" => $taskId,
        "message" => "任务已提交",
        "username" => $_POST['username'],
        "filename" => $_POST['username'] . "_" . $timestamp . "_00001_.png"
    ]);

} catch (Exception $e) {
    error_log("错误信息: " . $e->getMessage());  // 记录错误日志
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage(),
        "username" => $_POST['username']
    ]);
}
