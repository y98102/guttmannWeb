<?php
include("auth.php");  // 启动会话
include("../php/open172db.php");
include("../dhznt/functions.php");

// 首先检查HTTP_REFERER是否存在，然后检查是否包含01ti2i.php
$referer = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : '';
/*
if (empty($referer) || strpos($referer, '01ti2i.php') === false) {
    header("Location: 01ti2i.php");
    exit;
}
*/

// 获取前端参数
$promptText = $_POST["prompt"] ?? "a chinese girl,front view,very beautiful, simling looking at viewer";
$negative_prompt = $_POST["negative_prompt"] ?? "";
$seed = $_POST["seed"] ?? random_int(100000, 999999);
$steps = $_POST["steps"] ?? 20;
$width = $_POST["width"] ?? 1024;
$height = $_POST["height"] ?? 768;
$lora = $_POST["lora"] ?? "亚洲人像风格.safetensors";
$batch_size = $_POST["batch_size"] ?? 1;
$uploadDir = 'D:\comfyui\input\\';
$timestamp = date('YmdHis');
$image_path = $_POST['image_path'] ?? "";

    // 处理文件上传
$uploadedImages = [];
    if (!empty($_FILES['face_images'])) {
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
//-----------------状态监控,把下面"status-monitor" style="display: none;--------------------------------
echo '<style>
#translate-result {

  position: fixed;
  top: 18vh;
  bottom:5vh;
  right: 5vh;
  width: 50vh;
  height: 50vh;       /* ⚡ 最多占屏幕 60% 高度 */
  overflow-y: auto;       /* 内容过长可滚动 */
  background: #fff8dc;    /* 浅黄色 */
  border: 1px solid #f0e68c;
  border-radius: 8px;
  padding: 12px;
  font-size: 14px;
  line-height: 1.5;
  color: #333;
  box-shadow: 2px 2px 6px rgba(0,0,0,0.2);
  z-index: 9999;
  word-wrap: break-word;
  white-space: pre-wrap;

  /* 隐藏滚动条 */
  scrollbar-width: none;     /* Firefox */
  -ms-overflow-style: none;  /* IE/Edge */
}
#translate-result::-webkit-scrollbar {
  display: none;  /* Chrome/Safari */
}
</style>';


echo '<div id="status-monitor" style="display: none;">
    <div id="translate-result" 
        style=" margin-top:10px; background:#fff; border:1px solid #ccc; padding:10px;">
    </div>

    <p id="message">图像正在生成中，您无需在页面等待，稍后可在结果区查看。&gt;</p>
    
    <!-- 打印传递过来的内容 -->
    <div style="margin:20px 0;padding:15px;background-color:#f9f9f9;border:1px solid #ddd;border-radius:5px;">
        <h3 style="color:#333;">传递的表单数据：</h3>
        <pre style="background-color:#fff;padding:10px;border:1px solid #eee;max-height:400px;overflow:scroll;">
            ';
            echo "POST数据：\n";
            print_r($_POST);
            
            echo "\n\nFILES数据（上传的文件）：\n";
            if (!empty($_FILES)) {
                
                print_r($image_path);
            } else {
                echo "无上传文件";
            }
        echo '</pre>
        <input type="text" id="okornot" value="">
</div>  
<br>
<a href="javascript:history.back()">返回上一页</a>
</div>';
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
<div style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0, 0, 0, 0.7); display: flex; z-index: 9999;">
    <div style="position: absolute; bottom: 10vh; width: 80%; max-width: 600px; text-align: center; left: 50%; transform: translateX(-50%);">
        <div id="state" style="color: white; font-size: 24px; margin-bottom: 20px;">
            
        </div>
        <div class="loading-bar" style="width: 100%; height: 20px; background-color: rgba(255, 255, 255, 0.2); border-radius: 10px; overflow: hidden;">
            <div class="fill" style="width: 0%; height: 100%; background-color: #4CAF50; transition: width 0.3s ease;"></div>
        </div>
         <div id="back_index" style="color: white; font-size: 24px; margin-bottom: 20px;">
         
        </div>
    </div>
</div>

<?php
include("footer.php");
?>
  
