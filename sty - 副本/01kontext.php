<?php
session_start();
header("Content-Type: application/json; charset=utf-8");

define("COMFYUI_API", "http://36.139.9.74:7720");
date_default_timezone_set("Asia/Shanghai");

try {
    // 读取 kontext.json 作为工作流模板
    $workflow = json_decode(file_get_contents("../dhznt/js/kontext1.json"), true);
    //上面kontext的工作流很奇怪，要换成kontext1.json
    $uploadDir = 'D:\comfyui\input\\';
    $timestamp = date('YmdHis');

    // 处理文件上传
    $uploadedImages = [];
    if (!empty($_FILES['face_images'])) {
        $files = is_array($_FILES['face_images']['name']) ? $_FILES['face_images']['name'] : [$_FILES['face_images']['name']];
        foreach ($files as $i => $originalName) {
            $tmpName = is_array($_FILES['face_images']['tmp_name']) ? $_FILES['face_images']['tmp_name'][$i] : $_FILES['face_images']['tmp_name'];
            if ($_FILES['face_images']['error'][$i] === UPLOAD_ERR_OK) {
                $fileExt = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
                $newFileName = $_SESSION['username'] . '.' . $timestamp . '.' . $fileExt;
                $targetFilePath = $uploadDir . $newFileName;
                if (move_uploaded_file($tmpName, $targetFilePath)) {
                    $uploadedImages[] = $newFileName;
                }
            }
        }
    }

    // 获取前端参数
    $promptText = $_POST["prompt"] ?? "the girl stand in the beach";
    $negative_prompt = $_POST["negative_prompt"] ?? "";
    $seed   = $_POST["seed"] ?? random_int(100000, 999999);
    $steps  = intval($_POST["steps"] ?? 20);
    $width  = intval($_POST["width"] ?? 1024);
    $height = intval($_POST["height"] ?? 1024);
    $image_path = $_POST["image_path"] ?? "";
    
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
            case "LoadImage":
                if($image_path){
                  $node["inputs"]["image"] = $image_path;
                }
                break;
            case "SaveImage":
                // 将第60行修改为：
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
        "message" => "任务已提交(kontext)",
        "username" => $_SESSION['username'],
        "uploadedImages" => $uploadedImages
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);
}

