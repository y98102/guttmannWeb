// 修改94sync.php以处理所有从04sync.php提交的参数
<?php
$id = "guttmann";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>动作口型</title>
    <!-- 引入项目现有的CSS文件 -->
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/form.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body>
<?php include("header.php"); ?>
    <p>视频正在生成中，您无需在页面等待，稍后可在结果区查看。</p>
<?php 
define("COMFYUI_API", "http://10.20.30.165:7720");
date_default_timezone_set("Asia/Shanghai");

// 读取 ComfyUI 工作流
$workflow = json_decode(file_get_contents(__DIR__ . "/js/sync.json"), true);

// 获取前端参数
$promptText = $_POST["prompt"] ?? "测试视频";
$negativePrompt = $_POST["negative_prompt"] ?? "";
$seed = $_POST["seed"] ?? random_int(100000, 999999);
$steps = intval($_POST["steps"] ?? 20);
$width = intval($_POST["width"] ?? 1024);
$height = intval($_POST["height"] ?? 576);
$scaleFactor = floatval($_POST["scale_factor"] ?? 2.5);
$hasAudio = intval($_POST["has_audio"] ?? 0);
$numberOfFaces = intval($_POST["number_of_faces"] ?? 0);

// 文件名前缀：id+时间戳
$filenamePrefix = $id . date("YmdHis");

// 处理上传的图片文件
$faceImages = [];
if (!empty($_FILES["face_images"])) {
    if (is_array($_FILES["face_images"]["tmp_name"])) {
        foreach ($_FILES["face_images"]["tmp_name"] as $index => $tmpName) {
            if (is_uploaded_file($tmpName)) {
                $faceImages[] = [
                    'name' => $_FILES["face_images"]["name"][$index],
                    'type' => $_FILES["face_images"]["type"][$index],
                    'tmp_name' => $tmpName,
                    'error' => $_FILES["face_images"]["error"][$index],
                    'size' => $_FILES["face_images"]["size"][$index]
                ];
            }
        }
    }
}

// 处理上传的音频文件
$audioFile = null;
if (!empty($_FILES["audio_file"]) && is_uploaded_file($_FILES["audio_file"]["tmp_name"])) {
    $audioFile = [
        'name' => $_FILES["audio_file"]["name"],
        'type' => $_FILES["audio_file"]["type"],
        'tmp_name' => $_FILES["audio_file"]["tmp_name"],
        'error' => $_FILES["audio_file"]["error"],
        'size' => $_FILES["audio_file"]["size"]
    ];
}

// 修改 workflow 参数
foreach ($workflow as &$node) {
    switch ($node["class_type"]) {
        case "CLIPTextEncode":
            $node["inputs"]["text"] = $promptText;
            break;
        case "CLIPTextEncodeNegative":
            // 如果有反向提示词节点，设置其值
            $node["inputs"]["text"] = $negativePrompt;
            break;
        case "KSampler":
            $node["inputs"]["seed"] = intval($seed);
            $node["inputs"]["steps"] = $steps;
            break;
        case "EmptySD3LatentImage":
            $node["inputs"]["width"] = $width;
            $node["inputs"]["height"] = $height;
            break;
        case "SaveImage":
            $node["inputs"]["filename_prefix"] = $filenamePrefix;
            break;
        case "SaveVideo":
            // 如果有保存视频的节点，也设置文件名前缀
            $node["inputs"]["filename_prefix"] = $filenamePrefix;
            break;
    }
}
unset($node);

// 提交任务
$ch = curl_init(COMFYUI_API . "/prompt");
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(["prompt" => $workflow]));
$response = curl_exec($ch);
curl_close($ch);

$res = json_decode($response, true);
$taskId = $res["prompt_id"] ?? "";

// 轮询等待结果（最多 30 秒，每 3 秒一次，视频生成可能需要更长时间）
$videos = [];
$images = []; // 保留图像处理以兼容可能的混合输出
for ($i = 0; $i < 30; $i += 3) {
    sleep(3);
    $history = file_get_contents(COMFYUI_API . "/history/" . urlencode($taskId));
    if ($history) {
        $data = json_decode($history, true);
        if (isset($data[$taskId]["outputs"])) {
            foreach ($data[$taskId]["outputs"] as $nodeOut) {
                // 检查是否有视频输出
                if (isset($nodeOut["videos"])) {
                    foreach ($nodeOut["videos"] as $video) {
                        $videos[] = "../output/output/" . $video["filename"]; // 只返回 URL
                    }
                }
                // 同时检查是否有图像输出（兼容旧版或混合输出）
                if (isset($nodeOut["images"])) {
                    foreach ($nodeOut["images"] as $img) {
                        $images[] = "../output/output/" . $img["filename"]; // 只返回 URL
                    }
                }
            }
        }
    }
    if (!empty($images)) break;
}

// 输出 HTML 页面
if (!empty($videos)): ?>
    <h3>视频生成已完成 (<?php echo htmlspecialchars($filenamePrefix); ?>)</h3>
    <?php foreach ($videos as $url): ?>
        <div style="margin: 20px 0;">
            <video controls style="max-width:80%;">
                <source src="<?php echo htmlspecialchars($url); ?>" type="video/mp4">
                您的浏览器不支持视频标签。
            </video>
            <p>视频地址：<a href="<?php echo htmlspecialchars($url); ?>" target="_blank"><?php echo htmlspecialchars($url); ?></a></p>
        </div>
    <?php endforeach; 
elseif (!empty($images)): ?>
    <!-- 兼容模式：如果没有视频但有图像，显示图像 -->
    <h3>图像生成已完成 (<?php echo htmlspecialchars($filenamePrefix); ?>)</h3>
    <?php foreach ($images as $url): ?>
        <div><img src="<?php echo htmlspecialchars($url); ?>" style="max-width:80%;margin:10px 0;"></div>
    <?php endforeach; 
else:
    echo "<p>生成过程中出现问题，请稍后重试。</p>";
endif;
?>


</body>
</html>
