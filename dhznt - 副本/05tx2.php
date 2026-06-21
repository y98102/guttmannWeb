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
<div style="display:block;"><!----------------------看运行数据调整这里---------------->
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

$uploadedImages[0]['new_name']=str_replace("../comfyui/","Z:/",$uploadedImages[0]['new_name']);

echo "输出图片路径：".$uploadedImages[0]['new_name']."<br>";  

//生成视频
$jsonData = file_get_contents("./js/camara_mov_pic.json");

$workflow = json_decode($jsonData, true);

if ($workflow === null) {
    die("❌ 读取 sync.json 失败: " . json_last_error_msg());
}
$NgPo="bright tones, overexposed, static, blurred details, subtitles, 
style, works, paintings, images, static, overall gray, worst quality, low quality, 
JPEG compression residue, ugly, incomplete, extra fingers, poorly drawn hands, 
poorly drawn faces, deformed, disfigured, misshapen limbs, fused fingers, still picture, 
messy background, three legs, many people in the background, walking backwards";

$workflow['11']['inputs']['prompt'] = $_POST['camera_movement'].", ".$_POST['prompt']??"镜头拉远";
//$workflow['241']['inputs']['negative_prompt'] = $_POST['negative_prompt'].$NgPo;
$workflow["84"]["inputs"]["image"] = $uploadedImages[0]['new_name']??'i2v.png';
$workflow["85"]["inputs"]["filename_prefix"] = "dhznt/pic/".$_SESSION['username'] . "_" . $timestamp;



// API 地址
$url = "http://192.168.0.136:7720/prompt";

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
$queueInfo = getComfyQueueSize("http://10.20.10.165:7721");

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
// 添加返回按钮
header("Location: interface_gened.php");
exit;
?>

