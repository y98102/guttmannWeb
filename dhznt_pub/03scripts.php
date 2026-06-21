<?php   
include("auth.php");
include("header.php"); ?>
<style>
.webmain {
    display: flex;
    flex-direction: row;
    gap: 20px;
    padding: 20px;
    min-height: 70vh;
}

.comfy-form {
    flex: 0 0 30%;
    background: #ffffff;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    border: 1px solid #e0e0e0;
}

#result {
  flex: 1;
  overflow-y: auto;       /* 内容过长可滚动 */
  background: #ffffff;    /* 白色背景 */
  border-radius: 8px;
  font-size: 14px;
  line-height: 1.5;
  color: #333;
  box-shadow: 0 2px 8px rgba(0,0,0,0.05);
  word-wrap: break-word;
  white-space: pre-wrap;
  border:1px solid #ccc; 
  padding:20px;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 500;
}

.form-group textarea {
    width: 100%;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 4px;
    resize: vertical;
}

.file-upload-btn {
    display: inline-block;
    padding: 10px 20px;
    border-radius: 4px;
    border: 1px solid #ddd;
    background: #f9f9f9;
    cursor: pointer;
    margin: 10px 0;
}

.file-upload-btn input[type="file"] {
    display: none;
}

.primary-btn {
    display: block;
    width: 100%;
    padding: 10px;
    border: none;
    border-radius: 4px;
    background: #4a8ef0;
    color: white;
    font-size: 16px;
    cursor: pointer;
    transition: background 0.2s;
}

.primary-btn:hover {
    background: #3a7be0;
}

</style>
<div class="webmain">
<!-- Section -->

    <div class="section white1" style="width: 100%;"> 
  

    <div class="container" style="padding: 20px 0;">

        <form class="comfy-form" id="pulid-form" action="01draw.php" method="post" enctype="multipart/form-data">

            <!-- Prompt -->
            <input type="hidden" name="id" id="id" value="<?php echo $_SESSION['username'];?>">

            
            <div class="form-group">
                <label>Prompt（提示词）</label>
                <textarea name="prompt"  id="positive-prompt" rows="5" placeholder="">
主推产品：便携吸尘器
产品卖点：吸尘器的力量
广告风格要求：搞笑
画面风格：3D，皮克斯风格动画                    
广告主体：一个中国家庭妇女，30岁左右，身穿红白格子围裙
其他说明：这是一个关于吸尘器的搞笑广告，展示了吸尘器的力量和重要性。
                </textarea>

            </div>

            <!-- Faces - 图片选择部分 -->
            <div class="form-group">
                <label>Faces（选择参考图片）</label>
                
                <!-- 图片上传按钮 -->
                <div class="file-upload-btn" id="add-images-btn">
                    <input type="file" id="face-images" accept="image/*">
                    <i class="fa fa-plus"></i> 添加图片
                </div>
                
                <!-- 图片预览容器 -->
                <div class="image-preview-container" id="image-preview-container"></div>
                
                <!-- 隐藏的输入框，保持原有功能兼容性 -->
                <div class="faces-hidden-inputs">
                    <input type="hidden" name="number_of_faces" value="0" id="number_of_faces">
                    <input type="number" step="0.1" name="scale_factor" value="2.5">
                    
                </div>
            </div>
             <input type="button" id="btn" class="primary-btn" value="提示词优化">
        </form>
        
        <div id="result">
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

// 检查URL中是否有img参数
window.addEventListener('DOMContentLoaded', function() {
    // 获取URL中的img参数
    const urlParams = new URLSearchParams(window.location.search);
    const imgParam = urlParams.get('img');
    
    // 如果存在img参数
    if (imgParam) {
        // 使用参数值作为图片地址
        loadImageFromPath(imgParam);
    }
});

