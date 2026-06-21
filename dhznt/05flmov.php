<?php
// 引入 auth.php 文件，进行认证检查
include('auth.php');
include '../php/open172db.php';
if (!isset($_POST['pic1'])) {
    $_POST['pic1'] = "../output/sty/pic/demo.png";
}
if (!isset($_POST['pic2'])) {
    $_POST['pic2'] = "../output/sty/pic/demo2.png";
}

$permission_thispage = 3;//-----------------------权限级别
if (!isset($_SESSION['instance']) or $_SESSION['permission'] < $permission_thispage){
    header("Location: instance.php?source=" . basename($_SERVER['PHP_SELF']));
    exit;
}
$image_path = str_replace("../output/","Z:/comfyui/output",$_POST['pic1']);
$image_path = str_replace("/","\\",$image_path);
include 'header.php';
?>

<div class="webmain">
    <div class="container">
        <div class="form-container" style="width: 80%; height: 65vh; margin: 2vh auto 2vh auto; overflow: auto; scrollbar-width: none; -ms-overflow-style: none;">
            <div class="main-layout">
                <!-- 左侧：图片显示区域 -->
                <div class="left-panel" style="width: 50%; padding-right: 20px;">
                    <div class="image-container" style="width: 100%; height: 45vh; overflow: auto; display: flex; align-items: center; justify-content: center;">
                        <div style="display:block;">
                            <img id="selected-image" src="<?php echo htmlspecialchars($_POST['pic1']); ?>" style="border: 1px solid #ddd; max-width: 80%; max-height: 100%; object-fit: contain;">
                        </div>
                    </div>
                    <!-- 图片预览控件 -->
                    <div id="image-preview-container" style="margin-top: 15px; display: flex; gap: 10px; flex-wrap: wrap; justify-content: center;">
                        <div class="preview-item" data-index="0" style="position: relative; width: 80px; height: 80px; border: 2px solid #4CAF50; border-radius: 8px; overflow: hidden; cursor: pointer;" onclick="selectPreview(0)">
                            <img src="<?php echo htmlspecialchars($_POST['pic1']); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                            <span style="position: absolute; bottom: 0; left: 0; right: 0; background: rgba(76, 175, 80, 0.8); color: white; font-size: 12px; text-align: center; padding: 2px;">图1</span>
                            <button type="button" onclick="event.stopPropagation(); deletePreview(0)" style="position: absolute; top: 2px; right: 2px; width: 18px; height: 18px; background: rgba(255, 0, 0, 0.8); color: white; border: none; border-radius: 50%; font-size: 12px; cursor: pointer; display: flex; align-items: center; justify-content: center; padding: 0; line-height: 1;">×</button>
                        </div>
                        <div class="preview-item" data-index="1" style="position: relative; width: 80px; height: 80px; border: 2px solid #ddd; border-radius: 8px; overflow: hidden; cursor: pointer;" onclick="selectPreview(1)">
                            <img src="<?php echo htmlspecialchars($_POST['pic2']); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                            <span style="position: absolute; bottom: 0; left: 0; right: 0; background: rgba(0, 0, 0, 0.5); color: white; font-size: 12px; text-align: center; padding: 2px;">图2</span>
                            <button type="button" onclick="event.stopPropagation(); deletePreview(1)" style="position: absolute; top: 2px; right: 2px; width: 18px; height: 18px; background: rgba(255, 0, 0, 0.8); color: white; border: none; border-radius: 50%; font-size: 12px; cursor: pointer; display: flex; align-items: center; justify-content: center; padding: 0; line-height: 1;">×</button>
                        </div>
                    </div>    
                </div>
                
                <!-- 右侧：表单区域 -->
                <div class="right-panel" style="width: 50%;">
                    <!-- 表单1：上传音频 -->
                    <form id="Form1" method="POST" action="05flmov_bkend.php" enctype="multipart/form-data" 
                    style="margin-bottom: 20px; height: 65vh; padding: 20px; border: 1px solid #ddd; border-radius: 8px;">
                        <div class="function-section" style="height: 55vh; overflow: auto; scrollbar-width: none; -ms-overflow-style: none; display: flex; flex-direction: column; align-items: center; gap: 12px;">
                            
                            <label style="display:block; width:100%; text-align:center; font-size:14px; color:#555; font-weight:500;">提示词</label>
                            <textarea name="prompt" id="prompt" rows="6" placeholder="请输入提示词..." 
                            style="width: 100%; min-height: 120px; padding: 12px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px; line-height: 1.6; resize: vertical; outline: none; transition: border-color 0.3s, box-shadow 0.3s; box-sizing: border-box;">镜头从图片1移动到图片2的位置</textarea>
                            
                            <label style="display:block; width:100%; text-align:center; font-size:14px; color:#555; font-weight:500;">负向提示词</label>
                            <textarea name="negative_prompt" id="negative_prompt" rows="4" placeholder="请输入负提示词..." 
                            style="width: 100%; min-height: 80px; padding: 12px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px; line-height: 1.6; resize: vertical; outline: none; transition: border-color 0.3s, box-shadow 0.3s; box-sizing: border-box;"></textarea>
                            
                            <label style="display:block; width:100%; text-align:center; font-size:14px; color:#555; font-weight:500;">影片长度（秒）</label>
                            <input type="number" name="total_frame" id="total_frame" value="5" 
                            style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px; line-height: 1.6; outline: none; transition: border-color 0.3s, box-shadow 0.3s; box-sizing: border-box;">
                            
                            <label style="display:block; width:100%; padding:12px; text-align:center; border:1px dashed #888; border-radius:5px; cursor:pointer; box-sizing:border-box; margin-top: 8px;" onclick="showmedia('pic');">
                                <i class="fa fa-plus"></i> 选择图片
                            </label>

                            <input type="file" id="face-images" name="face_images" accept="image/*" style="display:none;">            
                            
                            <!-- 显示所有图片路径 -->
                            <div id="image-paths-display" style="display:none; width:100%; margin-top: 10px; padding: 10px; background: #f5f5f5; border-radius: 5px; font-size: 12px; max-height: 100px; overflow-y: auto; box-sizing: border-box;">
                                <strong style="display: block; text-align: center; margin-bottom: 8px;">已选择的图片路径：</strong>
                                <div id="image-paths-list" style="text-align: center;"></div>
                            </div>
                            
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

    // 当前选中的预览索引
    let currentPreviewIndex = 0;
    // 图片路径数组
    let imagePaths = ['<?php echo htmlspecialchars($_POST['pic1']); ?>', '<?php echo htmlspecialchars($_POST['pic2']); ?>'];

    // 切换预览图片
    function selectPreview(index) {
        currentPreviewIndex = index;
        const selectedImage = document.getElementById('selected-image');
        const previewItems = document.querySelectorAll('.preview-item');
        const imagePathInput = document.getElementById('image_path');

        // 更新主显示图片
        selectedImage.src = imagePaths[index];

        // 更新输入框值
        imagePathInput.value = imagePaths[index];

        // 更新预览项边框样式
        previewItems.forEach((item, i) => {
            if (i === index) {
                item.style.border = '2px solid #4CAF50';
                item.querySelector('span').style.background = 'rgba(76, 175, 80, 0.8)';
            } else {
                item.style.border = '2px solid #ddd';
                item.querySelector('span').style.background = 'rgba(0, 0, 0, 0.5)';
            }
        });

        console.log('已选择图片' + (index + 1) + ':', imagePaths[index]);
    }

    // 更新图片路径显示
    function updateImagePathsDisplay() {
        const pathsList = document.getElementById('image-paths-list');
        if (!pathsList) return;

        let html = '';
        imagePaths.forEach((path, index) => {
            if (path) {
                const displayPath = path.length > 50 ? path.substring(0, 50) + '...' : path;
                html += `<input type="text" name="image_paths[${index}]" value="${path}" style="width: 80%; margin-bottom: 5px;">
                <br>`;
            }
        });

        if (html === '') {
            html = '<div style="color: #999; font-style: italic;">暂无图片</div>';
        }

        pathsList.innerHTML = html;
    }

    // 添加新的预览框
    function addPreviewBox(imageUrl, fileObject = null) {
        const container = document.getElementById('image-preview-container');
        const newIndex = imagePaths.length;

        // 创建新的预览框
        const newPreview = document.createElement('div');
        newPreview.className = 'preview-item';
        newPreview.setAttribute('data-index', newIndex);
        newPreview.style.cssText = 'position: relative; width: 80px; height: 80px; border: 2px solid #ddd; border-radius: 8px; overflow: hidden; cursor: pointer;';
        newPreview.onclick = function() { selectPreview(newIndex); };

        newPreview.innerHTML = `
            <img src="${imageUrl}" style="width: 100%; height: 100%; object-fit: cover;">
            <span style="position: absolute; bottom: 0; left: 0; right: 0; background: rgba(0, 0, 0, 0.5); color: white; font-size: 12px; text-align: center; padding: 2px;">图${newIndex + 1}</span>
            <button type="button" onclick="event.stopPropagation(); deletePreview(${newIndex})" style="position: absolute; top: 2px; right: 2px; width: 18px; height: 18px; background: rgba(255, 0, 0, 0.8); color: white; border: none; border-radius: 50%; font-size: 12px; cursor: pointer; display: flex; align-items: center; justify-content: center; padding: 0; line-height: 1;">×</button>
        `;

        container.appendChild(newPreview);
        imagePaths.push(imageUrl);

        // 如果有 File 对象，保存到 uploadedFiles 数组
        if (fileObject instanceof File) {
            uploadedFiles.push(fileObject);
            console.log('保存 File 对象到 uploadedFiles:', fileObject.name);
        } else {
            // 如果没有 File 对象（如从弹窗选择的图片），在对应位置放入 null
            uploadedFiles.push(null);
        }

        // 更新路径显示
        updateImagePathsDisplay();

        // 自动选中新添加的图片
        selectPreview(newIndex);

        console.log('已添加新预览框 图' + (newIndex + 1));
        return newIndex;
    }

    // 更新预览图
    function updatePreview(index, imageUrl) {
        const previewItems = document.querySelectorAll('.preview-item');

        // 如果索引超出范围，添加新的预览框
        if (index >= previewItems.length) {
            addPreviewBox(imageUrl);
            return;
        }

        imagePaths[index] = imageUrl;
        const img = previewItems[index].querySelector('img');
        img.src = imageUrl;

        // 如果更新的是当前选中的图片，同步更新主显示
        if (index === currentPreviewIndex) {
            document.getElementById('selected-image').src = imageUrl;
            document.getElementById('image_path').value = imageUrl;
        }
    }

    // 删除预览图
    function deletePreview(index) {
        const previewItems = document.querySelectorAll('.preview-item');
        const previewItem = previewItems[index];

        // 如果删除的是当前选中的图片，先清空主显示和输入框
        if (index === currentPreviewIndex) {
            document.getElementById('selected-image').src = '';
            document.getElementById('image_path').value = '';
        }

        // 删除整个预览框
        previewItem.remove();

        // 从数组中移除该图片路径
        imagePaths.splice(index, 1);

        // 从上传文件数组中移除（如果是上传的文件）
        if (uploadedFiles[index]) {
            uploadedFiles.splice(index, 1);
        }

        // 更新路径显示
        updateImagePathsDisplay();

        // 更新剩余预览框的索引
        const remainingItems = document.querySelectorAll('.preview-item');
        remainingItems.forEach((item, i) => {
            item.setAttribute('data-index', i);
            item.setAttribute('onclick', 'selectPreview(' + i + ')');
            const deleteBtn = item.querySelector('button');
            deleteBtn.setAttribute('onclick', 'event.stopPropagation(); deletePreview(' + i + ')');
            const label = item.querySelector('span');
            label.textContent = '图' + (i + 1);
        });

        console.log('已删除图片' + (index + 1) + '，预览框已移除');
    }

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
                    // 添加新的预览框
                    addPreviewBox(event.data.value);
                    break;
            }
            
        }
    });

    // 设置主布局的flex样式
    document.querySelector('.main-layout').style.display = 'flex';

    // 初始化图片路径显示
    updateImagePathsDisplay();

    // 存储上传的文件对象
    let uploadedFiles = [];

    // face-images上传处理
    const faceImagesInput = document.getElementById('face-images');
    const selectedImage = document.getElementById('selected-image');
    
    faceImagesInput.addEventListener('change', function(e) {
        const files = Array.from(e.target.files);
        files.forEach(file => {
            if (file.type.startsWith('image/')) {
                const imageURL = URL.createObjectURL(file);
                // 传递 File 对象给 addPreviewBox
                addPreviewBox(imageURL, file);
                console.log('图片已添加: ' + file.name);
            }
        });
        // 清空 input，允许重复选择同一文件
        this.value = '';
    });

    // 表单1提交处理（参考04sence.php）
    form1.addEventListener('submit', function(e) {
        e.preventDefault(); // 阻止默认提交

        // 创建 FormData 对象
        const formData = new FormData(this);

        // 添加提示词和参数
        const promptText = document.getElementById("positive-prompt").value;
        const cameraMovement = document.getElementById("camera_movement").value;
        formData.set('prompt', promptText);
        formData.set('camera_movement', cameraMovement);

        // 添加所有图片路径
        imagePaths.forEach((path, index) => {
            if (path) {
                formData.append('image_paths[]', path);
            }
        });

        // 添加上传的文件（使用统一的 face_image[] 名称）
        let fileCount = 0;
        uploadedFiles.forEach((file, index) => {
            if (file instanceof File) {
                formData.append('face_image[]', file);
                fileCount++;
                console.log('添加文件到 FormData:', file.name, '大小:', file.size);
            }
        });

        // 打印提交日志
        console.log('表单提交到: 04sence_bkend.php');
        console.log('提示词:', promptText);
        console.log('运镜:', cameraMovement);
        console.log('图片路径:', imagePaths);
        console.log('uploadedFiles 数组:', uploadedFiles);
        console.log('实际添加文件数:', fileCount);

        // 使用 fetch 提交（参考04sence.php）
        fetch("./04sence_bkend.php", {
            method: 'POST',
            body: formData
        })
        .then(response => response.text())
        .then(html => {
            document.open();
            document.write(html);
            document.close();
        })
        .catch(error => {
            console.error('提交失败:', error);
            alert('提交失败，请重试');
        });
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
