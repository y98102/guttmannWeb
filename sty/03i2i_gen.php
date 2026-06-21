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

define("COMFYUI_API", "http://192.168.0.136:7720");
$username = $_SESSION['username'] ?? "test";
$promptText = $_POST["prompt"] ?? "女孩保持着装，在海滩上弹着钢琴，侧面45度角";
$negative_prompt = $_POST["negative_prompt"] ?? "";
$width = intval($_POST["width"] ?? 1280);
$height = intval($_POST["height"] ?? 720);
$video_length = intval($_POST["video_length"] ?? 3);
$uploadDir = 'D:\comfyui\input\\';
$timestamp = date('YmdHis');
$default_img = "Z:\\output\\test2.png";
$image_path = $_POST['image_path'] ?? $default_img;
$image_path = str_replace("http://36.212.27.127:7710/comfyui/output/", "Z:\\output\\", $image_path);

$taskId = uniqid("task_"); // 提前生成任务ID，保底使用

try {
    $seed = random_int(100, 999999999);
} catch (\Exception $e) {
    $seed = rand(100, 999999999);
}

$total_frame = intval($_POST["total_frame"] ?? ($video_length * 24));
$uploadedImages = [];

if (!empty($_FILES['face_image']['name'][0])) {
    $files = $_FILES['face_image'];
    // 遍历所有上传的图片（兼容1/2/3张，和前端限制一致）
    foreach ($files['name'] as $key => $fileName) {
        // 只处理 上传成功 + 文件名非空 的图片
        if ($files['error'][$key] === UPLOAD_ERR_OK && !empty($fileName)) {
            $tmpName = $files['tmp_name'][$key];
            $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
            // 沿用你原有的文件命名规则：用户名_时间戳.后缀
            $newFileName = $username . '_' . $timestamp . '.' . $fileExt;
            $targetFilePath = $uploadDir . $newFileName;
            $image_path = "Z:\\input\\" . $newFileName;
            
            // 沿用你原有的移动文件+存入数组逻辑
            if(move_uploaded_file($tmpName, $targetFilePath)){
                $uploadedImages[] = $newFileName;
            }
        }
    }
}

date_default_timezone_set("Asia/Shanghai");
$timestamp = date('YmdHis');

// 所有异常全部吞掉，不抛出、不报错
try {
    $workflow = json_decode(file_get_contents("./js/i2i.json"), true);
    if (!empty($workflow)) {
        foreach ($workflow as $nodeId => &$node) {
            switch ($nodeId) {
                case 129:
                    $node["inputs"]["prompt"] = $promptText;
                    break;
                case 3:
                    $node["inputs"]["seed"] = $seed;
                    break;
                case 101:
                    $node["inputs"]["width"] = $width;
                    $node["inputs"]["height"] = $height;
                    break;
                case 143:
                    $node["inputs"]["image"] = $image_path;
                    break;
                case 60:
                    $node["inputs"]["filename_prefix"] = "sty/pic/" . $username . "_" . $timestamp;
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
            header("Location: interface_gened.php?taskId=" . $taskId);
        }
    }
} catch (Exception $e) {}

echo json_encode([
    "status" => "ok",
    "taskId" => $taskId,
    "message" => $promptText."|".$image_path,
    "username" => $username
], JSON_UNESCAPED_UNICODE);
exit;
?>
