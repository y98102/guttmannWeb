<?php
include('auth.php');
$id=$_SESSION['username'];
include("../dhznt/functions.php"); 
include("../php/open172db.php");
include("sqls.php");
// 设置上传目录
$uploadDir = 'D:\comfyui\input\\';
$finalPath = [];
//--------------------------显示前端输入情况--------------------------
function show_post_params() {
    echo "总参数数量: " . count($_POST) . "<br><br>";

    // 特别检查 image_paths
    if (isset($_POST['image_paths'])) {
        echo "image_paths 是数组，元素数: " . count($_POST['image_paths']) . "<br>";
        foreach ($_POST['image_paths'] as $i => $v) {
            echo "  [" . $i . "]: " . htmlspecialchars($v) . "<br>";
        }
        echo "<br>";
    }

    foreach ($_POST as $key => $value) {
        if ($key === 'image_paths') continue; // 已经处理过
        echo htmlspecialchars($key) . ": ";
        if (is_array($value)) {
            echo "(数组, " . count($value) . " 个元素)<br>";
            foreach ($value as $i => $v) {
                echo "  [" . $i . "]: " . htmlspecialchars($v) . "<br>";
            }
        } else {
            echo htmlspecialchars($value) . "<br>";
        }
    }

    
    // 显示上传的file信息
    if (!empty($_FILES)) {   
    
        if (isset($_FILES['face_image'])) {
            echo "<h4>上传文件详细信息:</h4>";
            $file = $_FILES['face_image'];
                if (is_array($file['name'])) {
                    for ($i = 0; $i < count($file['name']); $i++) {
                        echo "<strong>文件 [" . $i . "]:</strong><br>";
                        echo "  名称 (name): " . htmlspecialchars($file['name'][$i]) . "<br>";
                        echo "  类型 (type): " . htmlspecialchars($file['type'][$i]) . "<br>";
                        echo "  大小 (size): " . $file['size'][$i] . " bytes<br>";
                        echo "  临时路径 (tmp_name): " . htmlspecialchars($file['tmp_name'][$i]) . "<br>";
                        echo "  错误码 (error): " . $file['error'][$i] . " - ";

                    }
                } else {
                    echo "<div style='margin: 10px 0; padding: 10px; background: #f5f5f5; border-radius: 5px;'>";
                    echo "  名称 (name): " . htmlspecialchars($file['name']) . "<br>";
                    echo "  类型 (type): " . htmlspecialchars($file['type']) . "<br>";
                    echo "  大小 (size): " . $file['size'] . " bytes<br>";
                    echo "  临时路径 (tmp_name): " . htmlspecialchars($file['tmp_name']) . "<br>";
                    echo "  错误码 (error): " . $file['error'] . "<br>";
                    echo "</div>";
                }
        }
    } else {
        echo "<p style='color: #999;'>没有接收到 FILES 数据</p>";
    }
}

//--------------------------image_paths处理--------------------------
function process_image_paths($uploadDir) {
    echo "<br><br>开始上传数据<br>";
    $ii=0;

    
    if (isset($_POST['image_paths']) && is_array($_POST['image_paths'])) {
        foreach ($_POST['image_paths'] as $i => $v) {
                $parts = explode('/', $v);
                $filename = end($parts);            
            
            if (strpos($v, 'blob:') === 0) {
                // 处理 blob URL
                $_POST['image_paths'][$i] = $uploadDir . $filename;              
                //----------------------上传文件----------------------
                // 检查是否有对应的文件上传
                if (!isset($_FILES['face_image']) || !isset($_FILES['face_image']['error'][$ii])) {
                    echo "文件 " . ($i + 1) . " 没有对应的文件上传数据<br>";
                    continue;
                }
                
                if ($_FILES['face_image']['error'][$ii] !== UPLOAD_ERR_OK) {
                    echo "文件 " . ($i + 1) . " 上传错误: " . $_FILES['face_image']['error'][$ii] . "<br>";
                    continue;
                }

                // 生成新文件名: username_yyyymmddHis_序号.jpg
                $timestamp = date('YmdHis');
                $username = $_SESSION['username'] ?? 'guest';
                $newFilename = $username . '_' . $timestamp . '_' . ($i + 1) . '.jpg';
                $targetPath = $uploadDir . $newFilename;

                // 移动上传的文件
                if (move_uploaded_file($_FILES['face_image']['tmp_name'][$ii], $targetPath)) {  
                    $targetPath = str_replace( 'D:\comfyui', 'Z:\\', $targetPath);
                    echo "文件 " . ($i + 1) . " 上传成功: " . htmlspecialchars($targetPath) . "<br>";
                } else {
                    echo "文件 " . ($i + 1) . " 移动失败<br>";
                }
                $ii++;
            } else {
                // 普通 URL 或路径                
                $targetPath = str_replace( '../', 'Z:\\', $_POST['image_paths'][$i]);
                $targetPath = str_replace( '/', '\\', $targetPath);
                
            }
            // 将处理后的路径写入全局数组，供其他子程序调用
            $GLOBALS['finalPath'][$i] = $targetPath;
             echo "  [" . $i . "]: " .  $GLOBALS['finalPath'][$i] . "<br>";
        }
    }
}

