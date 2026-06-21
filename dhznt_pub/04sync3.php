<?php   
include("auth.php");
$id=$_SESSION['username'];
include("header.php"); ?>
<!-- Section -->
<div class="section white1"> 
    <div class="container" id="posts"> 
        <div class="content center paragraph">
<div class="container" style="padding: 20px 0;">
    <h1>口型同步</h1>

    <form class="comfy-form" id="pulid-form" action="04sync2.php" method="post" enctype="multipart/form-data">

        <!-- Prompt -->
        <input type="hidden" name="pulid" id="pulid" value="pulid">
        <input type="hidden" name="id" id="id" value="<?php echo $id;?>">
        
        <!-- 添加隐藏的width和height字段，用于存储分辨率预设的值 -->
        <input type="hidden" name="width" value="1024" id="width-value">
        <input type="hidden" name="height" value="576" id="height-value">
        
        <div class="form-group">
            <label>Prompt（正向提示词）</label>
            <textarea name="prompt" rows="3" >照片的人对着观众说话</textarea>
        </div>

        <div class="form-group">
            <label>Negative Prompt（反向提示词）</label>
            <textarea name="negative_prompt" rows="2">NSFW</textarea>
        </div>

        <!--div class="form-group">
            <label>Batch size（批次大小）</label>
            <input type="number" name="batch_size" value="2" min="1" max="4" placeholder="输入批次大小">
        </div>
        -->
        <!-- Image Size - 只保留分辨率预设按钮，取消width和height输入框 -->
        <div class="form-group">
            <label>分辨率选择</label>
            <div class="resolution-presets">
                <button type="button" class="preset-btn" data-width="1280" data-height="720">横向(超清)</button>
                <button type="button" class="preset-btn" data-width="720" data-height="1280">纵向(超清)</button>
                <button type="button" class="preset-btn" data-width="1024" data-height="1024">方形(超清)</button>
                <button type="button" class="preset-btn" data-width="720" data-height="480">横向(高清)</button>
                <button type="button" class="preset-btn" data-width="480" data-height="720">竖向(高清))</button>
            </div>
        </div>

        <!-- Faces - 图片选择部分和音频上传部分 -->
        <div class="form-group">
            <label>媒体选择</label>
            
            <!-- 使用flex容器包裹图片和音频上传区域，各占50%宽度 -->
            <div class="media-upload-container">
                <!-- 图片上传部分 -->
                <div class="upload-section" style="width: 50%; padding-right: 5px;">
                    <div class="file-upload-btn" id="add-images-btn">
                        <input type="file" id="face-images" accept="image/*">
                        <i class="fa fa-plus"></i> 添加图片
                    </div>
                    
                    <!-- 图片预览容器 -->
                    <div class="image-preview-container" id="image-preview-container"></div>
                </div>
                
                <!-- 音频上传部分 -->
                <div class="upload-section" style="width: 50%; padding-left: 5px;">
                    <div class="file-upload-btn" id="add-audio-btn">
                        <input type="file" id="audio-file" accept="audio/*">
                        <i class="fa fa-plus"></i> 添加音频
                    </div>
                    
                    <!-- 音频预览容器 -->
                    <div class="audio-preview-container" id="audio-preview-container"></div>
                </div>
            </div>
            
            <!-- 隐藏的输入框，保持原有功能兼容性 -->
            <div class="faces-hidden-inputs">
                <input type="hidden" name="number_of_faces" value="0" id="number_of_faces">
                <input type="number" step="0.1" name="scale_factor" value="2.5">
            </div>
        </div>

        <button type="submit" class="primary-btn large" style="width: 100%;">Run Workflow</button>
    </form>

    
</div>
</div>
</div>

<script>
// 修改分辨率预设功能，使用隐藏字段存储值
const widthValue = document.getElementById('width-value');
const heightValue = document.getElementById('height-value');
const presetButtons = document.querySelectorAll('.preset-btn');

