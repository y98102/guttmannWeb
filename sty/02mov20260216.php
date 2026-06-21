<?php
session_start();
include("auth.php");  // 启动会话
include("../php/open172db.php");
include("../dhznt/functions.php");
include("sqls.php");

// 首先检查HTTP_REFERER是否存在，然后检查是否包含01ti2i.php
$referer = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : '';
$promptText = $_POST["prompt"];
$negative_prompt = $_POST["negative_prompt"] ?? "";
$width  = intval($_POST["width"] ?? 1280);
$height = intval($_POST["height"] ?? 720);
$total_frame = $_POST["video_length"]*24 ?? 160;
$uploadDir = 'D:\comfyui\input\\';
$timestamp = date('YmdHis');
$image_path = str_replace("Z:\output\\", "../output//", $_POST['image_path'] ?? "");
$seed = random_int(100, 999999999);

   

// 处理文件上传
$uploadedImages = [];
if (!$image_path || $image_path == "") {
    $files = is_array($_FILES['face_images']['name']) ? $_FILES['face_images']['name'] : [$_FILES['face_images']['name']];
    foreach ($files as $i => $originalName) {
        $tmpName = is_array($_FILES['face_images']['tmp_name']) ? $_FILES['face_images']['tmp_name'][$i] : $_FILES['face_images']['tmp_name'];
        if ($_FILES['face_images']['error'][$i] === UPLOAD_ERR_OK) {
            $fileExt = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
            $newFileName = $_SESSION['username'] . '_' . $timestamp . '.' . $fileExt;
            $targetFilePath = $uploadDir . $newFileName;
            $image_path = "Z:\input\\".$newFileName;
            if (move_uploaded_file($tmpName, $targetFilePath)) {
                $uploadedImages[] = $newFileName;
                
            }
        }
    }
}

//-----生成视频
define("COMFYUI_API", "http://36.133.109.183:7722");
date_default_timezone_set("Asia/Shanghai");

// 如果是GET请求，直接显示HTML页面
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    include("header.php");
    echo '<div style="display:block">';
    echo '<h3>请通过表单提交生成视频任务</h3>';
    echo '<p>当前页面仅用于处理POST请求，请返回上一页提交表单。</p>';
    echo '<a href="javascript:history.back()">返回上一页</a>';
    echo '</div>';
    include("footer.php");
    exit;
}

// POST请求：设置JSON响应头
header("Content-Type: application/json; charset=utf-8");

$timestamp = date('YmdHis');
try {
    $workflow = json_decode(file_get_contents("./js/wan22b.json"), true);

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
                $node["inputs"]["filename_prefix"] = $_SESSION['username'] . "_" . $timestamp;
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
    exit; // POST请求输出JSON后结束

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);
    exit; // POST请求输出JSON后结束
}

// 以下代码不会执行，因为GET请求已经exit了 


echo '<div style="display:block">';
// 保留原有的PHP代码逻辑
echo "POST数据：\n";
print_r($_POST);
echo '<br> <br>';
echo "\n\nFILES数据（上传的文件）：\n";
print_r("上传的文件路径：$image_path");
print_r("帧率：$total_frame");

echo '<br> <br>';

?>
<div id="loading-container" style="position: fixed; top: 15vh; left: 0; width: 100%; height: 100%; z-index: 9990; display:flex;">

    <div class="webmain" >
        <div class="banner">
            <div class="swiper-wrapper">
                <div class="swiper-slide"><a href="#"><img src="images/1.jpg"></a></div>
                <div class="swiper-slide"><a href="#"><img src="images/2.jpg"></a></div>
                <div class="swiper-slide"><a href="#"><img src="images/3.jpg"></a></div>
            </div>
            <div class="pagination"></div>
        </div>
    </div>
    <!-- 全屏半透明黑色覆盖层，包含loading-bar -->
        <div style="position: fixed; top: 15vh; left: 0; width: 100%; height: 100%; background-color: rgba(0, 0, 0, 0.7); z-index: 9999;
         display: none; flex-direction: column; justify-content: center; align-items: center;">
            <div style="color: white; font-size: 24px; margin-bottom: 30px;">
                内容预计5分钟内生成，请在
                <a style="color: #fff;font-size:30px;" href='90asset_pic.php'>数字资产</a>中查看。
            <br>
            </div>
            <div class="loading-bar" style="width: 300px; height: 20px; background-color: rgba(255, 255, 255, 0.2); border-radius: 10px; overflow: hidden;">
                <div class="fill" style="width: 0%; height: 100%; background-color: #4CAF50; transition: width 0.3s ease;"></div>
            </div>
            <div style="color: white; font-size: 24px; margin-top: 30px;">
                <a style="color: #fff;font-size:30px;" href='index.php'>返回首页</a>
            </div>
        </div>
    </div>
</div>
<?php
include("footer.php");
?>

