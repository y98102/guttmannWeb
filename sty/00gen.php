<?php
// 引入 auth.php 文件，进行认证检查
include('auth.php');
include '../php/open172db.php';
if (!isset($_POST['pic'])) {
    $_POST['pic'] = "../output/sty/pic/demo.png";
}
$permission_thispage = 3;//-----------------------权限级别
if (!isset($_SESSION['instance']) or $_SESSION['permission'] < $permission_thispage){
    header("Location: instance.php?source=" . basename($_SERVER['PHP_SELF']));
    exit;
}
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
            拟真营销员实例
        </div>
    </div>

    <div class="header">
        <div>
            <div class="inmuen">
                <ul style="z-index: 999;">
                    <li><a href="index.php">首页</a></li>
                    <li><a href="00standard.php">形象库</a></li>
                    <li><a href="00tts.php">声音生成</a></li>                  
                    <li class="dropdown">
                        <a href="#" class="dropbtn"><?php echo $_SESSION['username']?></a>
                        <div class="dropdown-content">
<!----------------------------实例控制点---------------------------->
                            <a href="instance.php?source=<?php echo basename($_SERVER['PHP_SELF']); ?>">
                            我的实例</a>
<!----------------------------实例控制点---------------------------->                            
                            <a href="logout.php">[退出]</a>
                        </div>
                    </li>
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
                        <div style="display:block;">
                            <img id="selected-image" src="<?php echo htmlspecialchars($_POST['pic']); ?>" style="border: 1px solid #ddd; max-width: 80%; max-height: 100%; object-fit: contain;">
                            <div class="function-section">
                        <label for="face-images" style="display:block;width:80%;margin:0 auto 2vh auto;
                        padding:10px;text-align:center;border:1px dashed #888;border-radius:5px;cursor:pointer;">
                            <i class="fa fa-plus"></i> 上传图片
                        </label>
                        <label style="display:block;width:80%;margin:0 auto 2vh auto;padding:10px;
                        text-align:center;border:1px dashed #888;border-radius:5px;cursor:pointer;"
                        onclick="showmedia('pic');">
                            <i class="fa fa-plus"></i> 选择图片
                        </label>
                            </div>
                        </div>
                        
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
                        onclick="showmedia('audio');">
                            <i class="fa fa-plus"></i> 选择音频
                        </label>
                        <input type="file" id="audioUpload" name="audio_file" accept=".wav,.mp3" style="display:none;">
                        
                        <input type="file" id="face-images" name="face_images" accept="image/*"  style="display:none;">            
                            <!-- 隐藏字段 -->
                            <input type="hidden" name="image_path" id="image_path" value="<?php echo htmlspecialchars($_POST['pic']); ?>">
                            <input type="hidden" name="audio_path" id="audio_path" value="">
                            <input type="hidden" name="width" value="<?php echo isset($_POST['image_width']) ? htmlspecialchars($_POST['image_width']) : '1280'; ?>">
                            <input type="hidden" name="height" value="<?php echo isset($_POST['image_height']) ? htmlspecialchars($_POST['image_height']) : '720'; ?>">
                            
                             <!--添加音频播放器容器 -->
                            <div id="audioPlayerContainer" style="display: none; margin-top: 15px;">
                                <audio id="audioPreview" controls style="width: 100%;"></audio>
                            </div>
                            
                            <div class="form-group">
                                <label>分辨率选择</label>
                                <div class="resolution-presets">
                                    <button type="button" class="preset-btn" data-width="1280" data-height="720">横向高清</button>
                                    <button type="button" class="preset-btn" data-width="720" data-height="1280">纵向高清</button>
                                    <button type="button" class="preset-btn" data-width="1024" data-height="1024">方形 (1024*1024)</button>
                                    <button type="button" class="preset-btn" data-width="720" data-height="480">竖向标清</button>
                                    <button type="button" class="preset-btn" data-width="480" data-height="720">竖向标清</button>
                                </div>
                            </div>

                            <!-- 提交按钮 -->
                            <button type="submit" class="primary-btn large" style="width: 100%; margin-top: 15px;">让他说话（唱歌）</button>
                        </div>
                    </form>
                    
                </div>
            </div>
        </div>
    </div>
</div>
<!-- ✅ 图片选择放弹窗容器 -->
<div id="Overlay" style="display: none; position: fixed; top: 10%; left: 10%; width: 80%; height: 80%; background: rgba(255,255,255,0.8); justify-content: center; align-items: center;">
<button class="close-btn" onclick="closePopup()">×</button>
<iframe id="childFrame" src="" style="width: 100%; height: 100%;"></iframe>
</div>
<?php
include 'footer.php';
?>

<script src="js/web.js"></script>
<script>

    function showmedia(mediaType) {
        
        switch (mediaType) {
            case 'audio':
                document.getElementById('childFrame').src = '90asset_aud_embd.php';
                break;
            case 'pic':
                document.getElementById('childFrame').src = '90asset_pic_embd.php';
                break;
        }
        document.getElementById('Overlay').style.display = 'flex';
    }
    
    function closePopup() {
        document.getElementById('Overlay').style.display = 'none';
    }
    
    // 监听来自子网页的消息
    window.addEventListener("message", function(event) {
        if (event.data.action === "clicked") {
            document.getElementById('Overlay').style.display = 'none';
            switch (event.data.type) {
                case 'audio':
                    document.getElementById('audio_path').value = event.data.value;
                    // 更新音频播放器
                    document.getElementById('audioPreview').src = event.data.value;
                    document.getElementById('audioPlayerContainer').style.display = 'block';
                    break;
                case 'pic':
                    document.getElementById('image_path').value = event.data.value;
                    // 更新图片显示
                    document.getElementById('selected-image').src = event.data.value;
                    break;
            }
            
        }
    });

    // 设置主布局的flex样式
    document.querySelector('.main-layout').style.display = 'flex';

    // face-images上传处理
    const faceImagesInput = document.getElementById('face-images');
    const selectedImage = document.getElementById('selected-image');
    
    faceImagesInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const imageURL = URL.createObjectURL(file);
            selectedImage.src = imageURL;
            console.log('图片已更新: ' + file.name);
        }
    });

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
    
    // 分辨率按钮点击事件
    const presetBtns = document.querySelectorAll('.preset-btn');
    presetBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const width = this.getAttribute('data-width');
            const height = this.getAttribute('data-height');
            
            // 设置到隐藏的width和height输入框
            const widthInput = document.querySelector('input[name="width"]');
            const heightInput = document.querySelector('input[name="height"]');
            
            if (widthInput) widthInput.value = width;
            if (heightInput) heightInput.value = height;
            
            // 更新按钮激活状态
            presetBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            
            console.log('分辨率已设置: ' + width + 'x' + height);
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
