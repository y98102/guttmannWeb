<?php
session_start();
header("Content-Type: application/json; charset=utf-8");
define("COMFYUI_API", "http://36.133.109.183:7722");
date_default_timezone_set("Asia/Shanghai");

$timestamp = date('YmdHis');
try {
    $workflow = json_decode(file_get_contents("./wan22b.json"), true);

    // 获取前端参数
    $promptText       = $_POST["prompt"] ?? "女孩从屏幕下面拿起一台ipad玩起来";
    $negative_prompt  = $_POST["negative_prompt"] ?? "";
    $seed             = random_int(100, 999999999);
    $width            = intval($_POST["width"] ?? 1280);
    $height           = intval($_POST["height"] ?? 720);
    $total_frame      = intval($_POST["total_frame"] ?? 160);
    $image_path       = $_POST["image_path"] ?? "Z:\\output\\zyy\\zyy_20260109110233_00001_.png";
    $timestamp        = time();

    // === 按节点编号修改 ===
    foreach ($workflow as $nodeId => &$node) {
        switch ($nodeId) {
            case 6: // 正向提示词
                $node["inputs"]["text"] = $promptText;
                break;

            case 7: // 负向提示词
                if (!empty($negative_prompt)) {
                    $node["inputs"]["text"] = $negative_prompt;
                }
                break;

            case 57: // KSampler 高噪声
            case 58: // KSampler 低噪声
                $node["inputs"]["noise_seed"] = intval($seed);
                if (isset($_POST["steps"])) {
                    $node["inputs"]["steps"] = intval($_POST["steps"]);
                }
                break;

            case 50: // WanImageToVideo
                $node["inputs"]["width"]  = $width;
                $node["inputs"]["height"] = $height;
                $node["inputs"]["length"] = $total_frame;
                if (!empty($image_path)) {
                    $workflow[52]["inputs"]["image"] = $image_path; // 更新 LoadImage 节点
                }
                break;
            case 63: // 输出视频
            case 82:
                $node["inputs"]["filename_prefix"] = "zyy/".$_SESSION['username'] . "_" . $timestamp;
                break;
        }
    }
    unset($node);

    // === 提交到 ComfyUI API ===
    $payload = [
        "prompt"    => $workflow,
        "client_id" => uniqid("php_", true)
    ];

    $ch = curl_init(COMFYUI_API . "/prompt");
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 5);   // 超时5秒
    curl_setopt($ch, CURLOPT_NOSIGNAL, 1);
    $response = curl_exec($ch);
    $curlError = curl_error($ch);
    curl_close($ch);

    $res = json_decode($response, true);
    $taskId = $res["prompt_id"] ?? uniqid("task_");

    // === 调试模式（建议先开着）===
    $debug = true;
    if ($debug) {
        echo json_encode([
            "status"   => "ok",
            "taskId"   => $taskId,
            "message"  => "任务已提交",
            "username" => $_SESSION['username'],
            "raw"      => $response,   // ComfyUI 原始返回
            "curlErr"  => $curlError   // 如果 curl 出错，这里会显示
        ]);
    } else {
        echo json_encode([
            "status"   => "ok",
            "taskId"   => $taskId,
            "message"  => "任务已提交",
            "username" => $_SESSION['username'],
        ]);
    }

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);
}