// 初始化默认选中的预设按钮
let defaultWidth = widthValue.value;
let defaultHeight = heightValue.value;
presetButtons.forEach(button => {
    if (button.getAttribute('data-width') == defaultWidth && button.getAttribute('data-height') == defaultHeight) {
        button.classList.add('active');
    }
});

presetButtons.forEach(button => {
    button.addEventListener('click', () => {
        const width = button.getAttribute('data-width');
        const height = button.getAttribute('data-height');
        
        // 更新隐藏字段的值
        widthValue.value = width;
        heightValue.value = height;
        
        // 高亮选中的预设按钮
        presetButtons.forEach(btn => btn.classList.remove('active'));
        button.classList.add('active');
    });
});

// 图片上传和预览功能
const faceImagesInput = document.getElementById('face-images');
const imagePreviewContainer = document.getElementById('image-preview-container');
const addImagesBtn = document.getElementById('add-images-btn');
const numberOfFacesInput = document.getElementById('number_of_faces');
let selectedImages = [];

// 音频上传和预览功能
const audioFileInput = document.getElementById('audio-file');
const audioPreviewContainer = document.getElementById('audio-preview-container');
const addAudioBtn = document.getElementById('add-audio-btn');
let selectedAudio = null;

// 点击按钮触发文件选择
addImagesBtn.addEventListener('click', () => {
    // 检查是否已经达到1张图片的限制
    if (selectedImages.length >= 1) {
        alert('只能选择1张图片');
        return;
    }
    faceImagesInput.click();
});

// 点击按钮触发音频选择
addAudioBtn.addEventListener('click', () => {
    if (selectedAudio) {
        alert('只能选择1个音频文件');
        return;
    }
    audioFileInput.click();
});

// 处理文件选择
faceImagesInput.addEventListener('change', function(e) {
    const files = Array.from(e.target.files);
    
    // 检查是否超过1张图片的限制
    if (selectedImages.length + files.length > 1) {
        alert('只能选择1张图片');
        return;
    }
    
    // 处理选择的文件
    files.forEach(file => {
        if (file.type.startsWith('image/')) {
            // 清空已选择的图片列表，确保只保留一张
            selectedImages = [];
            imagePreviewContainer.innerHTML = '';
            
            // 添加到已选择的图片列表
            selectedImages.push(file);
            
            // 创建预览元素
            const preview = document.createElement('div');
            preview.className = 'image-preview';
            
            // 创建图片元素
            const img = document.createElement('img');
            img.file = file;
            
            // 创建移除按钮
            const removeBtn = document.createElement('button');
            removeBtn.className = 'remove-btn';
            removeBtn.innerHTML = '×';
            removeBtn.addEventListener('click', function() {
                // 从预览容器中移除
                preview.remove();
                // 从已选择的图片列表中移除
                selectedImages = selectedImages.filter(imgFile => imgFile !== file);
                // 更新隐藏的输入值
                numberOfFacesInput.value = selectedImages.length;
            });
            
            // 将图片和移除按钮添加到预览元素
            preview.appendChild(img);
            preview.appendChild(removeBtn);
            
            // 添加到预览容器
            imagePreviewContainer.appendChild(preview);
            
            // 读取文件并显示预览
            const reader = new FileReader();
            reader.onload = (function(aImg) { 
                return function(e) { 
                    aImg.src = e.target.result;
                }; 
            })(img);
            reader.readAsDataURL(file);
            
            // 更新隐藏的输入值
            numberOfFacesInput.value = selectedImages.length;
        }
    });
    
    // 重置文件输入，以便可以重复选择相同的文件
    this.value = '';
});