</body>
</html>
<script>
//------------------------ 调用生成图片接口 */
async function generateImage(url, promptText, negativeText, steps, width, height, lora, batch_size, image_path) {
    const div = document.getElementById("state");
    div.innerHTML = "<h2>正在生成图像...</h2>";

    try {
        let formData = new FormData();
        formData.append("prompt", promptText);
        formData.append("negative_prompt", negativeText);
        formData.append("steps", steps || 20);
        formData.append("width", width || 1024);
        formData.append("height", height || 768);
        formData.append("lora", lora || "亚洲人像风格.safetensors");
        formData.append("batch_size", batch_size || 1);
        formData.append("image_path", image_path);
        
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
                        /*div.innerHTML += `
                          ✅ 任务已提交<br>
                          任务ID: ${data.taskId}<br>
                          用户: ${data.username}
                          图片路径: ${data.filename}
                        `;*/
                        div.innerHTML += `
                          内容预计5分钟内生成，请稍后在<a style="color: #fff;font-size:30px;" href='90asset_pic.php'>数字资产</a>中查看。
                        `;
                        $("#back_index").html(`<a style="color: #fff;font-size:30px;" href='index.php'>返回首页</a>`);
                    } else {
                        div.innerHTML = "❌ 任务提交失败: " + (data.message || "未知错误");
                        $("#back_index").html(`<a style="color: #fff;font-size:30px;" href='index.php'>返回首页</a>`);
                    }

                    $("#result").text(JSON.stringify(data, null, 4));
                } catch (err) {
                    $("#result").text("返回数据格式错误:\n" + res);
                    div.innerHTML = "❌ 解析返回失败";
                }
            },
            error: function(xhr, status, error) {
                $("#result").text("请求出错: " + error);
                div.innerHTML = "❌ 调用生成接口失败";
            }
        });

    } catch (err) {
        console.error("调用生成接口失败:", err);
        div.innerHTML = "❌ 调用生成接口失败";
    }
}

 function hasNonEnglish(str){
    return /[^\x00-\x7F]/.test(str);
  }


(async function() {
  let promptText  = <?php echo json_encode($_POST["prompt"] ?? ""); ?>;
  let negativeText = <?php echo json_encode($_POST["negative_prompt"] ?? ""); ?>;
  let steps  = <?php echo json_encode($_POST["steps"] ?? 20); ?>;
  let width  = <?php echo json_encode($_POST["width"] ?? 1024); ?>;
  let height = <?php echo json_encode($_POST["height"] ?? 768); ?>;
  let lora   = <?php echo json_encode($_POST["lora"] ?? "亚洲人像风格.safetensors"); ?>;
  let batch_size = <?php echo json_encode($_POST["batch_size"] ?? 1); ?>;
  let image_path = <?php echo json_encode($image_path ?? ""); ?>;

 
  let result = "【Prompt 检测结果】\n";
  result += "Prompt: " + (promptText || "(空)") + "\n";
  result += "Negative Prompt: " + (negativeText || "(空)") + "\n";

  // 定义在外层，方便 setInterval 访问
  let newPrompt = promptText;
  let newNegative = negativeText;
  const div = document.getElementById("state");

  if (!hasNonEnglish(promptText) && !hasNonEnglish(negativeText)) {
      result += "✅ 全英文\n";
      // 👉 全英文，直接调用生成
      if(!image_path){
        generateImage("01flux.php", promptText, negativeText, steps, width, height, lora, batch_size,image_path);
      }else{
        generateImage("01kontext.php", promptText, negativeText, steps, width, height, lora, batch_size,image_path);
      }

  } else {
      let positive = promptText || "";
      let negative = negativeText || "";
      result += "👉 含1非英文字符，尝试调用翻译接口\n";    

      div.innerHTML = "<h2>提示词优化中...</h2>";

      try {
        const response = await fetch("01ai_translate.php", {
          method: "POST",
          headers: {"Content-Type": "application/json"},
          body: JSON.stringify({positive, negative})
        });

        const data = await response.json();

        // 翻译完成 → 更新外层变量
        newPrompt = data.positive_en || promptText;
        newNegative = data.negative_en || negativeText;

        document.getElementById("okornot").value = "200";

        div.innerHTML += `
          优化完成，自动提交生成：<br>
          <b>正向提示词：</b> ${newPrompt}<br>
          <b>负向提示词：</b> ${newNegative}<br>
        `;

      if(!image_path){
    generateImage("01flux.php", newPrompt, newNegative, steps, width, height, lora, batch_size, image_path);
  }else{
    generateImage("01kontext.php", newPrompt, newNegative, steps, width, height, lora, batch_size, image_path);
  }

      } catch (err) {
        console.error(err);
        div.innerHTML = "❌ 调用翻译接口失败";
      }

      

  }

  // 输出检测结果到 <pre>
  const pre = document.querySelector("pre");
  if(pre){
      pre.textContent += "\n\n" + result;
  }
})();



</script>





