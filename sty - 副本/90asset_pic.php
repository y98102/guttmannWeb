<?php
// 引入 auth.php 文件，进行认证检查
include('auth.php');

$username = $_SESSION['username'] ?? '';  // 当前登录用户名
$width = '';
$height = '';
header('Content-Type: text/html; charset=UTF-8');

// 获取指定目录及其子文件夹中的所有文件路径（递归）

// 递归获取指定目录及其子文件夹中的所有文件路径
function getFiles($dir, $baseUrl, $usernamePrefix = '') {
    $files = [];

    // 确认目录存在
    if (!is_dir($dir)) {
        echo "目录不存在: " . htmlspecialchars($dir);
        return $files;
    }

    // 获取目录中的所有文件
    $allFiles = scandir($dir);
    foreach ($allFiles as $file) {
        if ($file == '.' || $file == '..') continue;

        $filePath = $dir . '/' . $file;

        if (is_dir($filePath)) {
            // 递归遍历子目录
            $files = array_merge($files, getFiles($filePath, $baseUrl, $usernamePrefix));
        } else {
            // 仅保留图片文件
            if (preg_match('/\.(jpg|jpeg|png|gif)$/i', $file)) {
                // 检查是否以用户名开头
                if ($usernamePrefix && strpos($file, $usernamePrefix) !== 0) {
                    continue;
                }

                // 转换为网页路径
                $webPath = str_replace(
                    ['D:/comfyui/output', '\\'],
                    ['', '/'],
                    $filePath
                );
                // 拼接 baseUrl 和文件路径
                $webPath = $baseUrl . $webPath;

                // 获取文件修改时间
                $mtime = filemtime($filePath);
                if ($mtime === false) {
                    // 如果修改时间获取失败，使用当前时间作为默认值
                    $mtime = time();
                }

                // 存储文件路径、修改时间和本地路径
                $files[] = [
                    'path' => $webPath,      // 网页路径
                    'mtime' => $mtime,       // 修改时间
                    'local_path' => $filePath // 本地文件路径
                ];
            }
        }
    }

    // 按修改时间倒序排序
    usort($files, function($a, $b) {
        return $b['mtime'] - $a['mtime'];
    });

    // 提取排序后的文件路径
    $sortedPaths = [];
    foreach ($files as $file) {
        $sortedPaths[] = $file['path'];
    }

    return $files; // 返回所有文件的详细信息，包括本地路径
}
// ====== 配置部分 ======
$imageFolder = 'D:/comfyui/output/sty/pic';
$baseUrl = ''; 
$usernamePrefix = $username ? $username . '_' : '';

// ====== 获取图片文件 ======
$imageFiles = getFiles($imageFolder, $baseUrl, $usernamePrefix);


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
/* ✅ 图片方形容器样式 */


.image-gallery {
  display: grid;
  grid-template-columns: repeat(4, 1fr); /* 每行 4 张 */
  gap: 10px;
  padding: 20px;
}

/* 图片样式：垂直顶部显示 */
.image-gallery img {
  position: absolute;
  top: 0;
  left: 50%;
  transform: translateX(-50%);
  height: auto;
  width: 100%;
  object-fit: none;
  object-position: top center;
}

/* 针对宽高比例不同的图片，确保短边撑满 */
.image-gallery a {
  display: block;
  width: 100%;
  aspect-ratio: 1 / 1; /* 方形 */
  overflow: hidden;
  position: relative;
  background: #f2f2f2;
  border-radius: 8px;
  border: 1px solid #ddd;
}

/* ✅ 图片样式：短边撑满，横向居中、纵向顶部 */
.image-gallery img {
  position: absolute;
  top: 0;
  left: 50%;
  height: 100%;
  width: auto;
  transform: translateX(-50%);
  object-fit: cover;
}

/* 工具栏容器（右上角） */
.image-toolbar {
  position: absolute;
  top: 6px;
  right: 6px;
  display: flex;
  gap: 5px;
  opacity: 0;
  transition: opacity 0.2s ease;
  z-index: 10;
}

