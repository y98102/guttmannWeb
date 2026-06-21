<?php
// 引入 auth.php 文件，进行认证检查
include('auth.php');
include '../php/open172db.php';
$image_path = str_replace("../output/","Z:/comfyui/output",$_POST['pic']);
$image_path = str_replace("/","\\",$image_path);
?>

<html>
<head>
    <title>仿真广告数创生成服务</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="css/style1.css" rel="stylesheet" type="text/css" />
    <link href="../dhznt/css/form.css" rel="stylesheet" type="text/css" />
    <script type="text/javascript" src="js/jquery-1.10.1.min.js"></script>
    <script type="text/javascript" src="js/idangerous.swiper.min.js"></script>
    <script type="text/javascript">
      $(function(){
         new WOW().init();
         $(".imgbox").hover(function(){
            $(this).find("img").eq(0).addClass("scale-1x")
        },function(){
            $(this).find("img").eq(0).removeClass("scale-1x")
        })})
    </script>
</head>
<body>
    <div class="intopadv">   
        <div class="content" >
            标准版营销员实例
        </div>
    </div>

    <div class="header">
        <div>
            <div class="inmuen">
                <ul style="z-index: 999;">
                    <li><a href="index.php">首页</a></li>
                    <li><a href="00standard.php">形象库</a></li>
                    <li><a href="00tts.php">声音生成</a></li>                  
                    <li><a href="#"><?php echo $_SESSION['username']?></a> <a href="logout.php">[退出]</a></li>
                </ul>
            </div>
            
        </div>
    </div>
<div class="webmain">
    <div class="container">
        <div class="form-container">
            <div class="main-layout">
                <!-- 左侧：图片显示区域 -->
                <div class="left-panel" style="width: 50%; padding-right: 20px;">
                    <div class="image-container" style="width: 100%; height: 100%; border: 1px solid #ddd; overflow: auto; display: flex; align-items: center; justify-content: center;">
                        <?php if (!empty($_POST['pic'])): ?>
                            <img id="selected-image" src="<?php echo htmlspecialchars($_POST['pic']); ?>" style="max-width: 100%; max-height: 100%; object-fit: contain;">
                        <?php else: ?>
                            <p style="color: #999; font-size: 16px;">请从上个页面选择一张照片</p>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- 右侧：表单区域 -->
                <div class="right-panel" style="width: 50%;">
                    <!-- 表单1：上传音频 -->
                    <form id="Form1" method="POST" action="04sync2.php" enctype="multipart/form-data" style="margin-bottom: 20px; padding: 15px; border: 1px solid #ddd; border-radius: 5px;">
                        <h3 style="margin-top: 0; margin-bottom: 15px;">数字人说话（唱歌）</h3>
                        <div class="function-section">
                        <label for="audioUpload" style="display:block;width:80%;margin:0 auto 2vh auto;padding:10px;text-align:center;border:1px dashed #888;border-radius:5px;cursor:pointer;">
                            <i class="fa fa-plus"></i> 上传音频
                        </label>
                        <label style="display:block;width:80%;margin:0 auto 2vh auto;padding:10px;text-align:center;border:1px dashed #888;border-radius:5px;cursor:pointer;"
                        onclick="showaudio();">
                            <i class="fa fa-plus"></i> 选择音频
                        </label>
                        <input type="file" id="audioUpload" name="audio_file" accept=".wav,.mp3" style="display:none;">

                                    
                            <!-- 隐藏字段 -->
                            <input type="hidden" name="image_path" value="<?php echo htmlspecialchars($_POST['pic']); ?>">
                            <input type="hidden" name="width" value="<?php echo isset($_POST['image_width']) ? htmlspecialchars($_POST['image_width']) : ''; ?>">
                            <input type="hidden" name="height" value="<?php echo isset($_POST['image_height']) ? htmlspecialchars($_POST['image_height']) : ''; ?>">
                            <input type="hidden" name="audio_path" id="audio_path" value="">
                             <!--添加音频播放器容器 -->
                            <div id="audioPlayerContainer" style="display: none; margin-top: 15px;">
                                <audio id="audioPreview" controls style="width: 100%;"></audio>
                            </div>
                            
                            <!-- 提交按钮 -->
                            <button type="submit" class="primary-btn large" style="width: 100%; margin-top: 15px;">让他说话（唱歌）</button>
                        </div>
                    </form>
                    
                    <!-- 表单2：生成背景 -->
                    <form id="Form2" method="POST" action="01draw.php" enctype="multipart/form-data" style="padding: 15px; border: 1px solid #ddd; border-radius: 5px;">
                        <h3 style="margin-top: 0; margin-bottom: 15px;">图像调整</h3>
                        <div class="function-section">
                            <div class="form-group">
                                <label>更换背景、衣服、动作</label>
                                <textarea name="prompt" rows="2"  style="width: 100%;">这个人站在海边，身穿夏威夷沙滩衣服，对着观众说话</textarea>
                            </div>
                            <div class="form-group" style="margin-top: 15px;">
                                <label>分辨率选择</label>
                                <div class="resolution-presets" style="display: flex; flex-wrap: wrap; gap: 8px;">
                                    <button type="button" class="preset-btn" data-width="1920" data-height="1080">横向 (1920*1080)</button>
                                    <button type="button" class="preset-btn" data-width="1080" data-height="1920">纵向 (1080*1920)</button>
                                    <button type="button" class="preset-btn" data-width="1024" data-height="1024">方形 (1024*1024)</button>
                                    <button type="button" class="preset-btn" data-width="720" data-height="480">横向 (720*480)</button>
                                    <button type="button" class="preset-btn" data-width="480" data-height="720">竖向 (480*720)</button>
                                </div>
                            </div>
                            <!-- 隐藏字段 -->
                            <input type="hidden" name="width" value="1024" id="bg_width">
                            <input type="hidden" name="height" value="768" id="bg_height">
                            <input type="hidden" name="voice_path" value="" id="voice_path">
                            <input type="hidden" name="image_path" value="<?php echo htmlspecialchars($image_path); ?>">
                            
                            <!-- 提交按钮 -->
                            <button type="submit" class="primary-btn large" style="width: 100%; margin-top: 15px;">生成</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- ✅ 视频播放弹窗容器 -->
