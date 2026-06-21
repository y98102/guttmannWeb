<?php
// 获取前端参数
$username = $_SESSION['username'] ?? "zyy";
$promptText = $_POST["prompt"] ?? "a chinese girl,front view,very beautiful, simling looking at viewer";
$negative_prompt = $_POST["negative_prompt"] ?? "";
$width = $_POST["width"] ?? 1024; //分辨率宽度
$height = $_POST["height"] ?? 768;//高度分辨率
//$batch_size = $_POST["batch_size"] ?? 1;//生成数量
$image_path = $_POST['image_path'] ?? "";//可选项，传递网站里面的图像链接
//固定参数
$timestamp = date('YmdHis');
$seed = $_POST["seed"] ?? random_int(100000, 999999);//种子，随机生成
?>
<html>
    <head>
        <title>生成图像</title>
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    </head>
    <body>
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
                <div id="state">state</div>
            </div>
            <br>
            <a href="javascript:history.back()">返回上一页</a>
        </div>
  
    </body>
</html>

<script>
    // 确保在这里调用生成图像
    generateImage(
        "http://36.212.27.127:7710/interface/ti2i.php",
        <?php echo json_encode($promptText, JSON_UNESCAPED_UNICODE); ?>,
        <?php echo json_encode($negative_prompt, JSON_UNESCAPED_UNICODE); ?>,
        <?php echo json_encode($width); ?>,
        <?php echo json_encode($height); ?>,
        <?php echo json_encode($username); ?>  // 传递用户名
    );

    //------------------------ 调用生成图片接口 */
    async function generateImage(url, promptText, negativeText, width, height, username) {
        const div = document.getElementById("state");
        div.innerHTML = "<h2>正在生成图像...</h2>";

        try {
            let formData = new FormData();
            formData.append("prompt", promptText);
            formData.append("negative_prompt", negativeText);
            formData.append("width", width);
            formData.append("height", height);
            formData.append("username", username); // 确保username参数正确传递
            
            $.ajax({
                url: url,
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                success: function(res) {
                    console.log(res);  // 查看返回的数据
                    try {
                        var data = typeof res === "string" ? JSON.parse(res) : res;
                        console.log(data);  // 输出到控制台以便检查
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
                    div.innerHTML = "❌ 调用生成接口失败: " + error;  // 修复 data 未定义的问题
                }
            });

        } catch (err) {
            console.error("调用生成接口失败:", err);
            div.innerHTML = "❌ 调用生成接口失败: " + err.message;  // 修复 data 未定义的问题
        }
    }
</script>