/* 工具栏按钮 */
.image-toolbar button {
  background-color: rgba(0, 0, 0, 0.8);
  color: white;
  border: none;
  width: 26px;
  height: 26px;
  border-radius: 4px;
  font-size: 14px;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: background 0.2s ease;
}

.image-toolbar button:hover {
  background-color: rgba(0, 0, 0, 1);
}

/* 当鼠标悬停图片容器时显示工具栏 */
.image-gallery a:hover .image-toolbar {
  opacity: 1;
}

.image-item {
  position: relative;
  display: block;
  width: 100%;
  aspect-ratio: 1/1;
  overflow: hidden;
  background: #f5f5f5;
  border-radius: 8px;
  border: 1px solid #ddd;
}

/* 工具栏（右上角） */
.image-toolbar {
  position: absolute;
  top: 6px;
  right: 6px;
  display: flex;
  gap: 4px;
  opacity: 0;
  transition: opacity 0.2s;
}
.image-item:hover .image-toolbar {
  opacity: 1;
}

/* ✅ 信息框在图片右下角 */
.image-info-box {
  position: absolute;
  right: 10px;             /* ✅ 改为右对齐 */
  bottom: 10px;            /* ✅ 底部对齐 */
  background: rgba(0, 0, 0, 0.65);
  color: #fff;
  font-size: 13px;
  padding: 6px 10px;
  border-radius: 6px;
  line-height: 1.4;
  text-align: right;        /* 让文字右对齐更整齐 */
  opacity: 0;
  pointer-events: none;
  transition: opacity 0.25s ease, transform 0.25s ease;
  transform: translateY(8px);
  z-index: 5;
}

/* 鼠标悬停时淡入上浮 */
.image-item:hover .image-info-box {
  opacity: 1;
  transform: translateY(0);
}

/* 图片删除后容器样式 */
.image-item.deleted {
  border: 1px dashed #999;
  background: #222;
  transition: all 0.4s ease;
}



/* ✅ 溶解动画 */
@keyframes dissolve {
  0% {
    opacity: 1;
    filter: none;
  }
  25% {
    opacity: 0.8;
    filter: blur(1px) brightness(1.1);
  }
  50% {
    opacity: 0.5;
    filter: blur(3px) brightness(1.3);
  }
  75% {
    opacity: 0.2;
    filter: blur(6px) brightness(1.6);
  }
  100% {
    opacity: 0;
    filter: blur(10px) brightness(2);
  }
}

.fade-out {
  animation: dissolve 0.8s ease forwards;
}

/* 删除后提示层 */
.deleted-overlay {
  position: absolute;
  inset: 0;
  background: rgba(240, 237, 237, 0.75);
  color: #fff;
  font-size: 16px;
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 8px;
  opacity: 0;
  animation: fadeIn 0.4s 0.3s forwards; /* 延迟0.3s出现 */
}

.image-item.deleted {
  border: 1px dashed #888;
  background: #222;
}

@keyframes fadeIn {
  from { opacity: 0; }
  to { opacity: 1; }
}

</style>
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
                    <li><a href="90asset_pic.php">我的图片</a></li>
                    <li><a href="90asset_aud.php">我的音频</a></li>
                    <li><a href="90asset_mov.php">我的视频</a></li>                    
                    <li><a href="#"><?php echo $_SESSION['username']?></a> <a href="logout.php">[退出]</a></li>
                </ul>
            </div>
            
        </div>
    </div>
<body>
<div class="webmain">
  <div class="image-info" id="image-info"></div>
  <div class="tags">
  </div>
  <div class="image-gallery" style="position: absolute;top: 22vh;width:100%;height:78vh;">
<?php