function gen($wf,$pic1,$pic2,$pic3){
header("Content-Type: application/json; charset=utf-8");
define("COMFYUI_API", "http://192.168.0.136:7720");
date_default_timezone_set("Asia/Shanghai");
$timestamp = date('YmdHis');

try {
    // 读取配置文件
    $workflow = json_decode(file_get_contents($wf), true);
    

    if ($workflow === null) {
        throw new Exception("无法读取或解析配置文件");
    }

    // 获取前端参数
    $promptText = $_POST["prompt"] ?? "一个中国女人，身穿旗袍，绣了一个换色的“美”字";
    $negative_prompt = $_POST["negative_prompt"] ?? "nsfw";
    $seed = $_POST["seed"] ?? random_int(100000, 999999);
    $width = intval($_POST["width"] ?? 1920);
    $height = intval($_POST["height"] ?? 1080);

    
    // 获取前端参数
    $promptText = $_POST["prompt"] ?? "一个中国女人，身穿旗袍，绣了一个换色的“美”字";
    $negative_prompt = "镜头切换".$_POST["negative_prompt"] ?? "nsfw";
    $seed = $_POST["seed"] ?? random_int(100000, 999999);
    $width = intval($_POST["width"] ?? 1024);
    $height = intval($_POST["height"] ?? 1024);

    if ($wf == "./js/ti2i2.json"){
        // 修改 T2I 配置的内容
        $workflow["3"]["inputs"]["seed"] = intval($seed);
        $workflow["6"]["inputs"]["text"] = $promptText;
        $workflow["7"]["inputs"]["text"] = $negative_prompt;
        $workflow["58"]["inputs"]["width"] = $width;
        $workflow["58"]["inputs"]["height"] = $height;
    }
    else{
          
    // 修改 2pics.json 配置的内容
    // 节点3: KSampler (采样器) - seed
    $workflow["3"]["inputs"]["seed"] = intval($seed);
    
    // 节点129: TextEncodeQwenImageEditPlus (正提示词编码器)
    $workflow["129"]["inputs"]["prompt"] = $promptText;
    
    // 节点108: CLIPTextEncode (负提示词编码器)
    $workflow["108"]["inputs"]["text"] = $negative_prompt;
    
    // 节点101: EmptyLatentImage (空潜在图像) - 宽高
    $workflow["101"]["inputs"]["width"] = $width;
    $workflow["101"]["inputs"]["height"] = $height;

    // 节点60: SaveImage (保存图像) - 文件名前缀
    $workflow["60"]["inputs"]["filename_prefix"] = "dhznt/pic/".$_SESSION['username'] . "_" . $timestamp;
    
    // 节点139: LoadImage (加载第一张图片)    
    $workflow["139"]["inputs"]["image"] = $pic1;
    
    
    // 节点140: LoadImage (加载第二张图片)    
    if ($wf <> "./js/1pic.json"){
        $workflow["140"]["inputs"]["image"] = $pic2;
    }
    
    if ($wf == "./js/3pics.json"){
     // 节点141: LoadImage (加载第三张图片)    
        $workflow["141"]["inputs"]["image"] = $pic3;
    }
}

    // === 异步提交任务 ===
    $ch = curl_init(COMFYUI_API . "/prompt");
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(["prompt" => $workflow]));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);   // 设置超时为30秒
    curl_setopt($ch, CURLOPT_NOSIGNAL, 1);
    $response = curl_exec($ch);
    
    if ($response === false) {
        throw new Exception("cURL 请求失败: " . curl_error($ch));
    }

    curl_close($ch);

    // 解析返回的响应
    $res = json_decode($response, true);
    $taskId = $res["prompt_id"] ?? uniqid("task_");

    // 返回 JSON 给前端
    echo json_encode([
        "status" => "ok",
        "taskId" => $taskId,
        "message" => "任务已提交",
        "username" => $_SESSION['username'],
        "filename" => $_SESSION['username'] . "_" . $timestamp . "_00001.png"
    ]);
    header("Location: interface_gened.php?taskId=" . $taskId);

} catch (Exception $e) {
    error_log("错误信息: " . $e->getMessage());  // 记录错误日志
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);
}

}

show_post_params();
process_image_paths($uploadDir);
switch (count($_POST['image_paths'])) {
    case '0':
        gen("./js/ti2i2.json","","","");
        break;
    case '1':
        gen("./js/1pic.json",$GLOBALS['finalPath'][0],"","");
        break;
    case '2':
        gen("./js/2pics.json",$GLOBALS['finalPath'][0],$GLOBALS['finalPath'][1],"");
        break;
    case '3':
        gen("./js/3pics.json",$GLOBALS['finalPath'][0],$GLOBALS['finalPath'][1],$GLOBALS['finalPath'][2]);
        break;
    default:
        echo "无效的模式";
        break;
}




?>