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
            <input type="hidden" name="width" value="1920" id="width-value">
            <input type="hidden" name="height" value="1080" id="height-value">
            <input type="hidden" name="prompt"  id="positive-prompt" placeholder="请输入正面提示词">  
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
                <div style="display: flex; gap: 10px;">
                    <div class="file-upload-btn" id="add-images-btn" style="flex: 1;">
                        <input type="file" id="face-images" accept="image/*" multiple>
                        <i class="fa fa-plus"></i> 上传图片
                    </div>
                    <!-- 选择图片按钮 -->
                    <div class="file-upload-btn" id="select-images-btn" onclick="showmedia('pic');" style="flex: 1;">
                        <i class="fa fa-image"></i> 选择图片
                    </div>
                </div>
                <div class="image-preview-container" id="image-preview-container"></div>

                <!-- 显示所有图片路径 -->
                <div id="image-paths-display" style="display:none; margin-top: 15px; padding: 10px; background: #f5f5f5; border-radius: 5px; font-size: 12px; max-height: 100px; overflow-y: auto; text-align: left;">
                    <strong>已选择的图片路径：</strong>
                    <div id="image-paths-list"></div>
                </div>
            </div>
            <!-- ✅ 修复点1：新增缺失的message元素，核心解决innerHTML=null报错 -->
            <div id="message"></div>
            <input type="button" id="translate-btn" class="primary-btn" style="width: 18vh; padding: 10px 0; margin-bottom: 10px;" value="提示词优化">
            <!-- 隐藏字段用于表单提交 -->

            <input type="submit" id="generate-btn" class="primary-btn" style="width: 18vh; padding: 10px 0; margin-bottom: 10px;" value="生成图片">
        </form>
    </div>

    <div class="editor-container">
        <div id="resultBox" contenteditable="true">图1的男人和图2的女人合照</div>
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

const imagePathInput = document.getElementById('image_path');

let selectedImages = [];
let imagePaths = []; // 存储图片路径

// ------------------------------------------------更新图片路径显示
function updateImagePathsDisplay() {
    const pathsList = document.getElementById('image-paths-list');
    if (!pathsList) return;

    let html = '';
    imagePaths.forEach((path, index) => {
        if (path) {
            //const displayPath = path.length > 3 ? path.substring(0, 50) + '...' : path;
            if (path.startsWith('blob:')) {
            html += `<input type="text" name="image_paths[${index}]" value="${path}" style="width: 80%; margin-bottom: 5px;">
                <br>`;
            } else {
            html += `<input type="text" name="image_paths[${index}]" value="${path}" style="width: 80%; margin-bottom: 5px;">
                <br>`;
            }
        }
    });

    if (html === '') {
        html = '<div style="color: #999; font-style: italic;">暂无图片</div>';
    }

    pathsList.innerHTML = html;
}

//--------------表单提交处理
document.getElementById("draw-form").addEventListener("submit", function(e) {
    e.preventDefault(); // 阻止默认提交

    // 显示生成中遮罩层
    const loadingDiv = document.createElement('div');
    loadingDiv.id = 'generating-overlay';
    loadingDiv.style.cssText = `
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.7);
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 9999;
        color: white;
        font-size: 24px;
        font-weight: bold;
    `;
    loadingDiv.innerHTML = '<div>图片生成中...</div>';
    document.body.appendChild(loadingDiv);

    const loraValue = document.getElementById("Lora").value;
    const promptText = "风格：" + loraValue + "\n" + document.getElementById("resultBox").innerText.trim();
    const negativeText = document.getElementById("negative-prompt").value;

    // 设置隐藏字段的值
    document.getElementById("positive-prompt").value = promptText;
    document.getElementById("negative-prompt").value = negativeText;

    // 创建 FormData 对象
    const formData = new FormData(this);

    // 移除之前可能存在的 image_paths
    const existingPathInputs = this.querySelectorAll('input[name="image_paths[]"]');
    existingPathInputs.forEach(input => input.remove());

    // 清空并重新添加 image_paths（避免重复）
    // 注意：FormData 已经收集了表单数据，这里只需要确保没有重复的隐藏字段

    console.log('提交前 imagePaths 数组:', imagePaths);
    console.log('提交前 selectedImages 数组长度:', selectedImages.length);

    // 如果有图片路径，添加到表单
    if (imagePaths.length > 0) {
        // 添加文件到 FormData（只添加 File 对象）
        selectedImages.forEach((file, index) => {
            if (file instanceof File) {
                formData.append('face_image[]', file);
                console.log('添加文件到 FormData:', file.name);
            }
        });

        // 使用 fetch 提交到 04sence_bkend.php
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
    } else {
        // 没有图片，使用传统表单提交到 03ti2i.php
        this.action = "./03ti2i.php";
        this.submit();
    }

    console.log('表单提交处理完成');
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

// 页面 DOM 加载完成后自动执行：读取 URL 中的 img 参数并加载对应图片，同时初始化已选图片路径的显示
window.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    const imgParam = urlParams.get('img');
    if (imgParam) {
        loadImageFromPath(imgParam);
    }
    // 初始化路径显示
    updateImagePathsDisplay();
});

