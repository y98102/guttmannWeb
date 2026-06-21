<?php
include('auth.php');
include("header.php");
include("functions.php"); 
include("../php/open172db.php");
include("sqls.php");

$id = $_SESSION['username'] ?? 'guest';

// ======================= 基础配置 =======================
$uploadDir = 'D:\\comfyui\\input\\';
if (!is_dir($uploadDir)) {
    die("❌ 上传目录不存在: $uploadDir");
}

// 时间戳
$timestamp = date('YmdHis');

// ======================= 上传图片 =======================
$uploadedImages = [];

if (!empty($_FILES['face_images'])) {
    $files = $_FILES['face_images'];

    $fileCount = is_array($files['name']) ? count($files['name']) : 1;

    for ($i = 0; $i < $fileCount; $i++) {
        $error = is_array($files['error']) ? $files['error'][$i] : $files['error'];
        if ($error !== UPLOAD_ERR_OK) continue;

        $tmpName = is_array($files['tmp_name']) ? $files['tmp_name'][$i] : $files['tmp_name'];
        $originalName = is_array($files['name']) ? $files['name'][$i] : $files['name'];
        $fileExt = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

        if (!in_array($fileExt, ['jpg','jpeg','png','webp'])) continue;

        $newFileName = "{$id}.{$timestamp}.{$i}.{$fileExt}";
        $targetFilePath = $uploadDir . $newFileName;

        if (move_uploaded_file($tmpName, $targetFilePath)) {
            $uploadedImages[] = [
                'original_name' => $originalName,
                'new_name' => $newFileName,
                'file_path' => $targetFilePath,
                'status' => 'success'
            ];
            echo "✅ 图片上传成功: $targetFilePath<br>";
        } else {
            echo "❌ 图片上传失败: $originalName<br>";
        }
    }
} else {
    $uploadedImages[0]['new_name'] = str_replace('../', 'Z:/', $_POST['image_path']);    
    echo "图片路径:".$uploadedImages[0]['new_name'] . "<br>";
}

// ======================= 上传音频 =======================
$uploadedAudio = null;

if (!empty($_FILES['audio_file']) && $_FILES['audio_file']['error'] === UPLOAD_ERR_OK) {
    $tmpName = $_FILES['audio_file']['tmp_name'];
    $originalName = $_FILES['audio_file']['name'];
    $fileExt = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

    if (in_array($fileExt, ['wav','mp3','m4a'])) {
        $newFileName = "{$id}.{$timestamp}.audio.{$fileExt}";
        $targetFilePath = $uploadDir . $newFileName;

        if (move_uploaded_file($tmpName, $targetFilePath)) {
            $uploadedAudio = [
                'original_name' => $originalName,
                'new_name' => $newFileName,
                'file_path' => $targetFilePath,
                'status' => 'success'
            ];
            echo "✅ 音频上传成功: $targetFilePath<br>";
        } else {
            echo "❌ 音频上传失败<br>";
        }
    }
} else {
    $uploadedAudio['new_name'] = str_replace('../', 'Z:/', $_POST['audio_path']);
    echo "音频路径: ".$uploadedAudio['new_name'] . "<br>";
}

// ======================= 读取 Workflow =======================
$jsonData = file_get_contents("./js/sync1020.json");
$workflow = json_decode($jsonData, true);

if (!$workflow) {
    die("❌ Workflow 解析失败: " . json_last_error_msg());
}

// ======================= Prompt =======================
$NgPo = "bright tones, overexposed, static, blurred details, ugly, low quality, deformed";

$workflow['241']['inputs']['prompt'] = $_POST['prompt'] ?? "照片的人在说话";
$workflow['241']['inputs']['negative_prompt'] = ($_POST['negative_prompt'] ?? '') . $NgPo;

$workflow["284"]["inputs"]["image"] = $uploadedImages[0]['new_name'] ?? 'test.png';
$workflow["125"]["inputs"]["audio"] = $uploadedAudio['new_name'] ?? 'test.wav';

$workflow["131"]["inputs"]["filename_prefix"] = "dhznt/sync/{$id}_{$timestamp}";
$workflow["245"]["inputs"]["value"] = intval($_POST['width'] ?? 1920);
$workflow["246"]["inputs"]["value"] = intval($_POST['height'] ?? 1080);

// ======================= 调用 ComfyUI =======================
$url = "http://10.20.10.165:7721/prompt";

$data = ["prompt" => $workflow];

$httpCode = 0;
$response = null;

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data, JSON_UNESCAPED_UNICODE));