foreach ($imageFiles as $image) {
    // 获取文件的名称
    $imageName = basename($image['local_path']);  // 确保传递的是文件路径字符串
    $imageUrl = str_replace('D:/comfyui/output', '../output', $image['path']);  // 替换路径
    $imageUrl = preg_replace('/^\/(.*)$/', '../output//$1', $imageUrl);  // 确保路径格式

    // 点击图片，放大显示图片
    echo '<a href="#" class="image-item" onclick="showpic(\'../output//' . $image['path']  . '\', event)">';


    // ✅ 工具栏（右上角）
    echo '<div class="image-toolbar">';
    ?>
            <button title="制作数字人"
              onclick="digiPerson(this.closest('.image-item').querySelector('img'), '<?php echo $imageUrl; ?>', event)">
              🧍
            </button>

    <?php   echo '<button title="视频生成" onclick="generateVideo(\'' . $imageUrl . '\', event)">🎬</button>
            <button title="图片优化" onclick="optimizeImage(\'' . $imageUrl . '\', event)">✨</button>
            <button title="删除图片" onclick="deleteImage(\'' . $imageUrl . '\', event)">🗑️</button>
          </div>';
    // ✅ 图片 + 信息框（右下角）
    echo '<img src="' . $imageUrl . '" alt="' . htmlspecialchars($imageName) . '" onmouseover="updateInfoBox(this, \'' . $imageName . '\')">';
    echo '<div class="image-info-box"></div>';
    echo '</a>';
}

include("footer.php");
?>

  </div>

  
</body>

</body>
</html>
 </div>

<div class="page-down"><i class="fa fa-angle-up"></i></div>

<!-- 图片查看器图层 -->
<div id="imageViewer" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0, 0, 0, 0.9); z-index: 1000; justify-content: center; align-items: center;">
    <div style="position: relative; width: 80vw; height: 80vh;">
        <button id="closeViewer" style="position: absolute; top: -40px; right: 0; background: none; border: none; color: white; font-size: 30px; cursor: pointer; z-index: 1001;">X</button>
        
        <!-- 上一张按钮 -->
        <button id="prevImage" style="position: absolute; left: -50px; top: 50%; transform: translateY(-50%); width: 60px; height: 60px; border-radius: 50%; background-color: rgba(255, 255, 255, 0.3); border: none; color: white; font-size: 24px; cursor: pointer; z-index: 1001; display: flex; justify-content: center; align-items: center;">
            &lt;
        </button>
        
        <!-- 下一张按钮 -->
        <button id="nextImage" style="position: absolute; right: -50px; top: 50%; transform: translateY(-50%); width: 60px; height: 60px; border-radius: 50%; background-color: rgba(255, 255, 255, 0.3); border: none; color: white; font-size: 24px; cursor: pointer; z-index: 1001; display: flex; justify-content: center; align-items: center;">
            &gt;
        </button>
        
        <div style="width: 100%; height: 100%; display: flex; justify-content: center; align-items: center; overflow: hidden;">
            <img id="viewedImage" style="max-width: 100%; max-height: 100%; object-fit: contain;">
        </div>
    </div>
</div>

<script src="js/web.js"></script>
<script>
    // 存储所有图片URL
    let allImages = [];
    let currentImageIndex = 0;
    
    // 初始化图片数组
    function initImageArray() {
        const imageLinks = document.querySelectorAll('.image-item');
        allImages = Array.from(imageLinks).map(link => {
            const onclickAttr = link.getAttribute('onclick');
            // 从onclick属性中提取图片URL
            const match = onclickAttr.match(/showpic\('([^']+)', event\)/);
            return match ? match[1] : '';
        }).filter(url => url); // 过滤空URL
    }
    
    // 关闭图片查看器
    document.getElementById('closeViewer').addEventListener('click', function() {
        document.getElementById('imageViewer').style.display = 'none';
    });
    
    // 显示上一张图片
    document.getElementById('prevImage').addEventListener('click', function() {
        if (allImages.length > 0) {
            currentImageIndex = (currentImageIndex - 1 + allImages.length) % allImages.length;
            document.getElementById('viewedImage').src = allImages[currentImageIndex];
        }
    });
    
    // 显示下一张图片
    document.getElementById('nextImage').addEventListener('click', function() {
        if (allImages.length > 0) {
            currentImageIndex = (currentImageIndex + 1) % allImages.length;
            document.getElementById('viewedImage').src = allImages[currentImageIndex];
        }
    });
    
    // 显示图片查看器
    function showpic(imgUrl, event) {
        event.preventDefault();
        event.stopPropagation();
        
        // 确保图片数组已初始化
        if (allImages.length === 0) {
            initImageArray();
        }
        
        // 找到当前图片的索引
        currentImageIndex = allImages.indexOf(imgUrl);
        if (currentImageIndex === -1) {
            currentImageIndex = 0;
        }
        
        const viewer = document.getElementById('imageViewer');
        const viewedImg = document.getElementById('viewedImage');
        viewedImg.src = imgUrl;
        viewer.style.display = 'flex';
    }
    
    // 当页面加载完成后初始化
    window.addEventListener('load', function() {
        initImageArray();
    });
