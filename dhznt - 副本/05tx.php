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
include 'header.php';
?>

<div class="webmain">
    <div class="container">
        <div class="form-container" style="width: 80%; height: 65vh; margin: 2vh auto 2vh auto; overflow: auto; scrollbar-width: none; -ms-overflow-style: none;">
            <div class="main-layout">
                <!-- 左侧：图片显示区域 -->
                <div class="left-panel" style="width: 50%; padding-right: 20px;">
                    <div class="image-container" style="width: 100%; height: 60vh; overflow: auto; display: flex; align-items: center; justify-content: center;">
                        <div style="display:block;">
                            <img id="selected-image" src="<?php echo htmlspecialchars($_POST['pic']); ?>" style="border: 1px solid #ddd; max-width: 80%; max-height: 100%; object-fit: contain;">

                        </div>
                        
                    </div>
                   
                </div>
                
                <!-- 右侧：表单区域 -->
                <div class="right-panel" style="width: 50%;">
                    <!-- 表单1：上传音频 -->
                    <form id="Form1" method="POST" action="05tx2.php" enctype="multipart/form-data" 
                    style="margin-bottom: 20px; height: 60vh; padding: 20px; border: 1px solid #ddd; border-radius: 8px;">
                        <div class="function-section" style="height: 55vh; overflow: auto; scrollbar-width: none; -ms-overflow-style: none; display: flex; flex-direction: column; gap: 15px;">
                            
                            <textarea name="prompt" id="positive-prompt" rows="5" placeholder="请输入提示词..." 
                            style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px; line-height: 1.6; resize: vertical; outline: none; transition: border-color 0.3s, box-shadow 0.3s; box-sizing: border-box;">角色看着观众</textarea>
                                                        
                            <div class="form-group" style="margin: 0;">
                                <select name="camera_movement" id="camera_movement" 
                                style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box;">
                                    <option value="将镜头拉近" selected>将镜头拉近</option>
                                    <option value="将镜头拉远">将镜头拉远</option>
                                    <option value="将镜头向左移动">将镜头向左移动</option>
                                    <option value="将镜头向右移动">将镜头向右移动</option>
                                    <option value="将镜头向下移动">将镜头向下移动</option>
                                    <option value="将镜头向左旋转45度">将镜头向左旋转45度</option>
                                    <option value="将镜头向右旋转45度">将镜头向右旋转45度</option>
                                    <option value="将镜头转为俯视">将镜头转为俯视</option>
                                    <option value="将镜头转为广角镜头">将镜头转为广角镜头</option>
                                    <option value="将镜头转为特写镜头">将镜头转为特写镜头</option>
                                </select>
                            </div>
                            
                            <label for="face-images" style="display:block;width:100%;padding:12px;text-align:center;border:1px dashed #888;border-radius:5px;cursor:pointer;box-sizing:border-box;margin:0;">
                                <i class="fa fa-plus"></i> 上传图片
                            </label>
                            
                            <label style="display:block;width:100%;padding:12px;text-align:center;border:1px dashed #888;border-radius:5px;cursor:pointer;box-sizing:border-box;margin:0;" onclick="showmedia('pic');">
                                <i class="fa fa-plus"></i> 选择图片
                            </label>

                            <input type="file" id="audioUpload" name="audio_file" accept=".wav,.mp3" style="display:none;">
                            <input type="file" id="face-images" name="face_images" accept="image/*" style="display:none;">            
                            
                            <!-- 隐藏字段 -->
                            <input type="hidden" name="image_path" id="image_path" value="<?php echo htmlspecialchars($_POST['pic']); ?>">
                            <input type="hidden" name="audio_path" id="audio_path" value="">
                            <input type="hidden" name="width" value="<?php echo isset($_POST['image_width']) ? htmlspecialchars($_POST['image_width']) : '1280'; ?>">
                            <input type="hidden" name="height" value="<?php echo isset($_POST['image_height']) ? htmlspecialchars($_POST['image_height']) : '720'; ?>">
                        
                            <!-- 提交按钮 -->
                            <button type="submit" class="primary-btn large" style="width: 100%; margin-top: auto; padding: 12px;">生成运镜关键帧</button>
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

    
    // 表单1提交前的验证
    form1.addEventListener('submit', function(e) {
        // 检查是否选择了音频文件
const audioPath = document.getElementById("audio_path").value.trim();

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
