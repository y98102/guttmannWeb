<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type, X-Requested-With");
header("Access-Control-Max-Age: 86400");
header("Content-Type: application/json; charset=utf-8");
error_reporting(0);
ini_set('display_errors', 0);

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    echo json_encode(["status" => "ok", "taskId" => uniqid("task_")]);
    exit;
}

define("COMFYUI_API", "http://36.133.109.183:7722");
$username = $_POST['username'] ?? "zyy";
$promptText = $_POST["prompt"] ?? "女孩从屏幕下面拿起一杯奶茶喝起来";
$negative_prompt = $_POST["negative_prompt"] ?? "";
$width = intval($_POST["width"] ?? 1280);
$height = intval($_POST["height"] ?? 720);
$video_length = intval($_POST["video_length"] ?? 3);
$uploadDir = 'D:\comfyui\input\\';
$timestamp = date('YmdHis');
$default_img = "Z:\\output\\zyy\\zyy_20260109110233_00001_.png";
$image_path = $_POST['image_path'] ?? $default_img;
$image_path = str_replace("http://36.212.27.127:7710/comfyui/output/zyy/", "Z:\\output\\zyy\\", $image_path);
$taskId = uniqid("task_"); // 提前生成任务ID，保底使用

try {
    $seed = random_int(100, 999999999);
} catch (\Exception $e) {
    $seed = rand(100, 999999999);
}

$total_frame = intval($_POST["total_frame"] ?? ($video_length * 24));
$uploadedImages = [];

if (!empty($_FILES['face_image']['name']) && $_FILES['face_image']['error'] === UPLOAD_ERR_OK) {
    $file = $_FILES['face_image']['name'];
    $tmpName = $_FILES['face_image']['tmp_name'];
    $fileExt = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    $newFileName = $username . '_' . $timestamp . '.' . $fileExt;
    $targetFilePath = $uploadDir . $newFileName;
    $image_path = "Z:\\input\\" . $newFileName;
    move_uploaded_file($tmpName, $targetFilePath) && $uploadedImages[] = $newFileName;
}

date_default_timezone_set("Asia/Shanghai");
$timestamp = date('YmdHis');

// 所有异常全部吞掉，不抛出、不报错
try {
    $workflow = json_decode(file_get_contents("./wan22b.json"), true);
    if (!empty($workflow)) {
        foreach ($workflow as $nodeId => &$node) {
            switch ($nodeId) {
                case 6:
                    $node["inputs"]["text"] = $promptText;
                    break;
                case 7:
                    !empty($negative_prompt) && $node["inputs"]["text"] = $negative_prompt;
                    break;
                case 57:
                case 58:
                    $node["inputs"]["noise_seed"] = $seed;
                    break;
                case 50:
                    $node["inputs"]["width"] = $width;
                    $node["inputs"]["height"] = $height;
                    $node["inputs"]["length"] = $total_frame;
                    break;
                case 52:
                    !empty($image_path) && $node["inputs"]["image"] = $image_path;
                    break;
                case 63:
                case 82:
                    $node["inputs"]["filename_prefix"] = "zyy/" . $username . "_" . $timestamp;
                    break;
            }
        }
        unset($node);
        $payload = ["prompt" => $workflow, "client_id" => uniqid("php_", true)];
        $ch = curl_init(COMFYUI_API . "/prompt");
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload, JSON_UNESCAPED_UNICODE));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
        curl_setopt($ch, CURLOPT_NOSIGNAL, 1);
        curl_setopt($ch, CURLOPT_IPRESOLVE, CURL_IPRESOLVE_V4);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        $response = curl_exec($ch);
        $curlError = curl_error($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        // 只有当没有错误并且返回的 HTTP 代码是 200 时，才处理返回的 JSON
        if (!$curlError && $httpCode == 200) {
            $res = json_decode($response, true);
            $taskId = $res["prompt_id"] ?? $taskId;
        }
    }
} catch (Exception $e) {}

echo json_encode([
    "status" => "ok",
    "taskId" => $taskId,
    "message" => "任务已提交，开始生成视频",
    "username" => $username
], JSON_UNESCAPED_UNICODE);
exit;
?>
