<?php
include('auth.php');
$id=$_SESSION['username'];
include("../dhznt/functions.php"); 
include("../php/open172db.php");
include("sqls.php");
// 设置上传目录
$uploadDir = 'D:\comfyui\input\\';

// 生成当前时间戳，格式为yyyymmddhis
$timestamp = date('YmdHis');
?>
<div style="display:none;"><!----------------------看运行数据调整这里---------------->
<?php
// 打印所有传来的POST和FILES信息
print_r('--- 所有POST数据 ---<br>');
print_r($_POST);
print_r('<br><br>--- 所有FILES数据 ---<br>');
print_r($_FILES);
print_r('<br><br>');

// 处理图片文件上传
$uploadedImages = array();
if (isset($_FILES['face_images'])) {
    if (is_array($_FILES['face_images']['name'])) {
        // 多个文件的情况
        for ($i = 0; $i < count($_FILES['face_images']['name']); $i++) {
            if ($_FILES['face_images']['error'][$i] === UPLOAD_ERR_OK) {
                $tmpName = $_FILES['face_images']['tmp_name'][$i];
                $originalName = basename($_FILES['face_images']['name'][$i]);
                // 获取文件扩展名
                $fileExt = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
                // 生成新的文件名: $id.yyyymmddhis
                $newFileName = $id . '.' . $timestamp . '.' . $fileExt;
                $targetFilePath = $uploadDir . $newFileName;
                
                // 移动上传文件
                if (move_uploaded_file($tmpName, $targetFilePath)) {
                    $uploadedImages[] = array(
                        'original_name' => $originalName,
                        'new_name' => $newFileName,
                        'file_path' => $targetFilePath,
                        'size' => $_FILES['face_images']['size'][$i],
                        'type' => $_FILES['face_images']['type'][$i],
                        'status' => 'success'
                    );
                    echo '图片上传成功: ' . $targetFilePath . '<br>';
                } else {
                    $uploadedImages[] = array(
                        'original_name' => $originalName,
                        'status' => 'error',
                        'error' => '移动文件失败'
                    );
                    echo '图片上传失败: ' . $originalName . '<br>';
                }
            }
        }
    } else {
        // 单个文件的情况
        if ($_FILES['face_images']['error'] === UPLOAD_ERR_OK) {
            $tmpName = $_FILES['face_images']['tmp_name'];
            $originalName = basename($_FILES['face_images']['name']);
            // 获取文件扩展名
            $fileExt = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
            // 生成新的文件名: $id.yyyymmddhis
            $newFileName = $id . '.' . $timestamp . '.' . $fileExt;
            $targetFilePath = $uploadDir . $newFileName;
            
            // 移动上传文件
            if (move_uploaded_file($tmpName, $targetFilePath)) {
                $uploadedImages[] = array(
                    'original_name' => $originalName,
                    'new_name' => $newFileName,
                    'file_path' => $targetFilePath,
                    'size' => $_FILES['face_images']['size'],
                    'type' => $_FILES['face_images']['type'],
                    'status' => 'success'
                );
                echo '图片上传成功: ' . $targetFilePath . '<br>';
            } else {
                $uploadedImages[] = array(
                    'original_name' => $originalName,
                    'status' => 'error',
                    'error' => '移动文件失败'
                );
                echo '图片上传失败: ' . $originalName . '<br>';
            }
        }
    }
}

// 处理音频文件上传
$uploadedAudio = null;
if (isset($_FILES['audio_file']) && $_FILES['audio_file']['error'] === UPLOAD_ERR_OK) {
    $tmpName = $_FILES['audio_file']['tmp_name'];
    $originalName = basename($_FILES['audio_file']['name']);
    // 获取文件扩展名
    $fileExt = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
    // 生成新的文件名: $id.yyyymmddhis
    $newFileName = $id . '.' . $timestamp . '.' . $fileExt;
    $targetFilePath = $uploadDir . $newFileName;
    
    // 移动上传文件
    if (move_uploaded_file($tmpName, $targetFilePath)) {
        $uploadedAudio = array(
            'original_name' => $originalName,
            'new_name' => $newFileName,
            'file_path' => $targetFilePath,
            'size' => $_FILES['audio_file']['size'],
            'type' => $_FILES['audio_file']['type'],
            'status' => 'success'
        );
        echo '音频上传成功，路径: ' . $targetFilePath . '<br>';
        $uploadedAudio['file_path']=str_replace("../input/audio/","Z:/input",$uploadedAudio['file_path']);
        $uploadedAudio['file_path']=str_replace("D:\\comfyui\\input\\","Z:/input/",$uploadedAudio['file_path']);

    } else {
        $uploadedAudio = array(
            'original_name' => $originalName,
            'status' => 'error',
            'error' => '移动文件失败'
        );
        echo '音频上传失败: ' . $originalName . '<br>';
    }
}

// 打印上传结果的总结
print_r('<br><br>--- 上传结果总结 ---<br>');

// 打印图片上传结果，如果没有上传图片，就取传入的图片路径
if (empty($uploadedImages)) {
    echo "传入图片路径：".$_POST['image_path']."<br>";
    $uploadedImages[0]['new_name']=str_replace("../input/","Z:/input/",$_POST['image_path']);
} else {
    echo '上传的图片:<br>';
    foreach ($uploadedImages as $index => $image) {
        echo '图片 ' . ($index + 1) . ': ' . $image['original_name'] . ' -> ' . $image['new_name'] . ' - ' . $image['status'];
        if (isset($image['file_path'])) {
            echo ' - 路径: ' . $image['file_path'];
        }
        echo '<br>';
    }    
}

