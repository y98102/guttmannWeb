<?php
include("auth.php");  // 启动会话
include("../php/open172db.php");
include("functions.php");

// 首先检查HTTP_REFERER是否存在，然后检查是否包含01ti2i.php
$referer = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : '';
// 记录实际的referer值用于调试
#ile_put_contents('referer_debug.txt', "Time: ".date('Y-m-d H:i:s')." | Referer: ".$referer.PHP_EOL, FILE_APPEND);

if (empty($referer) || strpos($referer, '01ti2i.php') === false) {
    header("Location: 01ti2i.php");
    exit;
}
include("header.php"); ?>
    <p>图像正在生成中，您无需在页面等待，稍后可在结果区查看。</p>
<?php 
define("COMFYUI_API", "http://10.20.10.165:7720");
date_default_timezone_set("Asia/Shanghai");

// 读取 ComfyUI 工作流
$workflow = json_decode(file_get_contents(__DIR__ . "/js/draw.json"), true);

// 获取前端参数
$promptText = $_POST["prompt"] ?? "a chinese girl,front view,very beautiful, simling looking at viewer";
$negative_prompt = $_POST["negative_prompt"] ?? "";
$seed       = $_POST["seed"] ?? random_int(100000, 999999);
$steps      = intval($_POST["steps"] ?? 20);
$width      = intval($_POST["width"] ?? 1024);
$height     = intval($_POST["height"] ?? 1024);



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
            $node["inputs"]["lora_name"] = $_POST["lora"] ?? "Flux_小红书真实风格｜日常照片｜极致逼真_V2.safetensors";
            break;
        /* 
        case "BatchSize":
            $node["inputs"]["batch_size"] = intval($_POST["batch_size"] ?? 1);
            break;     
            */       
        case "SaveImage":
            $node["inputs"]["filename_prefix"] = $_SESSION['username'] . date("YmdHis");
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

// 获取队列信息
$queueInfo = getComfyQueueSize("http://10.20.10.165:7720");

// 显示任务提交信息和队列状态
if (!empty($taskId)) {
    echo "<p>图像生成任务已成功提交！任务ID: " . htmlspecialchars($taskId) . "</p>";
} else {
    echo "<p style='color:red;'>图像生成任务提交失败，请重试。</p>";
}

// 显示队列信息
if ($queueInfo['total'] > 0) {
    echo "<div style='margin:20px 0;padding:10px;background-color:#f0f0f0;border-radius:5px;'>";
    echo "<h4>当前队列状态：</h4>";
    echo "<ul style='list-style-type:none;padding:0;'>";
    echo "<li>• 正在运行的任务：" . $queueInfo['running'] . " 个</li>";
    echo "<li>• 等待中的任务：" . $queueInfo['pending'] . " 个</li>";
    echo "<li>• 总队列任务数：" . $queueInfo['total'] . " 个</li>";
    echo "</ul>";
    echo "<p>您的任务将按照提交顺序处理，请耐心等待。</p>";
    echo "</div>";
} else {
    echo "<p>当前没有排队任务，您的任务将立即开始处理。</p>";
}

// 显示任务信息
if (!empty($filenamePrefix)) {
    echo "<p>您可以稍后在<a href='90asset.php'>作品页面</a>中查看 <strong>" . htmlspecialchars($filenamePrefix) . "</strong> 查找您的图片。</p>";
}

//录入任务数据


// 准备 SQL 插入语句
$sql = "INSERT INTO gen (pdid, userid, file, workflow, type, Orientation, 2all) VALUES (?, ?, ?, ?, ?, ?, ?)";


if ($stmt = $pdo->prepare($sql)) {
    // 替换 mysqli 风格的 bind_param() 为 PDO 风格的 execute() 方法，直接传递参数数组
    $stmt->execute([
        date("YmdHis"),
        $_SESSION['username'],
        $_SESSION['username'] . date("YmdHis"),
        'flux', 
        'mp4',
        // 根据宽高比设置Orientation值：横向=1，竖向=2，正方形=3
        $width > $height ? 1 : ($width < $height ? 2 : 3),
        '1'  // 2all 字段为1
    ]);
    
    // 对于 PDO 使用 closeCursor() 而不是 close()
    $stmt->closeCursor();
}

       
// 提供返回按钮
?>

<br>
<a href="javascript:history.back()">返回上一页</a>
<?php
include("footer.php");

?>
</body>
</html>
