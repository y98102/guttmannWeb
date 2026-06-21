<?php
@session_start();

include("header.php");
$timestamp = date('YmdHis');
// ComfyUI API 地址 (修改为你的服务器实际地址)
$comfy_api = "http://127.0.0.1:8188/prompt";  

// 获取表单数据
$text   = $_POST['text'] ?? "测试文本";
$voice  = "D:/comfyui/output/audio/TimbreModel/".$_POST['voice'] ?? "D:/comfyui/output/audio/TimbreModel/新闻女声.WAV";
$speed  = $_POST['speed'] ?? "moderate";
$pitch  = $_POST['pitch'] ?? "moderate";
$uploadDir = 'D:\\comfyui\\output\\input\\';

// 显示调试信息区域
 echo '<div style="display:none;top:20vh; background-color: #f0f0f0; padding: 10px; margin: 10px 0; border: 1px solid #ddd;">';

// 确保上传目录存在
if (!is_dir($uploadDir)) {
    if (!mkdir($uploadDir, 0777, true)) {
        die('无法创建上传目录: ' . $uploadDir);
    }
}

// 处理上传的音色文件
$uploadedAudio = null;
if (isset($_FILES['voice-upload-input']) && $_FILES['voice-upload-input']['error'] === UPLOAD_ERR_OK) {
    $originalName = basename($_FILES['voice-upload-input']['name']);
    echo '接收到文件: ' . $originalName . '<br>';
    
    // 获取文件扩展名
    $fileExt = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
    
    // 生成唯一ID
    $id = uniqid();
    // 生成新的文件名: $id.yyyymmddhis
    $newFileName = $id . '.' . $timestamp . '.' . $fileExt;
    $targetFilePath = $uploadDir . $newFileName;
    echo '目标保存路径: ' . $targetFilePath . '<br>';
    
    // 获取临时文件路径
    $tmpName = $_FILES['voice-upload-input']['tmp_name'];
    
    // 移动上传文件
    if (move_uploaded_file($tmpName, $targetFilePath)) {
        $uploadedAudio = array(
            'original_name' => $originalName,
            'new_name' => $newFileName,
            'file_path' => $targetFilePath,
            'size' => $_FILES['voice-upload-input']['size'],
            'type' => $_FILES['voice-upload-input']['type'],
            'status' => 'success'
        );
        // 更新voice变量，使用上传的文件
        $voice = $targetFilePath;
        echo '音频上传成功，路径: ' . $targetFilePath . '<br>';
        echo '文件大小: ' . $_FILES['voice-upload-input']['size'] . ' 字节<br>';
        echo '文件类型: ' . $_FILES['voice-upload-input']['type'] . '<br>';
    } else {
        $uploadedAudio = array(
            'original_name' => $originalName,
            'status' => 'error',
            'error' => '移动文件失败: ' . (error_get_last() ? error_get_last()['message'] : '未知错误')
        );
        echo '音频上传失败: ' . $originalName . '<br>';
        // 检查目录权限
        if (!is_writable($uploadDir)) {
            echo '错误：上传目录没有写入权限: ' . $uploadDir . '<br>';
        }
    }
} else if (isset($_FILES['voice-upload-input'])) {
    // 文件存在但有错误
    echo '文件上传错误，错误代码: ' . $_FILES['voice-upload-input']['error'] . '<br>';
    echo '错误描述: ' . getUploadErrorDescription($_FILES['voice-upload-input']['error']) . '<br>';
} else {
    echo '没有检测到文件上传，使用默认音色<br>';
}

// 调试信息结束
 echo '</div>';

// 处理voice_name
$voice_name = explode('.', basename($voice));
$filename_prefix = $_SESSION['username'] . "_" . $voice_name[0] . "_" . $timestamp;

// -------- 组装 TTS 工作流 JSON --------
// 读取模板
$template = file_get_contents("../dhznt/js/tts1.json");
if(!$template){
    die("加载工作流模板失败！");
}
$workflow = json_decode($template, true);

// 修改输入节点
foreach ($workflow as $nodeId => &$node) {
    switch ($nodeId) {
        case 10: 
            $node["inputs"]["audio"] = $voice;
            break;

        case 11:               
            $node["inputs"]["text"] = $text;  
            $node["inputs"]["pitch"] = $pitch;
            $node["inputs"]["speed"] = $speed;                                 
            break;

        case 18: // KSampler 低噪声
            $node["inputs"]["filename_prefix"] = "dhznt/audio/".$filename_prefix;
            break;
    }
}
unset($node);

// -------- 发送到ComfyUI --------
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $comfy_api);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
    "prompt" => $workflow
]));
$response = curl_exec($ch);
curl_close($ch);

if(!$response){
    die("调用ComfyUI失败！");
}

$result = json_decode($response, true);

$save_path="D:/comfyui/output/dhznt/audio/".$filename_prefix."_00001_.mp3";
// 等待文件生成（简单轮询）
$wait = 0;
while(!file_exists('../output/'.$filename_prefix.'_00001_.mp3') && $wait < 10){
    sleep(1);
    $wait++;
}

// 上传错误描述函数
function getUploadErrorDescription($errorCode) {
    $errors = array(
        UPLOAD_ERR_OK => "没有错误发生，文件上传成功。",
        UPLOAD_ERR_INI_SIZE => "上传的文件超过了 php.ini 中 upload_max_filesize 选项限制的值。",
        UPLOAD_ERR_FORM_SIZE => "上传文件的大小超过了 HTML 表单中 MAX_FILE_SIZE 选项指定的值。",
        UPLOAD_ERR_PARTIAL => "文件只有部分被上传。",
        UPLOAD_ERR_NO_FILE => "没有文件被上传。",
        UPLOAD_ERR_NO_TMP_DIR => "找不到临时文件夹。",
        UPLOAD_ERR_CANT_WRITE => "文件写入失败。",
        UPLOAD_ERR_EXTENSION => "PHP 扩展停止了文件上传。"
    );
    return isset($errors[$errorCode]) ? $errors[$errorCode] : "未知的上传错误: $errorCode";
}
?>
<div class="webmain" style="display: block;">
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
<div style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0, 0, 0, 0.7); display: block; z-index: 9999;">
    <div style="position: absolute; bottom: 10vh; width: 80%; max-width: 600px; text-align: center; left: 50%; transform: translateX(-50%);">
        <div style="color: white; font-size: 24px; margin-bottom: 20px;">
            内容预计10分钟内生成，请在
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
