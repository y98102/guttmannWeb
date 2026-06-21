<?php   
include("auth.php");
include("header03.php"); ?>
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

/* ============================= */
/*     工具栏（图标按钮）样式     */
/* ============================= */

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


/* ============================= */
/*       resultBox 富文本区域      */
/* ============================= */

#resultBox {
    position: relative;
    width: 90%;
    left: 3%;
    height: calc(100vh - 180px);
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


/* ============================= */
/*       Markdown 视觉优化        */
/* ============================= */

/* 标题 */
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

/* 段落 */
#resultBox p {
    margin: 12px 0;
}

/* 列表 */
#resultBox ul {
    padding-left: 24px;
    margin: 10px 0;
}
#resultBox li {
    margin: 6px 0;
}

/* 引用 */
#resultBox blockquote {
    border-left: 4px solid #4a8ef0;
    padding-left: 12px;
    color: #555;
    margin: 12px 0;
    font-style: italic;
}

/* 代码块 */
#resultBox pre {
    background: #f6f6f6;
    padding: 12px;
    border-radius: 6px;
    overflow-x: auto;
    margin: 14px 0;
    border: 1px solid #e2e2e2;
}

/* 行内代码 */
#resultBox code {
    background: #f0f0f0;
    padding: 2px 6px;
    border-radius: 4px;
    font-size: 90%;
}

/* 滚动条美化 */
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
    display: flex;
    flex-direction: column;   /* 垂直排列，确保 toolbar 在上 */
    width: 100%;
}
</style>
<script src="https://cdn.bootcdn.net/ajax/libs/marked/4.3.0/marked.min.js"></script>


<div class="webmain" style="display:flex; height:75vh; background:#f5f5f5;">

    <!-- 左侧表单 -->
    <div class="sidebar" style="
        width:340px;
        background:#ffffff;
        padding:20px;
        border-right:1px solid #ddd;
        overflow-y:auto;
        text-align:center;
    ">
        
        <div class="form-group" style="margin-bottom:16px;">
            <label style="font-weight:bold;">主推产品</label>
            <input id="product" type="text" value="智能扫地机器人" 
                style="width:100%; padding:8px; border:1px solid #ccc; border-radius:5px;">
        </div>

        <div class="form-group" style="margin-bottom:16px;">
            <label style="font-weight:bold;">产品卖点</label>
            <input id="sellPoint" type="text" value="自动清理、定时开关、智能语音控制"
                style="width:100%; padding:8px; border:1px solid #ccc; border-radius:5px;">
        </div>
        <div class="form-group" style="margin-bottom:16px;">
            <label style="font-weight:bold;">广告风格要求</label>
            <input id="style" type="text" value="温馨、写实、搞笑、科技感"
                style="width:100%; padding:8px; border:1px solid #ccc; border-radius:5px;">
        </div>



        <div class="form-group" style="margin-bottom:16px;">
            <label style="font-weight:bold;">广告主题</label>
            <input id="theme" type="text" value="让生活更轻松"
                style="width:100%; padding:8px; border:1px solid #ccc; border-radius:5px;">
        </div>

        <div class="form-group" style="margin-bottom:16px;">
            <label style="font-weight:bold;">广告主体</label>
            <input id="star" type="text" value="一个中国家庭主妇"
                style="width:100%; padding:8px; border:1px solid #ccc; border-radius:5px;">
        </div>
                    <!-- Faces - 图片选择部分 -->
        <div class="form-group">
           
            <!-- 图片上传按钮 -->
            <div class="file-upload-btn" id="add-images-btn">
                <input type="file" id="face-images" accept="image/*">
                <i class="fa fa-plus"></i> 添加参考图片
            </div>
            
            <!-- 图片预览容器 -->
            <div class="image-preview-container" id="image-preview-container"></div>
        </div>          
        <button id="btn"  class="primary-btn">
                        生成广告脚本
        </button>
    </div>

    <!-- 右侧输出区域 -->
   
    <div class="editor-container">

        <div id="toolbar">
            <div class="tool-btn" onclick="execCmd('bold')" title="加粗"><b>B</b></div>
            <div class="tool-btn" onclick="execCmd('formatBlock','h3')" title="标题">H</div>
            <div class="tool-btn" onclick="execCmd('insertUnorderedList')" title="无序列表">•</div>
            <div class="tool-btn" onclick="execCmd('insertOrderedList')" title="有序列表">1</div>
            <div class="tool-btn" onclick="execCmd('removeFormat')" title="清除格式">✖</div>
            <div class="tool-btn" onclick="copyContent()" title="复制内容">📋</div>
        </div>

        <div id="resultBox" contenteditable="true">等待生成内容...
        </div>

    </div>


</div>

<script>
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

function cleanUpContent(content) {// 清理内容，移除markdown多余的换行符
  return content
    // 清除所有连续的换行符 (\n\n) 或更多
    .replace(/\n+/g, ' ')   // 你也可以将空格替代成其他符号或空字符串
    .trim();  // 去掉两端的空白
}

document.getElementById("btn").addEventListener("click", async () => {
  const positive = "主推产品:"+document.getElementById("product").value
  +"\n 风格要求:" + document.getElementById("style").value
  +"\n 画面风格:" + document.getElementById("sellPoint").value
  +"\n 主体:"  + document.getElementById("star").value
  +"\n 主题:"+document.getElementById("theme").value;

  if (!positive.trim()) {
    alert("请输入提示词");
    return;
  }

  const div = document.getElementById("resultBox");
  div.style.display = "block";
  div.innerHTML = positive;  

  try {
    const response = await fetch("03ai.php", {
      method: "POST",
      headers: {"Content-Type": "application/json"},
      body: JSON.stringify({ positive })
    });

    const data = await response.json();

    div.innerHTML = cleanUpContent(marked.parse(data.content));
  } catch (err) {
    console.error(err);
    div.innerHTML = "调用接口失败";
  }
});

// 自动滚动到底部
function scrollToBottom() {
    const box = document.getElementById("resultBox");
    box.scrollTop = box.scrollHeight;
}

// 复制内容
function copyContent() {
    const box = document.getElementById("resultBox");
    const text = box.innerText;

    navigator.clipboard.writeText(text).then(() => {
        alert("内容已复制！");
    });
}
</script>



<?php include("footer.php"); ?>
</body>
</html>