<div id="Overlay" style="display: none; position: fixed; top: 10%; left: 10%; width: 80%; height: 80%; background: rgba(255,255,255,0.8); justify-content: center; align-items: center;">
<button class="close-btn" onclick="closePopup()">×</button>
<iframe id="childFrame" src="90asset_aud_embd.php" style="width: 100%; height: 100%;"></iframe>
</div>
<?php
include 'footer.php';
?>

<script src="js/web.js"></script>
<script>

    function showaudio() {
        document.getElementById('Overlay').style.display = 'flex';
    }
    
    function closePopup() {
        document.getElementById('Overlay').style.display = 'none';
    }
    
    // 监听来自子网页的消息
    window.addEventListener("message", function(event) {
        document.getElementById('Overlay').style.display = 'none';
        document.getElementById('audio_path').value = event.data.value;
    });

    // 设置主布局的flex样式
    document.querySelector('.main-layout').style.display = 'flex';

    
    // 音频上传处理
    // 注意：现在使用的是label元素，不再是原来的div
    const audioUploadLabel = document.querySelector('label[for="audioUpload"]');
    const audioUploadInput = document.getElementById('audioUpload');
    const form1 = document.getElementById('Form1');
    const form2 = document.getElementById('Form2');
    
    // 显示选择的音频文件路径
    audioUploadInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            // 尝试获取文件路径（注意：由于浏览器安全限制，现代浏览器通常不会提供完整路径）
            // 对于大多数浏览器，我们只能获取文件名，但我们仍然尝试显示路径信息
            let filePath = file.name;
            
            // 某些浏览器可能提供额外的路径信息
            if (e.target.value) {
                filePath = e.target.value;
            }
            
            //audioUploadLabel.innerHTML = `<i class="fa fa-check"></i> 已选择: ${filePath}`;
            audioUploadLabel.innerHTML = `重选音频`;
            // 创建音频预览URL并设置到audio元素
            const audioURL = URL.createObjectURL(file);
            const audioPreview = document.getElementById('audioPreview');
            audioPreview.src = audioURL;
            
            // 显示音频播放器
            document.getElementById('audioPlayerContainer').style.display = 'block';
        } else {
            // 如果没有选择文件，隐藏播放器
            document.getElementById('audioPlayerContainer').style.display = 'none';
        }
    });
    
    // 表单1提交前的验证
    form1.addEventListener('submit', function(e) {
        // 检查是否选择了音频文件
const audioPath = document.getElementById("audio_path").value.trim();

    if (!audioPath) {
        if (!audioUploadInput.files || !audioUploadInput.files[0]) {
            alert('请先选择一个音频文件');
            e.preventDefault();
            return;
        }
    }

        // 打印提交日志
        console.log('音频表单提交，已选择音频: ' + audioUploadInput.files[0].name);
        console.log('图片路径: ' + document.querySelector('input[name="image_path"]').value);
    });
    
    // 分辨率预设按钮点击事件
    document.querySelectorAll('.preset-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const width = this.getAttribute('data-width');
            const height = this.getAttribute('data-height');
            document.getElementById('bg_width').value = width;
            document.getElementById('bg_height').value = height;
            console.log('选择分辨率: ' + width + 'x' + height);
        });
    });
    
    // 表单2提交前的处理
    form2.addEventListener('submit', function(e) {
        // 打印提交日志
        console.log('背景表单提交');
        console.log('背景提示词: ' + document.querySelector('textarea[name="background_prompt"]').value);
        console.log('分辨率: ' + document.getElementById('bg_width').value + 'x' + document.getElementById('bg_height').value);
    });
</script>
</body>
</html>
