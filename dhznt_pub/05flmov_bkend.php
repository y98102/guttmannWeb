<?php
session_start();
header("Content-Type: application/json; charset=utf-8");
include("../php/open172db.php");
include("sqls.php");

function show_post_params() {
    echo "总参数数量: " . count($_POST) . "\n\n";
    
    // 特别检查 image_paths
    if (isset($_POST['image_paths'])) {
        echo "image_paths 是数组，元素数: " . count($_POST['image_paths']) . "\n";
        foreach ($_POST['image_paths'] as $i => $v) {
            echo "  [" . $i . "]: " . htmlspecialchars($v) . "\n";
        }
        echo "\n";
    }

    foreach ($_POST as $key => $value) {
        if ($key === 'image_paths') continue; // 已经处理过
        echo htmlspecialchars($key) . ": ";
        if (is_array($value)) {
            echo "(数组, " . count($value) . " 个元素)\n";
            foreach ($value as $i => $v) {
                echo "  [" . $i . "]: " . htmlspecialchars($v) . "\n";
            }
        } else {
            echo htmlspecialchars($value) . "\n";
        }
    }

    //更新image_paths
    if (isset($_POST['image_paths'])) {
        foreach ($_POST['image_paths'] as $i => $v) {
            $v = str_replace( '../', 'Z:\\', $v);
            $v = str_replace( '/', '\\', $v);
            $_POST['image_paths'][$i] = $v;
            echo "  [" . $i . "]: " . $_POST['image_paths'][$i] . "\n";
        }
    }
}

function gen($pdo){
    define("COMFYUI_API", "http://10.20.10.165:7720");
    date_default_timezone_set("Asia/Shanghai");

    $timestamp = date('YmdHis');
    try {
        $workflow = json_decode(file_get_contents("./js/camara_mov_vid_ori.json"), true);

        // 获取前端参数
        $promptText       = $_POST["prompt"] ?? "";
        $negative_prompt  = $_POST["negative_prompt"] ?? "";
        $seed             = random_int(100, 999999999);
        $total_frame      = intval($_POST["total_frame"] ?? 160);
        $timestamp        = time();
       
        
        // 将参数写入 workflow
        $workflow["6"]["inputs"]["text"] = $promptText;
        $workflow["7"]["inputs"]["text"] = $negative_prompt;
        $workflow["57"]["inputs"]["noise_seed"] = $seed;
        $workflow["67"]["inputs"]["length"] = $total_frame*24+1;
        $workflow["62"]["inputs"]["image"] = $_POST['image_paths'][0];
        $workflow["71"]["inputs"]["image"] = $_POST['image_paths'][1];
        $workflow["75"]["inputs"]["filename_prefix"] = "./dhznt/video/".$_SESSION['username'] . "_" . $timestamp;
        

    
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
        //----------------------------------------更新实例次数---------------------------
        updateTimes($pdo, $_SESSION['instance'], 1);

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
                '1',
                '1'  // 2all 字段为1
            ]);
            
            // 对于 PDO 使用 closeCursor() 而不是 close()
            $stmt->closeCursor();
        }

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
gen($pdo);