function generateVideo(imgUrl, event) {
        event.preventDefault();
        event.stopPropagation();
        // 跳转到 02ti2v.php 并传递图片 URL 参数
        window.location.href = '02ti2v.php?img=' + encodeURIComponent(imgUrl);
      }
      
function optimizeImage(imgUrl, event) {
        event.preventDefault();
        event.stopPropagation();
        // 跳转到 02ti2v.php 并传递图片 URL 参数
        window.location.href = '01ti2i.php?img=' + encodeURIComponent(imgUrl);
      }


function updateInfoBox(img, imageName) {
  const container = img.closest('.image-item');
  const infoBox = container.querySelector('.image-info-box');
  if (!infoBox) return;

  const width = img.naturalWidth || 0;
  const height = img.naturalHeight || 0;

  // 保存宽高到 dataset
  img.dataset.imgWidth = width;
  img.dataset.imgHeight = height;

  infoBox.innerHTML = `
    名称: ${imageName}<br>
    宽度: ${width}px<br>
    高度: ${height}px
  `;
}


function digiPerson(img, imgUrl, event) {
  // ✅ 修正：打印正确的 dataset 名字
  console.log(img, img.dataset.imgWidth, img.dataset.imgHeight);

  event.preventDefault();
  event.stopPropagation();

  // 读取 updateInfoBox 存入的宽高
  const imgWidth = img.dataset.imgWidth;
  const imgHeight = img.dataset.imgHeight;

  const form = document.createElement('form');
  form.method = 'post';
  form.action = '00gen.php';

  // img url
  const inputUrl = document.createElement('input');
  inputUrl.type = 'hidden';
  inputUrl.name = 'pic';
  inputUrl.value = imgUrl;

  // 宽度 → image_width
  const inputW = document.createElement('input');
  inputW.type = 'hidden';
  inputW.name = 'image_width';
  inputW.value = imgWidth;

  // 高度 → image_height
  const inputH = document.createElement('input');
  inputH.type = 'hidden';
  inputH.name = 'image_height';
  inputH.value = imgHeight;

  form.appendChild(inputUrl);
  form.appendChild(inputW);
  form.appendChild(inputH);

  document.body.appendChild(form);
  form.submit();  // 你注释掉就不会提交
}




function deleteImage(imgUrl, event) {
  event.stopPropagation();
  event.preventDefault();

  const imageItem = event.target.closest('.image-item');
  if (!imageItem) return;

  if (!confirm("确认删除该图片吗？")) return;

  // 获取图片元素
  const img = imageItem.querySelector('img');
  if (!img) return;

  // 请求删除  到这里成功删除图片
  fetch('delete_file.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ img: imgUrl })
  })
  .then(res => res.json())
  .then(data => {
    console.log("🧾 后端返回:", data);

    if (data.status === "ok") {
      // ✅ 触发溶解动画
      img.classList.add('fade-out');

      // 等动画结束后替换为提示文字
      img.addEventListener('animationend', () => {
        imageItem.innerHTML = `
          <div class="deleted-overlay">
            <span>🗑️ 图片已删除</span>
          </div>
        `;
        imageItem.classList.add("deleted");
      }, { once: true });
    } else {
      alert("❌ 删除失败: " + data.msg);
    }
  })
  .catch(err => {
    console.error("请求异常:", err);
    alert("请求失败: " + err.message);
  });
}


</script>

