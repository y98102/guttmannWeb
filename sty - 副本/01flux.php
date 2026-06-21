<?php
session_start();
header("Content-Type: application/json; charset=utf-8");

define("COMFYUI_API", "http://192.168.0.136:7720");
date_default_timezone_set("Asia/Shanghai");
$timestamp = date('YmdHis');
try {
    // 读取工作流模板
    $workflow = json_decode(file_get_contents("../dhznt/js/draw.json"), true);

    // 获取前端参数
    $promptText = $_POST["prompt"] ?? "a chinese girl, front view, very beautiful, smiling looking at viewer";
    $negative_prompt = $_POST["negative_prompt"] ?? "";
    $seed   = $_POST["seed"] ?? random_int(100000, 999999);
    $steps  = intval($_POST["steps"] ?? 20);
    $width  = intval($_POST["width"] ?? 1024);
    $height = intval($_POST["height"] ?? 1024);

    // 修改 workflow
    foreach ($workflow as &$node) {
        switch ($node["class_type"]) {
            case "CLIPTextEncode":
                $node["inputs"]["text"] = $promptText;
                break;
            case "KSampler":
                $node["inputs"]["seed"]  = intval($seed);
                $node["inputs"]["steps"] = $steps;
                break;
            case "EmptySD3LatentImage":
                $node["inputs"]["width"]  = $width;
                $node["inputs"]["height"] = $height;
                break;
            case "LoraLoaderModelOnly":
                $node["inputs"]["lora_name"] = $_POST["lora"] ?? "亚洲人像风格.safetensors";
                break;
            case "BatchSize":
                $node["inputs"]["batch_size"] = intval($_POST["batch_size"] ?? 1);
                break;     
            case "SaveImage":
                // 将第41行修改为：
                $node["inputs"]["filename_prefix"] = $_SESSION['username'] . "_" . $timestamp;
                break;
        }
    }
    unset($node);

    // === 异步提交任务 ===
    $ch = curl_init(COMFYUI_API . "/prompt");
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(["prompt" => $workflow]));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 1);   // 超时1秒，不阻塞
    curl_setopt($ch, CURLOPT_NOSIGNAL, 1);
    $response = curl_exec($ch);
    curl_close($ch);

    $res = json_decode($response, true);
    $taskId = $res["prompt_id"] ?? uniqid("task_");


    // 返回 JSON 给前端
    echo json_encode([
        "status" => "ok",
        "taskId" => $taskId,
        "message" => "任务已提交",
        "username" => $_SESSION['username'],
        "filename" => $_SESSION['username'] . "_" . $timestamp."_00001_.png"
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
        
    ]);
}
