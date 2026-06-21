<?php   
include("auth.php");
if (isset($_GET['img'])) {
    $image_path = $_GET['img'];
} else {
    $image_path = "../output/image/i2v.png";
}

$permission_thispage = 5;//-----------------------权限级别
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
</head>
<body>
    <div class="intopadv">   
        <div class="content" >
           定制版营销员实例
        </div>
    </div>

    <div class="header">
        <div>
            <div class="inmuen">
                <ul style="z-index: 999;">
                    <li><a href="index.php">首页</a></li>
                    <li><a href="02custom.php">形象定制</a></li>
                    <li><a href="02tts.php">声音克隆和生成</a></li>
                    <li><a href="02ti2v.php">生成实例</a></li>                    
                    <li><a href="#"><?php echo $_SESSION['username']?></a> <a href="logout.php">[退出]</a></li>
                </ul>
            </div>
            
        </div>
    </div>
<div class="webmain">
<!-- Section -->

    <div class="section white1"> 
  

    <div class="container" style="padding: 20px 0;">
        <h1>影视制作</h1>

        <form class="comfy-form" id="pulid-form" action="02mov.php" style="width: 80vh;" method="post" enctype="multipart/form-data">

            
            <input type="hidden" name="id" id="id" value="<?php echo $_SESSION['username'];?>">
            
            <!-- 添加隐藏的width和height字段，用于存储分辨率预设的值 -->
            <input type="hidden" name="width" value="1280" id="width-value">
            <input type="hidden" name="height" value="720" id="height-value">
            
            <div class="form-group">
                <label>Prompt（正向提示词）</label>
                <textarea name="prompt"  id="positive-prompt" rows="3" placeholder="">女孩从屏幕下面拿起一台ipad玩起来</textarea>

            </div>

            <div class="form-group">
                <label>Negative Prompt（反向提示词）</label>
                <textarea name="negative_prompt"  id="negative-prompt" rows="2" placeholder="">nsfw</textarea>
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
            <div class="form-group">
                <label>影片长度</label>
                <div class="resolution-presets">
                   <input type="number" name="video_length" id="video_length" value="10" placeholder="影片长度（秒）">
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
                 <input type="hidden" name="image_path" id="image_path" value="<?php echo $image_path; ?>">
                <!-- 隐藏的输入框，保持原有功能兼容性 -->
                <div class="faces-text-inputs">
                    <input type="hidden" name="number_of_faces" value="0" id="number_of_faces">
                    <input type="hidden" step="0.1" name="scale_factor" value="2.5">
                   
                </div>
            </div>
               
            <button type="submit" class="primary-btn large" style="width: 100%;">提交生成</button>
        </form>
            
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

// 页面加载完成后显示默认图片
document.addEventListener('DOMContentLoaded', function() {
    // 默认图片路径
// 检查URL中是否有img参数
const urlParams = new URLSearchParams(window.location.search);
const imgParam = urlParams.get('img');
let defaultImagePath;

    if (imgParam) {
        // 如果有img参数，使用参数值作为默认图片地址
        defaultImagePath = imgParam;
    } else {
        // 否则使用默认图片路径
        defaultImagePath = '../output/i2v.png';
    }

    
    // 创建预览元素
    const preview = document.createElement('div');
    preview.className = 'image-preview';
    
    // 创建图片元素
    const img = document.createElement('img');
    img.src = defaultImagePath;
    
    // 创建移除按钮
    const removeBtn = document.createElement('button');
    removeBtn.className = 'remove-btn';
    removeBtn.innerHTML = '×';
    removeBtn.addEventListener('click', function() {
        // 从预览容器中移除
        preview.remove();
        // 从已选择的图片列表中移除
        selectedImages = [];
        // 更新隐藏的输入值
        numberOfFacesInput.value = 0;
    });
    
    // 将图片和移除按钮添加到预览元素
    preview.appendChild(img);
    preview.appendChild(removeBtn);
    
    // 添加到预览容器
    imagePreviewContainer.appendChild(preview);
    
    // 更新隐藏的输入值
    numberOfFacesInput.value = 1;
    
    // 创建一个模拟的File对象并添加到selectedImages数组
    // 注意：由于安全限制，浏览器无法直接从文件系统创建File对象
    // 这里我们创建一个Blob对象来模拟
    fetch(defaultImagePath)
        .then(response => response.blob())
        .then(blob => {
            const defaultImage = new File([blob], 'video_text1.png', { type: blob.type });
            selectedImages.push(defaultImage);
        })
        .catch(error => {
            console.error('无法加载默认图片:', error);
            // 如果加载失败，清空预览
            preview.remove();
            numberOfFacesInput.value = 0;
        });
});

// 点击按钮触发文件选择
addImagesBtn.addEventListener('click', () => {
    /* 检查是否已经达到1张图片的限制
    if (selectedImages.length >= 1) {
        return;
    }*/
    faceImagesInput.click();
});

// 处理文件选择
faceImagesInput.addEventListener('change', function(e) {
    const files = Array.from(e.target.files);
    
    // 无论之前是否有图片，都只使用选择的第一张图片
    if (files.length > 0 && files[0].type.startsWith('image/')) {
        // 清空image_path的值
        document.getElementById('image_path').value = '';
        
        // 清空已选择的图片列表
        selectedImages = [];
        imagePreviewContainer.innerHTML = '';
        
        // 添加新选择的图片
        const file = files[0];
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
    
    // 重置文件输入，以便可以重复选择相同的文件
    this.value = '';
});

// 表单提交处理 - 确保隐藏字段的值被正确提交
const form = document.getElementById('pulid-form');
form.addEventListener('submit', function(e) {
    // 检查是否有上传图片
    if (selectedImages.length === 0) {
        e.preventDefault(); // 阻止表单提交
        alert('请上传至少一张参考图片！'); // 提醒用户
        
        // 定位到选择图片位置
        const imageUploadSection = document.querySelector('.form-group:has(#add-images-btn)');
        imageUploadSection.scrollIntoView({ behavior: 'smooth', block: 'center' });
        
        // 高亮显示图片上传区域以增强视觉提示
        imageUploadSection.style.backgroundColor = '#fff9e6';
        setTimeout(() => {
            imageUploadSection.style.backgroundColor = '';
        }, 2000);
        
        return;
    }
    
    // 验证影片长度，如果大于20则强制调整为20
    const videoLengthInput = document.getElementById('video_length');
    const videoLength = parseInt(videoLengthInput.value);
    if (isNaN(videoLength) || videoLength > 20) {
        videoLengthInput.value = 20; // 强制调整为20
        alert('影片长度不能超过20秒，已自动调整为20秒');
    }
    
    // 如果使用AJAX提交，取消下面这行的注释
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

</script>



<?php include("footer.php"); ?>
</body>
</html>