// 打印音频上传结果
if ($uploadedAudio !== null) {
    echo '上传的音频: ' . $uploadedAudio['original_name'] . ' -> ' . $uploadedAudio['new_name'] . ' - ' . $uploadedAudio['status'];
    
    if (isset($uploadedAudio['file_path'])) {
        echo ' - 路径: ' . $uploadedAudio['file_path'];
    }
    echo '<br>';
} else {
    echo '未上传任何音频<br>';
}

$uploadedImages[0]['new_name']=str_replace("../comfyui/","Z:/",$uploadedImages[0]['new_name']);

/*为后续配音提供音频路径
if ($uploadedAudio == null) {
    $uploadedAudio['file_path']=str_replace("../output/","Z:/output/",$_POST['audio_path']);
}
echo "<br>输出音频路径：".$uploadedAudio['file_path']."<br>";  
echo "输出图片路径：".$uploadedImages[0]['new_name']."<br>";  
*/
//生成视频
$workflow = json_decode(file_get_contents("./js/singleFrame.json"), true);

if ($workflow === null) {
    die("❌ 读取 json文件 失败: " . json_last_error_msg());
}
$NgPo="bright tones, overexposed, static, blurred details, subtitles, 
style, works, paintings, images, static, overall gray, worst quality, low quality, 
JPEG compression residue, ugly, incomplete, extra fingers, poorly drawn hands, 
poorly drawn faces, deformed, disfigured, misshapen limbs, fused fingers, still picture, 
messy background, three legs, many people in the background, walking backwards";
$seed = random_int(100, 999999999);
echo '$workflow[52]["inputs"]["image"] = ' . $uploadedImages[0]['new_name'] . '<br>';

// === 按节点编号修改 ===
    foreach ($workflow as $nodeId => &$node) {
        switch ($nodeId) {
            case 6: // 正向提示词
                $node["inputs"]["text"] = $_POST["prompt"];
                break;

            case 7: // 负向提示词                
                    $node["inputs"]["text"] = $_POST["negative_prompt"] ?? $NgPo;
                 break;

            case 57: // KSampler 高噪声
            case 58: // KSampler 低噪声
                $node["inputs"]["noise_seed"] = intval($seed);
                if (isset($_POST["steps"])) {
                    $node["inputs"]["steps"] = intval($_POST["steps"]);
                }
                break;

            case 50: // WanImageToVideo
                $node["inputs"]["width"]  = intval($_POST["width"] ?? 1280);
                $node["inputs"]["height"] = intval($_POST["height"] ?? 720);
                $node["inputs"]["length"] = intval($_POST["total_frame"] ?? 24);                
            case 52: // LoadImage
                $node["inputs"]["image"] = $uploadedImages[0]['new_name']; // 更新 LoadImage 节点                
                break;
            case 63: // 输出视频 见到请测试删除看是否有问题
            case 82:
                $node["inputs"]["filename_prefix"] = "./sty/video/".$_SESSION['username'] . "_" . $timestamp;
                break;
        }
    }
    unset($node);


// API 地址
$url = "http://192.168.0.241:7720/prompt";

// 打包提交
$data = [
    "prompt" => $workflow
];

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data, JSON_UNESCAPED_UNICODE));

// 执行 cURL 请求
$response = curl_exec($ch);

// 获取 HTTP 状态码
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

// 检查是否有 cURL 错误
if (curl_errno($ch)) {
    echo "❌ CURL 错误: " . curl_error($ch);
} else {
    echo "HTTP 状态码: " . $httpCode . "\n";
    echo "返回内容: " . $response . "\n";
}

// 关闭 cURL 会话
curl_close($ch);

// 处理 HTTP 状态码
if ($httpCode != 200) {
    echo "<p style='color:red;'>图像生成任务提交失败<>200，HTTP状态码：" . $httpCode . "</p>";
    echo "<p style='color:red;'>错误信息：" . htmlspecialchars($response) . "</p>";
} else {
    //----------------------------------------更新实例次数---------------------------
    updateTimes($pdo, $_SESSION['instance'], 1);
}


// 获取队列信息
$queueInfo = getComfyQueueSize("http://36.133.109.183:7721");

/* 显示任务提交信息和队列状态
if (!empty($taskId)) {
    echo "<p>图像生成任务已成功提交！任务ID: " . htmlspecialchars($taskId) . "</p>";
} else {
    echo "<p style='color:red;'>图像生成任务提交失败，请重试。</p>";
}

*/

// 显示任务信息
if (!empty($filenamePrefix)) {
    echo "<p>您可以稍后在<a href='90asset.php'>作品页面</a>中查看 <strong>" . htmlspecialchars($filenamePrefix) . "</strong> 查找您的图片。</p>";
}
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

//录入任务数据

$sql = "INSERT INTO gen (pdid, userid, file, workflow, type, Orientation, 2all) VALUES (?, ?, ?, ?, ?, ?, ?)";


if ($stmt = $pdo->prepare($sql)) {
    // 替换 mysqli 风格的 bind_param() 为 PDO 风格的 execute() 方法，直接传递参数数组
    $stmt->execute([
        date("YmdHis"),
        $_SESSION['username'],
        $_SESSION['username'] . date("YmdHis"),
        'sync', 
        'mp4',
        // 根据宽高比设置Orientation值：横向=1，竖向=2，正方形=3
        $_POST['width'] > $_POST['height'] ? 1 : ($_POST['width'] < $_POST['height'] ? 2 : 3),

        '1'  // 2all 字段为1
    ]);
    
    // 对于 PDO 使用 closeCursor() 而不是 close()
    $stmt->closeCursor();
}

include("header.php");
?>
</div>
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
          flex-direction: column; justify-content: center; align-items: center;">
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