// 从指定路径加载图片的函数
function loadImageFromPath(imgPath) {
    // 创建图片对象用于加载图片
    const img = new Image();
    
    // 图片加载完成后处理
    img.onload = function() {
        // 清除现有的预览
        selectedImages = [];
        imagePreviewContainer.innerHTML = '';
        
        // 创建一个canvas来转换图片为Blob
        const canvas = document.createElement('canvas');
        const ctx = canvas.getContext('2d');
        canvas.width = img.width;
        canvas.height = img.height;
        ctx.drawImage(img, 0, 0);
        
        // 将canvas内容转换为Blob
        canvas.toBlob(function(blob) {
            // 从图片路径中提取文件名
            const fileName = imgPath.split('/').pop().split('\\').pop();
            
            // 创建File对象
            const file = new File([blob], fileName, {type: blob.type});
            
            // 添加到已选择的图片列表
            selectedImages.push(file);
            
            // 创建预览元素
            const preview = document.createElement('div');
            preview.className = 'image-preview';
            
            // 创建图片元素
            const previewImg = document.createElement('img');
            previewImg.src = img.src;
            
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
            preview.appendChild(previewImg);
            preview.appendChild(removeBtn);
            
            // 添加到预览容器
            imagePreviewContainer.appendChild(preview);
            
            // 更新隐藏的输入值
            numberOfFacesInput.value = selectedImages.length;
            
            console.log('已从URL参数加载图片: ' + fileName);
        }, 'image/jpeg');
    };
    
    // 图片加载失败时的处理
    img.onerror = function() {
        console.error('无法加载图片: ' + imgPath);
    };
    
    // 设置图片源
    img.src = imgPath;
}

// 点击按钮触发文件选择
addImagesBtn.addEventListener('click', () => {
    // 检查是否已经达到1张图片的限制
    if (selectedImages.length >= 1) {
        alert('只能选择1张图片');
        return;
    }
    faceImagesInput.click();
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

// 表单提交处理 - 确保隐藏字段的值被正确提交
const form = document.getElementById('pulid-form');
form.addEventListener('submit', function(e) {
    // 如果要使用AJAX提交，取消下面这行的注释
    // e.preventDefault();
    
    // 确保选中的图片被添加到表单数据中
    // 先移除之前可能存在的临时文件输入
    const existingInputs = document.querySelectorAll('.temp-image-input');
    existingInputs.forEach(input => input.remove());
    
    // 为每张选中的图片创建临时文件输入
    selectedImages.forEach((image, index) => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.className = 'temp-image-input';
        input.name = 'face_images[]';
        input.value = image.name; // 实际应用中需要通过File API处理文件数据
        
        // 创建一个新的File对象，并设置正确的name
        const fileInput = document.createElement('input');
        fileInput.type = 'file';
        fileInput.name = 'face_images[]';
        fileInput.className = 'temp-image-input';
        fileInput.style.display = 'none';
        
        // 使用DataTransfer API模拟文件选择
        const dataTransfer = new DataTransfer();
        dataTransfer.items.add(image);
        fileInput.files = dataTransfer.files;
        
        form.appendChild(fileInput);
    });
    
    console.log('表单提交，已选择 ' + selectedImages.length + ' 张图片');
    console.log('当前分辨率: ' + widthValue.value + 'x' + heightValue.value);    
});


document.getElementById("btn").addEventListener("click", async () => {
  const positive = document.getElementById("positive-prompt").value;

  if (!positive.trim()) {
    alert("请输入提示词");
    return;
  }

  const div = document.getElementById("result");
  div.style.display = "block";
  div.innerHTML = "<h2>提示词优化中...</h2>";  

  try {
    const response = await fetch("03ai.php", {
      method: "POST",
      headers: {"Content-Type": "application/json"},
      body: JSON.stringify({ positive })
    });

    const data = await response.json();

    // ★★★ 关键修复：把返回内容写入 textarea ★★★
    document.getElementById("positive-prompt").value = data.content;

    div.style.display = "none";
  } catch (err) {
    console.error(err);
    div.innerHTML = "调用接口失败";
  }
});


</script>



<?php include("footer.php"); ?>
</body>
</html>