// 处理音频文件选择
audioFileInput.addEventListener('change', function(e) {
    const file = e.target.files[0];
    
    if (!file) return;
    
    if (!file.type.startsWith('audio/')) {
        alert('请选择音频文件');
        return;
    }
    
    // 清空已选择的音频
    selectedAudio = file;
    audioPreviewContainer.innerHTML = '';
    
    // 创建预览元素
    const preview = document.createElement('div');
    preview.className = 'audio-preview';
    
    // 创建音频信息显示
    const audioInfo = document.createElement('div');
    audioInfo.className = 'audio-info';
    audioInfo.innerHTML = `<p>${file.name}</p><p>${(file.size / (1024 * 1024)).toFixed(2)} MB</p>`;
    
    // 创建音频播放器
    const audioPlayer = document.createElement('audio');
    audioPlayer.controls = true;
    audioPlayer.style.width = '100%';
    
    // 创建移除按钮
    const removeBtn = document.createElement('button');
    removeBtn.className = 'remove-btn';
    removeBtn.innerHTML = '×';
    removeBtn.addEventListener('click', function() {
        // 从预览容器中移除
        preview.remove();
        // 清空已选择的音频
        selectedAudio = null;
    });
    
    // 将元素添加到预览
    preview.appendChild(audioInfo);
    preview.appendChild(removeBtn);
    
    // 添加到预览容器
    audioPreviewContainer.appendChild(preview);
    
    // 创建音频URL用于预览
    const audioUrl = URL.createObjectURL(file);
    audioPlayer.src = audioUrl;
    preview.insertBefore(audioPlayer, removeBtn);
    
    // 重置文件输入，以便可以重复选择相同的文件
    this.value = '';
});

// 表单提交处理 - 确保隐藏字段的值被正确提交
const form = document.getElementById('pulid-form');
form.addEventListener('submit', function(e) {
    // 验证是否选择了图片和音频
    if (selectedImages.length === 0) {
        e.preventDefault();
        alert('请选择一张图片');
        return;
    }
    
    if (!selectedAudio) {
        e.preventDefault();
        alert('请选择一个音频文件');
        return;
    }
    
    console.log('表单提交，已选择 ' + selectedImages.length + ' 张图片' + (selectedAudio ? ' 和 1 个音频文件' : ''));
    console.log('当前分辨率: ' + widthValue.value + 'x' + heightValue.value);
    
    // 检查是否有实际的文件输入元素
    console.log('检查表单中的文件输入:');
    console.log('face-images: ', document.getElementById('face-images'));
    console.log('audio-file: ', document.getElementById('audio-file'));
});

// 修改文件输入处理，使用原始的文件输入元素而不是临时创建的元素
// 为图片文件输入添加name属性
document.getElementById('face-images').name = 'face_images[]';
// 为音频文件输入添加name属性
document.getElementById('audio-file').name = 'audio_file';

// 添加媒体上传容器样式
const style = document.createElement('style');
style.textContent = `
.media-upload-container {
    display: flex;
    gap: 10px;
    margin-bottom: 10px;
}

.upload-section {
    display: flex;
    flex-direction: column;
}

.file-upload-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 10px;
    background-color: #f0f0f0;
    border: 1px solid #ddd;
    border-radius: 4px;
    cursor: pointer;
    transition: background-color 0.3s;
    margin-bottom: 10px;
}

.file-upload-btn:hover {
    background-color: #e0e0e0;
}

.file-upload-btn input[type="file"] {
    display: none;
}

.file-upload-btn i {
    margin-right: 5px;
}

.audio-preview-container {
    margin-top: 10px;
}

.audio-preview {
    display: flex;
    align-items: flex-start;
    padding: 10px;
    background-color: #f9f9f9;
    border: 1px solid #ddd;
    border-radius: 4px;
    gap: 10px;
}

.audio-info {
    flex: 1;
    overflow: hidden;
}

.audio-info p {
    margin: 2px 0;
    font-size: 14px;
}

.remove-btn {
    background-color: #ff4d4d;
    color: white;
    border: none;
    border-radius: 50%;
    width: 24px;
    height: 24px;
    cursor: pointer;
    font-size: 18px;
    line-height: 1;
    flex-shrink: 0;
}

.remove-btn:hover {
    background-color: #ff3333;
}
`;
document.head.appendChild(style);
</script>



<?php include("footer.php"); ?>
</body>
</html>
