<?php
//------------------里程碑-----------------
$username=$_POST['username'] ?? "zyy";
$promptText = $_POST["prompt"] ?? "女孩从屏幕下面拿起一台ipad玩起来";
$negative_prompt = $_POST["negative_prompt"] ?? "";
$width = $_POST["width"] ?? 1280;
$height = $_POST["height"] ?? 720;
$video_length = $_POST["video_length"] ?? 3;
$uploadDir = 'D:\comfyui\input\\';
$timestamp = date('YmdHis');
$image_path = str_replace("Z:\output\\zyy\\", "http://36.212.27.127:7710/comfyui/output/zyy/", $_POST['image_path']);
echo $image_path;
$uploadedImages = [];
if (!empty($_FILES['face_image']['name'])) {
    $file = $_FILES['face_image']['name'];
   
        echo $file . "<br>";
        $tmpName = $_FILES['face_image']['tmp_name'];
        if ($_FILES['face_image']['error'] === UPLOAD_ERR_OK) {
            $fileExt = strtolower(pathinfo($file, PATHINFO_EXTENSION));
            $newFileName = $username . '_' . $timestamp . '.' . $fileExt;
            $targetFilePath = $uploadDir . $newFileName;
            $image_path = "Z:\input\\".$newFileName;
            if (move_uploaded_file($tmpName, $targetFilePath)) {
                $uploadedImages[] = $newFileName;                
            }
        }
    
}

?>
<html>
    <head>
        <title>
            mov2
        </title>
        <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.4/dist/jquery.min.js"></script>

    </head>

    <body>
<?php
// 使用PHP echo输出所有HTML内容
echo '<p id="message">影片正在生成中，您无需在页面等待，稍后可在结果区查看。</p>';

echo '<div style="margin:20px 0;padding:15px;background-color:#f9f9f9;border:1px solid #ddd;border-radius:5px;">';
echo '    <h3 style="color:#333;">传递的表单数据：</h3>';
echo '    <pre id="debug-log" style="background-color:#fff;padding:10px;border:1px solid #eee;max-height:400px;overflow:scroll;">';

// 保留原有的PHP代码逻辑
echo "POST数据：\n";
print_r($_POST);

echo "\n\nFILES数据（上传的文件）：\n";
if (!empty($_FILES)) {                
    print_r($image_path);
} else {
    echo "无上传文件";
}

echo '    </pre>';
echo '</div>';

echo '<br>';
echo '<a href="javascript:history.back()">返回上一页</a>';
echo '</div>';
?>

<div id="status" style="margin:20px 0;padding:15px;background-color:#f9f9f9;border:1px solid #ddd;border-radius:5px;">
    <h3 style="color:#333;">任务状态：</h3>
    <pre id="task-status" style="background-color:#fff;padding:10px;border:1px solid #eee;max-height:400px;overflow:scroll;">
    </pre>
</div>

</body>
</html>

<script>
function startWS(clientId, promptId) {

    const ws = new WebSocket(
        "ws://127.0.0.1:8188/ws?clientId=" + encodeURIComponent(clientId)
    );

    const bar  = document.getElementById("bar");
    const text = document.getElementById("progress-text");

    ws.onmessage = (event) => {
        const msg = JSON.parse(event.data);

        // 只处理当前任务
        if (msg.prompt_id && msg.prompt_id !== promptId) return;

        // 🔥 实时 step 进度
        if (msg.type === "progress") {
            const percent = Math.round(
                (msg.data.value / msg.data.max) * 100
            );
            bar.style.width = percent + "%";
            text.innerText = `生成中 ${percent}% (${msg.data.value}/${msg.data.max})`;
        }

        // 当前执行节点
        if (msg.type === "executing") {
            if (msg.data.node === null) {
                bar.style.width = "100%";
                text.innerText = "✅ 生成完成";
                ws.close();
            }
        }
    };

    ws.onerror = () => {
        text.innerText = "❌ WebSocket 连接失败";
    };
}

//------------------------ 调用生成图片接口 */
async function generateImage(url, promptText, negativeText, width, height, image_path, video_length) {
    const div = document.getElementById("message");
    div.innerHTML = "<h2>正在生成图像...</h2>";

    try {
        let formData = new FormData();
        formData.append("prompt", promptText);
        formData.append("negative_prompt", negativeText);
        formData.append("width", width || 1280);
        formData.append("height", height || 720);
        formData.append("image_path", image_path);
        formData.append("video_length", video_length || 10);
        
        $.ajax({
            url: url,
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            success: function(res) {
                try {
                    var data = typeof res === "string" ? JSON.parse(res) : res;

                    if (data.status === "ok") {
                        div.innerHTML += `
                          ✅ 任务已提交<br>
                          任务ID: ${data.taskId}<br>
                          用户: ${data.username}<br>
                          图片路径: ${image_path}
                        `;

                    } else {
                        div.innerHTML = "❌ 任务提交失败: " + (data.message || "未知错误");
                    }

                    // ✅ 把返回结果追加到 <pre>
                    const pre = document.getElementById("debug-log");
                    if (pre) {
                        pre.textContent += "\n\n【mov2.php 返回数据】\n" + JSON.stringify(data, null, 4);
                    }

                } catch (err) {
                    const pre = document.getElementById("debug-log");
                    if (pre) {
                        pre.textContent += "\n\n返回数据格式错误:\n" + res;
                    }
                    div.innerHTML = "❌ 解析返回失败";
                }
            },
            error: function(xhr, status, error) {
                const pre = document.getElementById("debug-log");
                if (pre) {
                    pre.textContent += "\n\n请求出错: " + error;
                }
                div.innerHTML = "❌ 调用生成接口失败";
            }
        });

    } catch (err) {
        console.error("调用生成接口失败:", err);
        div.innerHTML = "❌ 调用生成接口失败";
    }
}

(async function() {
  let promptText  = <?php echo json_encode($_POST["prompt"] ?? ""); ?>;
  let negativeText = <?php echo json_encode($_POST["negative_prompt"] ?? ""); ?>;
  let width  = <?php echo json_encode($_POST["width"] ?? 1280); ?>;
  let height = <?php echo json_encode($_POST["height"] ?? 720); ?>;
  let image_path = <?php echo json_encode($image_path ?? ""); ?>;
  let video_length = <?php echo json_encode($_POST["video_length"] ?? 10); ?>;
  
  generateImage("./mov2.php", promptText, negativeText, width, height, image_path, video_length);

  // 输出检测结果到 <pre>
  const pre = document.getElementById("debug-log");
  if(pre){
      pre.textContent += "\n\n【Prompt 检测结果】\n";
      pre.textContent += "Prompt: " + (promptText || "(空)") + "\n";
      pre.textContent += "Negative Prompt: " + (negativeText || "(空)") + "\n";
  }
})();
</script>