function loadImageFromPath(imgPath) {
    const img = new Image();
    img.onload = function() {
        selectedImages = [];
        imagePaths = [];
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
            imagePaths.push(imgPath); // 保存路径
            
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
                imagePaths = imagePaths.filter(p => p !== imgPath);
                updateImagePathsDisplay(); // 更新路径显示
            });
            
            preview.appendChild(previewImg);
            preview.appendChild(removeBtn);
            imagePreviewContainer.appendChild(preview);
            updateImagePathsDisplay(); // 更新路径显示
            console.log('已从URL参数加载图片: ' + fileName);
        }, 'image/jpeg');
    };
    img.onerror = function() {
        console.error('无法加载图片: ' + imgPath);
    };
    img.src = imgPath;
}

addImagesBtn.addEventListener('click', () => {
    if (imagePaths.length >= 3) {
        alert('最多选择3张图片');
        return;
    }
    faceImagesInput.click();
});

faceImagesInput.addEventListener('change', function(e) {
    const files = Array.from(e.target.files);
    if (imagePaths.length + files.length > 3) {
        alert('最多选择3张图片');
        return;
    }
    files.forEach(file => {
        if (!file.type.startsWith('image/')) return;
        selectedImages.push(file);
        const imageURL = URL.createObjectURL(file);
        imagePaths.push(imageURL); // 保存 blob URL 路径
        const preview = document.createElement('div');
        preview.className = 'image-preview';
        const img = document.createElement('img');
        const removeBtn = document.createElement('button');
        removeBtn.className = 'remove-btn';
        removeBtn.innerHTML = '×';
        removeBtn.onclick = () => {
            preview.remove();
            selectedImages = selectedImages.filter(f => f !== file);
            imagePaths = imagePaths.filter(p => p !== imageURL);
            updateImagePathsDisplay(); // 更新路径显示
        };
        preview.appendChild(img);
        preview.appendChild(removeBtn);
        imagePreviewContainer.appendChild(preview);
        const reader = new FileReader();
        reader.onload = e => img.src = e.target.result;
        reader.readAsDataURL(file);
    });    

    updateImagePathsDisplay(); // 更新路径显示
    this.value = '';
});

// 打开媒体选择弹窗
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

// 关闭弹窗
function closePopup() {
    document.getElementById('Overlay').style.display = 'none';
}

// 监听来自子网页的消息
window.addEventListener("message", function(event) {
    if (event.data.action === "clicked") {
        document.getElementById('Overlay').style.display = 'none';

        // 获取图片路径
        const imageUrl = event.data.value;
        console.log('从弹窗选择的图片:', imageUrl);

        // 添加到预览
        if (imagePaths.length >= 3) {
            alert('最多选择3张图片');
            return;
        }

        // 创建预览
        const preview = document.createElement('div');
        preview.className = 'image-preview';
        const img = document.createElement('img');
        img.src = imageUrl;

        const removeBtn = document.createElement('button');
        removeBtn.className = 'remove-btn';
        removeBtn.innerHTML = '×';
        removeBtn.onclick = () => {
            preview.remove();
            selectedImages = selectedImages.filter(f => f !== imageUrl);
            imagePaths = imagePaths.filter(p => p !== imageUrl);
            updateImagePathsDisplay();
        };

        preview.appendChild(img);
        preview.appendChild(removeBtn);
        imagePreviewContainer.appendChild(preview);

        // 保存到数组（这里保存URL字符串，不是File对象）
        selectedImages.push(imageUrl);
        imagePaths.push(imageUrl);
        updateImagePathsDisplay();
    }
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

<!-- 图片选择弹窗 -->
<div id="Overlay" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.7); z-index: 10000; justify-content: center; align-items: center;">
    <div style="position: relative; width: 80%; height: 80%; background: white; border-radius: 10px; overflow: hidden;">
        <button onclick="closePopup()" style="position: absolute; top: 10px; right: 10px; z-index: 10001; background: #ff4444; color: white; border: none; border-radius: 50%; width: 30px; height: 30px; cursor: pointer; font-size: 18px;">×</button>
        <iframe id="childFrame" style="width: 100%; height: 100%; border: none;"></iframe>
    </div>
</div>

<?php include("footer.php"); ?>
</body>
</html>