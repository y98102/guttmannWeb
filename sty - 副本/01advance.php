<?php   
include("auth.php");
$permission_thispage = 3;//-----------------------权限级别
if (!isset($_SESSION['instance']) or $_SESSION['permission'] < $permission_thispage){
    header("Location: instance.php?source=" . basename($_SERVER['PHP_SELF']));
    exit;
}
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

</head>
<body>
    <div class="intopadv">   
        <div class="content" >
            高级版营销员实例
        </div>
    </div>

    <div class="header">
        <div>
            <div class="inmuen">
                <ul style="z-index: 999;">
                    <li><a href="index.php">首页</a></li>
                    <li><a href="01advance.php">形象定制</a></li>
                    <li><a href="01tts.php">声音生成</a></li>
                    <li><a href="01ti2v.php">生成实例</a></li>                    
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
<!-- Section -->

    <div class="section white1"> 
  

    <div class="container" style="padding: 20px 0;">
        <h1>形象定制</h1>

        <form class="comfy-form" id="pulid-form" action="03draw.php" method="post" enctype="multipart/form-data">

            <!-- Prompt -->
            <input type="hidden" name="id" id="id" value="<?php echo $_SESSION['username'];?>">
            
            <!-- 添加隐藏的width和height字段，用于存储分辨率预设的值 -->
            <input type="hidden" name="width" value="1024" id="width-value">
            <input type="hidden" name="height" value="768" id="height-value">
            
            <div class="form-group">
                <label>Prompt（正向提示词）</label>
                <textarea name="prompt"  id="positive-prompt" rows="5" placeholder="">一个中国女人</textarea>

            </div>

            <div class="form-group">
                <label>Negative Prompt（反向提示词）</label>
                <textarea name="negative_prompt"  id="negative-prompt" rows="5" placeholder="">nsfw</textarea>
            </div>
             <input type="button" id="translate-btn" class="primary-btn" style="width: 30%; margin-bottom: 10px;" value="提示词优化">

            <!--div class="form-group">
                <label>Batch size（批次大小）</label>
                <input type="number" name="batch_size" value="2" min="1" max="4" placeholder="输入批次大小">
            </div>
            -->
            <div class="form-group">
                <label>分辨率选择</label>
                <div class="resolution-presets">
                    <button type="button" class="preset-btn" data-width="1920" data-height="1080">横向 (1920*1080)</button>
                    <button type="button" class="preset-btn" data-width="1080" data-height="1920">纵向 (1080*1920)</button>
                    <button type="button" class="preset-btn" data-width="1024" data-height="1024">方形 (1024*1024)</button>
                    <button type="button" class="preset-btn" data-width="720" data-height="480">横向 (720*480)</button>
                    <button type="button" class="preset-btn" data-width="480" data-height="720">竖向 (408*720)</button>
                </div>
            </div>
            
            <!-- Lora风格选择 -->
            <div class="form-group">
                <label>Lora风格选择</label>
                <div class="selects-wrapper">
                    <select id="Lora" name="lora" class="selects">
                        <option value="亚洲人像风格.safetensors">亚洲人画像</option>  
                        <option value="电影故事.safetensors">电影故事</option>
                        <option value="宫崎骏漫画.safetensors">宫崎骏漫画</option>
                        <option value="国风古典人物.safetensors">国风古典人物</option>
                        <option value="皮克斯3D.safetensors">皮克斯3D</option>
                        <option value="圣诞画像.safetensors">圣诞画布风格</option>
                        <option value="真实人物.safetensors">真实人物</option>
                    </select>
                    <div class="select-icon"><i class="fa fa-chevron-down"></i></div>
                </div>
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



            <button type="submit" class="primary-btn large" style="width: 100%;">提交生成</button>
        </form>
            <div id="translate-result" 
                style="display:none; margin-top:10px; background:#fff; border:1px solid #ccc; padding:10px;">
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

document.getElementById("translate-btn").addEventListener("click", async () => {//提示词优化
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


</script>



<?php include("footer.php"); ?>
</body>
</html>
