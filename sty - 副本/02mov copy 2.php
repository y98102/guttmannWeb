<?php
include("auth.php");  // 启动会话
include("../php/open172db.php");
include("../dhznt/functions.php");
include("sqls.php");
// 首先检查HTTP_REFERER是否存在，然后检查是否包含01ti2i.php
$referer = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : '';
$promptText = $_POST["prompt"];
$negative_prompt = $_POST["negative_prompt"] ?? "";
$width = $_POST["width"];
$height = $_POST["height"];
$video_length = $_POST["video_length"] ?? 10;
$uploadDir = 'D:\comfyui\input\\';
$timestamp = date('YmdHis');
$image_path = str_replace("Z:\output\\", "../output//", $_POST['image_path'] ?? "");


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

include("header.php"); 
echo '<div style="display:none">';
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
<div class="webmain">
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
<div style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0, 0, 0, 0.7); display:flex; z-index: 9999;">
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

<script>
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
                        updateTimes('<?php echo $_SESSION['instance']; ?>', 1)
                    } else {
                        div.innerHTML = "❌ 任务提交失败: " + (data.message || "未知错误");
                    }

                    // ✅ 把返回结果追加到 <pre>
                    const pre = document.getElementById("debug-log");
                    if (pre) {
                        pre.textContent += "\n\n【02w22.php 返回数据】\n" + JSON.stringify(data, null, 4);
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
  let width  = <?php echo json_encode($_POST["width"] ?? 1024); ?>;
  let height = <?php echo json_encode($_POST["height"] ?? 768); ?>;
  let image_path = <?php echo json_encode($image_path ?? ""); ?>;
  let video_length = <?php echo json_encode($_POST["video_length"] ?? 10); ?>;
  
  generateImage("02w22.php", promptText, negativeText, width, height, image_path, video_length);

  // 输出检测结果到 <pre>
  const pre = document.getElementById("debug-log");
  if(pre){
      pre.textContent += "\n\n【Prompt 检测结果】\n";
      pre.textContent += "Prompt: " + (promptText || "(空)") + "\n";
      pre.textContent += "Negative Prompt: " + (negativeText || "(空)") + "\n";
  }
})();


        function updateTimes(instanceNo, times) {
            const formData = new FormData();
            formData.append('action', 'updateTimes');
            formData.append('instanceNo', instanceNo);
            formData.append('times', times);
            
            fetch('update_times.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                document.getElementById('result').innerHTML = 
                    data.status === 'success' 
                    ? '扣减成功: ' + data.message 
                    : '扣减失败: ' + data.message;
            })
            .catch(error => {
                document.getElementById('result').innerHTML = '请求失败: ' + error;
            });
        }
        
        document.getElementById('deduct-btn').addEventListener('click', function() {
            const instanceNo = '<?php echo $_SESSION['instance'] ?? ''; ?>';
            if (instanceNo) {
                updateTimes(instanceNo, 1);
            } else {
                document.getElementById('result').innerHTML = '未设置instance';
            }
        });
</script>
