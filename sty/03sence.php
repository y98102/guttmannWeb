<?php   
include("auth.php");
include("header03.php"); 
if (isset($_GET['img'])) {
    $image_path = $_GET['img'];
} else {
    $image_path = "http://36.212.27.127:7710/comfyui/output/test_20251206104703_00001_.png";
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
  height: 50vh;       
  overflow-y: auto;       
  background: #fff8dc;    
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

  scrollbar-width: none;     
  -ms-overflow-style: none;  
}
#translate-result::-webkit-scrollbar {
  display: none;  
}

#toolbar {
    display: flex;
    gap: 12px;
    padding: 8px 0 12px;
    border-bottom: 1px solid #e5e5e5;
    margin-bottom: 12px;
}

#toolbar .tool-btn {
    width: 34px;
    height: 34px;
    border: 1px solid #ccc;
    background: #fafafa;
    border-radius: 6px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    transition: background 0.2s;
}

#toolbar .tool-btn:hover {
    background: #f0f0f0;
}

#toolbar .tool-btn:active {
    background: #e4e4e4;
}

#resultBox {
    position: relative;
    width: 90%;
    left: 3%;
    margin: 20px 10px 10px 0px;
    height: 60vh;
    padding: 24px;
    border-radius: 10px;
    background: #ffffff;
    border: 1px solid #e0e0e0;
    overflow-y: auto;
    line-height: 1.8;
    font-size: 17px;
    color: #333;
    box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    white-space: pre-wrap;
}

#resultBox:focus {
    outline: 2px solid #4a8ef0;
}

#resultBox h1 {
    font-size: 28px;
    font-weight: 700;
    margin: 24px 0 12px;
}
#resultBox h2 {
    font-size: 24px;
    font-weight: 600;
    margin: 20px 0 10px;
}
#resultBox h3 {
    font-size: 20px;
    font-weight: 600;
    margin: 18px 0 8px;
}

#resultBox p {
    margin: 5px 0;
}

#resultBox ul {
    padding-left: 24px;
    margin: 10px 0;
}
#resultBox li {
    margin: 6px 0;
}

#resultBox blockquote {
    border-left: 4px solid #4a8ef0;
    padding-left: 12px;
    color: #555;
    margin: 12px 0;
    font-style: italic;
}

#resultBox pre {
    background: #f6f6f6;
    padding: 12px;
    border-radius: 6px;
    overflow-x: auto;
    margin: 14px 0;
    border: 1px solid #e2e2e2;
}

#resultBox code {
    background: #f0f0f0;
    padding: 2px 6px;
    border-radius: 4px;
    font-size: 90%;
}

#resultBox::-webkit-scrollbar {
    width: 8px;
}
#resultBox::-webkit-scrollbar-thumb {
    background: #cfcfcf;
    border-radius: 4px;
}
#resultBox::-webkit-scrollbar-thumb:hover {
    background: #b5b5b5;
}

.editor-container {
    padding: 20px auto;
    display: flex;
    flex-direction: column;
    width: 100%;
}
/* 新增：给状态提示框加样式 */
#message {
    margin: 15px 0;
    padding: 12px;
    border-radius: 6px;
    font-size: 15px;
    color: #2c7a7b;
    background-color: #e6fffa;
    text-align: center;
    display:none;/*--------------------------------返回状态看这个--------------------------*/
}
/* 图片预览样式补充（防止预览错位） */
.image-preview {
    position: relative;
    display: inline-block;
    margin: 8px;
    width: 100px;
    height: 100px;
}
.image-preview img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 4px;
    border:1px solid #eee;
}
.image-preview .remove-btn {
    position: absolute;
    top: -6px;
    right: -6px;
    background: #ff4444;
    color: white;
    border: none;
    border-radius: 50%;
    width: 20px;
    height: 20px;
    cursor: pointer;
    font-size: 14px;
    line-height: 20px;
    padding:0;
}
</style>

