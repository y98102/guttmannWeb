<?php   
include("auth.php");
include("header03.php"); 
if (!isset($_POST['pic'])) {
    $_POST['pic'] = "../output/sty/pic/demo.png";
}
?>
<style>
#translate-result {
  display: none;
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

</style>
<div class="webmain">
<!-- Section -->

    <div class="section white1"> 
  

    <div class="container" style="padding: 20px 0;">
        <h1>场景特效</h1>

        <form class="comfy-form" id="pulid-form" action="01draw.php" method="post" enctype="multipart/form-data" style="width: 80vh;">

            <!-- Prompt -->         
                <div class="form-group">
                <label>Prompt（正向提示词）</label>
                <textarea name="prompt"  id="positive-prompt" rows="5" placeholder="">一个中国女人</textarea>

            </div>

            <div class="form-group">
                <label>Negative Prompt（反向提示词）</label>
                <textarea name="negative_prompt"  id="negative-prompt" rows="5" placeholder="">nsfw</textarea>
            </div>
             <div class="form-group">
                <label>镜头移动方式</label>
                <select name="camera_movement" id="camera_movement" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px;">
                    <option value="将镜头向前移动" selected>将镜头向前移动</option>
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
            <!-- Faces - 图片选择部分 -->
            <div class="form-group">
                <label>Faces（选择参考图片）</label>
                
                <div style="display: flex; gap: 10px;">
                    <!-- 图片上传按钮 -->
                    <div class="file-upload-btn" id="add-images-btn" style="flex: 1;">
                        <input type="file" id="face-images" accept="image/*">
                        <i class="fa fa-plus"></i> 添加图片
                    </div>

                    <!-- 图片上传按钮 -->
                    <div class="file-upload-btn" id="select-images-btn" style="flex: 1;" onclick="showmedia('pic');">
                        <i class="fa fa-plus"></i> 选择图片
                    </div>
                </div>


                <!-- 图片预览容器 -->
                <div class="image-preview-container" id="image-preview-container"></div>
                
                <!-- 隐藏的输入框，保持原有功能兼容性 -->
                <div class="faces-text-inputs">
                    <input type="text" name="number_of_faces" value="0" id="number_of_faces">
                    <input type="number" step="0.1" name="scale_factor" value="2.5">
                    <input type="text" name="id" id="id" value="<?php echo $_SESSION['username'];?>">
                    <input type="text" name="image_path" id="image_path" value="">
                </div>
            </div>



            <button type="submit" class="primary-btn large" style="width: 100%;">提交生成</button>
        </form>
            <div id="translate-result" 
                style="display:none; margin-top:10px; background:#fff; border:1px solid #ccc; padding:10px;">
            </div>
    </div>
</div>

<!-- ✅ 图片选择放弹窗容器 -->
<div id="Overlay" style="display: none; position: fixed; top: 10%; left: 10%; width: 80%; height: 80%; background: rgba(255,255,255,0.8); justify-content: center; align-items: center;">
<button class="close-btn" onclick="closePopup()">×</button>
<iframe id="childFrame" src="" style="width: 100%; height: 100%;"></iframe>
</div>


<script>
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
        input.type = 'text';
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

document.getElementById("translate-btn").addEventListener("click", async () => {
  const positive = document.getElementById("positive-prompt").value;
  const negative = document.getElementById("negative-prompt").value;
        
  if (!positive && !negative) {
    alert("请输入提示词");
    return;
  }

  const div = document.getElementById("translate-result");
  div.style.display = "block";
  div.innerHTML = "<h2>提示词优化中...</h2>"

  try {
    const response = await fetch("01ai.php", {
      method: "POST",
      headers: {"Content-Type": "application/json"},
      body: JSON.stringify({positive, negative})
    });

    const data = await response.json();
    document.getElementById('positive-prompt').value = data.positive_cn || "";
    document.getElementById('negative-prompt').value = data.negative_cn || "";
    div.style.display = "none";
   /*div.innerHTML = `
      <b>正向提示词 (中文优化)：</b><br>${data.positive_cn || ""}<br>
      <input type="button" value="采纳" onclick="document.getElementById('positive-prompt').value = '${data.positive_cn || ""}'">
      <br>
      <b>负向提示词 (中文优化)：</b><br>${data.negative_cn || ""}<br>
      <input type="button" value="采纳" onclick="document.getElementById('negative-prompt').value = '${data.negative_cn || ""}'">
    `;*/
  } catch (err) {
    console.error(err);
    div.innerHTML = "调用 01ai.php 失败";
  }
});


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
    
        
    // 监听console备份消息
    (function() {
        const originalLog = console.log;
        console.log = function(...args) {
            // 调用原始的 console.log
            originalLog.apply(console, args);
            
            // 检查消息内容是否包含"备份"
            const message = args.join(' ');
            if (message.includes('备份')) {
                console.log('【检测到备份消息】:', message);
                // 可以在这里添加显示到页面的逻辑
                const resultDiv = document.getElementById('translate-result');
                if (resultDiv) {
                    resultDiv.style.display = 'block';
                    resultDiv.innerHTML += '<div style="color: green;">【备份消息】' + message + '</div>';
                }
            }
        };
    })();
    


</script>


</body>
</html>