$response = curl_exec($ch);

if ($response === false) {
    die("❌ CURL 错误: " . curl_error($ch));
}

$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

// ======================= 调试输出（可关闭） =======================
echo "<pre style='position: absolute; top: 13vh; max-height: 70vh; overflow-y: auto; border: 1px solid #ccc; padding: 10px; background: #f9f9f9;'>";
echo "--- POST ---\n";
print_r($_POST);
echo "--- FILES ---\n";
print_r($_FILES);
echo "<br>HTTP 状态码: $httpCode<br>";

// 安全地显示上传的文件信息
if (!empty($uploadedImages) && isset($uploadedImages[0])) {
    echo "uploadedImages[0]['new_name']=" . $uploadedImages[0]['new_name'] . "<br>";
} else {
    echo "uploadedImages[0]['new_name']= (未上传图片)<br>";
}

if (!empty($uploadedAudio)) {
    echo "uploadedAudio['new_name']=" . $uploadedAudio['new_name'] . "<br>";
} else {
    echo "uploadedAudio['new_name']= (未上传音频)<br>";
}


if ($httpCode != 200) {
    die("❌ ComfyUI 提交失败: $response");
}

// ======================= 解析任务 ID =======================
$result = json_decode($response, true);
$taskId = $result['prompt_id'] ?? null;

if (!$taskId) {
    die("❌ 未获取任务 ID");
}

echo "✅ 任务提交成功，Task ID: $taskId<br>";

// ======================= 队列状态 =======================
$queueInfo = getComfyQueueSize("http://10.20.10.165:7721/");

if (!empty($queueInfo)) {
    echo "<div style='padding:10px;background:#f4f4f4'>";
    echo "<h4>当前队列</h4>";
    echo "运行中: {$queueInfo['running']}<br>";
    echo "等待中: {$queueInfo['pending']}<br>";
    echo "总数: {$queueInfo['total']}<br>";
    echo "</div>";
}

// ======================= 写入数据库 =======================
try {
    $pdid = date("YmdHis");
    $fileName = $_SESSION['username'] . $pdid;

    $orientation = ($_POST['width'] > $_POST['height']) ? 1 : (($_POST['width'] < $_POST['height']) ? 2 : 3);

    $sql = "INSERT INTO gen 
        (pdid, userid, file, workflow, type, Orientation, `2all`) 
        VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $pdid,
        $_SESSION['username'],
        $fileName,
        'sync',
        'mp4',
        $orientation,
        1
    ]);

    echo "✅ 数据库任务写入成功<br>";

} catch (Exception $e) {
    echo "❌ 数据库写入失败: " . $e->getMessage();
}

// ======================= 返回按钮 =======================
echo "<br><a href='04sync2.php'>🔙 返回上传页面</a>";
    //----------------------------------------更新实例次数---------------------------
    updateTimes($pdo, $_SESSION['instance'], 1);


echo "$response</pre>";?>


<div class="webmain">
    <!-- div class="banner">
        <div class="swiper-wrapper">
            <div class="swiper-slide"><a href="#"><img src="assets/img/slider/01.jpg"></a></div>
            <div class="swiper-slide"><a href="#"><img src="assets/img/slider/02.jpg"></a></div>
            <div class="swiper-slide"><a href="#"><img src="assets/img/slider/03.jpg"></a></div>
        </div>
        <div class="pagination"></div>
    </div>
</div>
<!-- 全屏半透明黑色覆盖层，包含loading-bar -->
<div style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0, 0, 0, 0.7); display: none; z-index: 9999;">
    <div style="position: absolute; bottom: 10vh; width: 80%; max-width: 600px; text-align: center; left: 50%; transform: translateX(-50%);">
        <div style="color: white; font-size: 24px; margin-bottom: 20px;">
            内容预计5分钟内生成，请在
            <a style="color: #fff;font-size:30px;" href='90asset_pic.php'>数字资产</a>中查看。
           
        </div>
        <div class="loading-bar" style="width: 100%; height: 20px; background-color: rgba(255, 255, 255, 0.2); border-radius: 10px; overflow: hidden;">
            <div class="fill" style="width: 0%; height: 100%; background-color: #4CAF50; transition: width 0.3s ease;"></div>
        </div>
         <div style="color: white; font-size: 24px; margin-bottom: 20px;">
              <a style="color: #fff;font-size:30px;" href='index.php'>返回首页</a>
        </div>
    </div>
</div>

<?php
include("footer.php");
?>