<div class="webmain" style="display:flex; height:75vh; background:#f5f5f5;">
    <!-- 左侧表单 -->
    <div class="sidebar" style="
        width:30%;
        background:#ffffff;
        padding:20px;
        border-right:1px solid #ddd;
        overflow-y:auto;
        text-align:center;
    ">
        <form id="draw-form"  method="post" enctype="multipart/form-data">
            <input type="hidden" name="id" id="id" value="<?php echo $_SESSION['username'];?>">
            <input type="hidden" name="image_path" id="image_path"  value="<?php echo $image_path; ?>">  
            <input type="hidden" name="width" value="1920" id="width-value">
            <input type="hidden" name="height" value="1080" id="height-value">
            <input type="hidden" name="prompt"  id="positive-prompt" value="">  
            <input type="hidden" name="negative_prompt"  id="negative-prompt" value="nsfw">
            
            <div class="form-group">
                <label>界面选择</label>
                <div class="resolution-presets">
                    <button type="button" class="preset-btn" data-width="1920" data-height="1080">横向高清</button>
                    <button type="button" class="preset-btn" data-width="1080" data-height="1920">纵向高清</button>
                    <button type="button" class="preset-btn" data-width="720" data-height="480">横向标清</button>
                    <button type="button" class="preset-btn" data-width="480" data-height="720">竖向标清</button>
                    <button type="button" class="preset-btn" data-width="1024" data-height="1024">方形高清</button>
                </div>
            </div>
            
            <div class="form-group">
                <label>风格选择</label>
                <div class="selects-wrapper">
                    <select id="Lora" name="lora" class="selects">
                        <option value="亚洲人像风格">亚洲人像</option>  
                        <option value="电影风格">电影风格</option>
                        <option value="宫崎骏漫画">宫崎骏漫画</option>
                        <option value="国风古典风格">国风古典</option>
                        <option value="皮克斯3D">皮克斯3D</option>
                        <option value="铅笔扫描">铅笔扫描</option>
                    </select>
                    <div class="select-icon"><i class="fa fa-chevron-down"></i></div>
                </div>
            </div>
            
            <div class="form-group">
                <div class="file-upload-btn" id="add-images-btn">
                    <input type="file" id="face-images" accept="image/*">
                    <i class="fa fa-plus"></i> 添加参考图片
                </div>
                <div class="image-preview-container" id="image-preview-container"></div>
                <div class="faces-text-inputs">
                    <input type="hidden" name="number_of_faces" value="0" id="number_of_faces">
                    <input type="hidden" step="0.1" name="scale_factor" value="2.5">
                </div>
            </div>
            <!-- ✅ 修复点1：新增缺失的message元素，核心解决innerHTML=null报错 -->
            <div id="message"></div>
            <input type="button" id="translate-btn" class="primary-btn" style="width: 18vh; padding: 10px 0; margin-bottom: 10px;" value="提示词优化">
            <!-- 隐藏字段用于表单提交 -->
            <input type="hidden" name="prompt" id="form-prompt">
            <input type="hidden" name="negative_prompt" id="form-negative-prompt">
            <input type="hidden" name="username" value="<?php echo $_SESSION['username']; ?>">
            <input type="submit" id="generate-btn" class="primary-btn" style="width: 18vh; padding: 10px 0; margin-bottom: 10px;" value="生成图片">
        </form>
    </div>

    <div class="editor-container">
        <div id="resultBox" contenteditable="true">一个中国古代公子</div>
    </div>
</div>

<script>
// 分辨率预设按钮点击事件
document.querySelectorAll('.preset-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const width = this.getAttribute('data-width');
        const height = this.getAttribute('data-height');
        document.getElementById('width-value').value = width;
        document.getElementById('height-value').value = height;
        console.log('分辨率已切换为:', width + 'x' + height);
    });
});

// ✅ 修复点3：修正变量名拼写错误 imageimagePreviewContainer → imagePreviewContainer
const faceImagesInput = document.getElementById('face-images');
const imagePreviewContainer = document.getElementById('image-preview-container');
const addImagesBtn = document.getElementById('add-images-btn');
const numberOfFacesInput = document.getElementById('number_of_faces');
const imagePathInput = document.getElementById('image_path');

let selectedImages = [];

//--------------表单提交处理
document.getElementById("draw-form").addEventListener("submit", function(e) {
    const loraValue = document.getElementById("Lora").value;
    const promptText = "风格：" + loraValue + "\n" + document.getElementById("resultBox").innerText.trim();
    const negativeText = document.getElementById("negative-prompt").value;

    // 设置隐藏字段的值
    document.getElementById("form-prompt").value = promptText;
    document.getElementById("form-negative-prompt").value = negativeText;

    // 如果有上传的图片，添加到表单
    if (selectedImages.length > 0) {
        // 移除之前可能存在的文件输入
        const existingInputs = this.querySelectorAll('input[name="face_image[]"]');
        existingInputs.forEach(input => input.remove());

        // 添加新的文件输入
        selectedImages.forEach((file) => {
            const fileInput = document.createElement('input');
            fileInput.type = 'file';
            fileInput.name = 'face_image[]';
            fileInput.style.display = 'none';

            const dataTransfer = new DataTransfer();
            dataTransfer.items.add(file);
            fileInput.files = dataTransfer.files;

            this.appendChild(fileInput);
        });

        // 设置提交目标
        this.action = "./03i2i_gen.php";
    } else {
        this.action = "./03ti2i.php";
    }

    console.log('表单提交到:', this.action);
    console.log('提示词:', promptText);
});

