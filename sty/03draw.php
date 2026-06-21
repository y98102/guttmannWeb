<?php
include("auth.php");  // 必须设置$_SESSION['username'] 
include("../php/open172db.php"); //打开数据库
include("./functions.php"); //队列查询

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
$width = $_POST["width"] ?? 1024; //分辨率宽度
$height = $_POST["height"] ?? 768;//高度分辨率
//$batch_size = $_POST["batch_size"] ?? 1;//生成数量
$image_path = $_POST['image_path'] ?? "";//可选项，传递网站里面的图像链接
//固定参数
$uploadDir = 'D:\comfyui\input\\';
$timestamp = date('YmdHis');
$seed = $_POST["seed"] ?? random_int(100000, 999999);//种子，随机生成


    // 有上传文件的话，就保存上传文件
$uploadedImages = [];
    if (!empty($_FILES['face_images'])) {
        $files = is_array($_FILES['face_images']['name']) ? $_FILES['face_images']['name'] : [$_FILES['face_images']['name']];
        $fileNum=0;
        foreach ($files as $i => $originalName) {
            $tmpName = is_array($_FILES['face_images']['tmp_name']) ? $_FILES['face_images']['tmp_name'][$i] : $_FILES['face_images']['tmp_name'];
            if ($_FILES['face_images']['error'][$i] === UPLOAD_ERR_OK) {
                $fileExt = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
                $newFileName = $_SESSION['username'] . '_' . $timestamp . '_' . $fileNum . '.' . $fileExt;
                $targetFilePath = $uploadDir . $newFileName;
                $image_path = "Z:\input\\".$newFileName;
                if (move_uploaded_file($tmpName, $targetFilePath)) {
                    $uploadedImages[] = $newFileName;
                }
                $fileNum++;
            }
        }
    }



include("header03.php"); 

?>

<!-- ----------------状态监控,把下面"status-monitor" style="display: none;-------------------------------->
<div id="status-monitor" style="display: block;">

    <p id="message">图像正在生成中，您无需在页面等待，稍后可在结果区查看。&gt;</p>
    
    <!-- 打印传递过来的内容 -->
    <div style="margin:20px 0;padding:15px;background-color:#f9f9f9;border:1px solid #ddd;border-radius:5px;">
        <h3 style="color:#333;">传递的表单数据：</h3>
        <pre style="background-color:#fff;padding:10px;border:1px solid #eee;max-height:400px;overflow:scroll;">
        <?php
            echo "POST数据：\n";
            print_r($_POST);
            
            echo "\n\nFILES数据（上传的文件）：\n";
            if (!empty($_FILES)) {
                
                print_r($uploadedImages);
            } else {
                echo "无上传文件";
            }
        ?>
        </pre>
        <input type="text" id="okornot" value="">
</div>  
<br>
<a href="javascript:history.back()">返回上一页</a>
</div>

<div class="webmain" style="display: none;">
    <div class="banner">
        <div class="swiper-wrapper">
            <div class="swiper-slide"><a href="#"><img src="images/1.jpg"></a></div>
            <div class="swiper-slide"><a href="#"><img src="images/2.jpg"></a></div>
            <div class="swiper-slide"><a href="#"><img src="images/3.jpg"></a></div>
        </div>
        <div class="pagination"></div>
    </div>
</div>
<!-- 全屏半透明黑色覆盖层，包含loading-bar ，display: flex或none-->
<div style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0, 0, 0, 0.7); display: none; z-index: 9999;">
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

generateImage(
  "03ti2i.php",
  <?php echo json_encode($promptText, JSON_UNESCAPED_UNICODE); ?>,
  <?php echo json_encode($negative_prompt, JSON_UNESCAPED_UNICODE); ?>,
  <?php echo json_encode($width); ?>,
  <?php echo json_encode($height); ?>
);


//------------------------ 调用生成图片接口 */
async function generateImage(url, promptText, negativeText, width, height) {
    const div = document.getElementById("state");
    div.innerHTML = "<h2>正在生成图像...</h2>";

    try {
        let formData = new FormData();
        formData.append("prompt", promptText);
        formData.append("negative_prompt", negativeText);
        formData.append("width", width || 1024);
        formData.append("height", height || 768);
                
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
</script>