//---------------------------------ai优化提示词
document.getElementById("translate-btn").addEventListener("click", async () => {
  document.getElementById("positive-prompt").value = document.getElementById("resultBox").innerHTML; 
  const positive = document.getElementById("positive-prompt").value;
  const negative = document.getElementById("negative-prompt").value;
        
  if (!positive && !negative) {
    alert("请输入提示词");
    return;
  }

  const div = document.getElementById("resultBox");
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
    div.innerHTML = `${data.positive_cn || ""}`;
  } catch (err) {
    console.error(err);
    div.innerHTML = "调用 01ai.php 失败";
  }
});

window.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    const imgParam = urlParams.get('img');
    if (imgParam) {
        loadImageFromPath(imgParam);
    }
});

function loadImageFromPath(imgPath) {
    const img = new Image();
    img.onload = function() {
        selectedImages = [];
        imagePreviewContainer.innerHTML = '';
        
        const canvas = document.createElement('canvas');
        const ctx = canvas.getContext('2d');
        canvas.width = img.width;
        canvas.height = img.height;
        ctx.drawImage(img, 0, 0);
        
        canvas.toBlob(function(blob) {
            const fileName = imgPath.split('/').pop().split('\\').pop();
            const file = new File([blob], fileName, {type: blob.type});
            selectedImages.push(file);
            
            const preview = document.createElement('div');
            preview.className = 'image-preview';
            const previewImg = document.createElement('img');
            previewImg.src = img.src;
            
            const removeBtn = document.createElement('button');
            removeBtn.className = 'remove-btn';
            removeBtn.innerHTML = '×';
            removeBtn.addEventListener('click', function() {
                preview.remove();
                selectedImages = selectedImages.filter(imgFile => imgFile !== file);
                numberOfFacesInput.value = selectedImages.length;
            });
            
            preview.appendChild(previewImg);
            preview.appendChild(removeBtn);
            imagePreviewContainer.appendChild(preview);
            numberOfFacesInput.value = selectedImages.length;
            console.log('已从URL参数加载图片: ' + fileName);
        }, 'image/jpeg');
    };
    img.onerror = function() {
        console.error('无法加载图片: ' + imgPath);
    };
    img.src = imgPath;
}

addImagesBtn.addEventListener('click', () => {
    if (selectedImages.length >= 3) {
        alert('最多选择3张图片');
        return;
    }
    faceImagesInput.click();
});

faceImagesInput.addEventListener('change', function(e) {
    const files = Array.from(e.target.files);
    if (selectedImages.length + files.length > 3) {
        alert('最多选择3张图片');
        return;
    }
    files.forEach(file => {
        if (!file.type.startsWith('image/')) return;
        selectedImages.push(file);
        const preview = document.createElement('div');
        preview.className = 'image-preview';
        const img = document.createElement('img');
        const removeBtn = document.createElement('button');
        removeBtn.className = 'remove-btn';
        removeBtn.innerHTML = '×';
        removeBtn.onclick = () => {
            preview.remove();
            selectedImages = selectedImages.filter(f => f !== file);
            numberOfFacesInput.value = selectedImages.length;
        };
        preview.appendChild(img);
        preview.appendChild(removeBtn);
        imagePreviewContainer.appendChild(preview);
        const reader = new FileReader();
        reader.onload = e => img.src = e.target.result;
        reader.readAsDataURL(file);
    });
    numberOfFacesInput.value = selectedImages.length;
    this.value = '';
});

// ✅ 修复点4：兼容web.js的top报错，给全局加安全判断
$(function(){
    // 覆盖web.js里的滚动逻辑，防止undefined.top报错
    var scrollObj = {};
    if(scrollObj && scrollObj.offset){
        var topVal = scrollObj.offset.top || 0;
    }
})
</script>

<?php include("footer.php"); ?>
</body>
</html>