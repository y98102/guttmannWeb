<?php
$_SESSION['username']="test";
// 设置 Content-Type 为 HTML
header('Content-Type: text/html; charset=UTF-8');

// 获取指定目录及其子文件夹中的所有文件路径
function getFiles($dir) {
    $files = [];

    // 检查目录是否存在
    if (!is_dir($dir)) {
        echo "目录不存在: " . $dir;
        return $files;
    }

    $allFiles = scandir($dir);  // 获取目录下的所有文件和子目录
    foreach ($allFiles as $file) {
        // 排除特殊目录 '.' 和 '..'
        if ($file == '.' || $file == '..') {
            continue;
        }

        $filePath = $dir . '/' . $file;  // 获取文件或子目录的完整路径
        if (is_dir($filePath)) {
            // 如果是目录，递归遍历
            $files = array_merge($files, getFiles($filePath));
        } else {
            // 如果是文件，检查是否是图片文件（可以扩展其他格式）
            if (preg_match('/\.(jpg|jpeg|png|gif)$/i', $file)) {
                $files[] = $filePath;  // 将图片文件添加到数组
            }
        }
    }
    return $files;
}

// 新增：获取视频文件（与 getFiles 类似，只是后缀不同）
function getVideos($dir) {
    $files = [];
    if (!is_dir($dir)) return $files;

    $allFiles = scandir($dir);
    foreach ($allFiles as $file) {
        if ($file == '.' || $file == '..') continue;

        $filePath = $dir . '/' . $file;
        if (is_dir($filePath)) {
            $files = array_merge($files, getVideos($filePath));
        } else {
            if (preg_match('/\.(mp4|webm|mov|m4v|avi|mkv)$/i', $file)) {
                $files[] = $filePath;
            }
        }
    }
    return $files;
}


// 设置资源文件夹路径为绝对路径
$imageFolder = 'D:/AiM/ComfyUI-aki-20240925stb/output/';  // 你的资源存放目录（图/视频都在这里）

// 根据 ?type= 控制显示（默认 image）
$type = isset($_GET['type']) ? strtolower($_GET['type']) : 'image';
if (!in_array($type, ['image','video'])) $type = 'image';

// 获取文件
if ($type === 'video') {
    $files = getVideos($imageFolder);
} else {
    $files = getFiles($imageFolder); // 复用你原来的获取图片函数
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>标准营销员</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="css/style.css" rel="stylesheet" type="text/css" />
    <link href="css/reset.css" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" type="text/css" href="css/idangerous.swiper.css">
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
.image-gallery {
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
  max-height: 80vh; /* 设置最大高度为屏幕高度的 80% */
  overflow-y: auto; /* 当内容超出时启用垂直滚动 */
}

.image-gallery a {
  width: calc(20% - 10px);  /* 每行最多5张，计算图片宽度 */
  height: auto;  /* 保持图片比例 */
  object-fit: contain;  /* 确保图片按照原比例显示 */
}

.image-gallery img {
  border:solid 1px black;
}

    /* 用于显示图片的详细信息 */
    .image-info {
      display: none;
      position: fixed;
      background-color: rgba(0, 0, 0, 0.7);
      color: white;
      padding: 10px;
      border-radius: 5px;
      z-index: 1000;
    }
  </style>
</head>
<body>

<div class="smallest-screen"></div>
<!--<div class="nav_handle"><em class="middle_holder"></em><b class="middle"><i class="l_1"></i><i class="l_2"></i></b></div>-->

<div class="webmain">
    


    <div class="header">
        <div>
            <a href="#"><div class="logo"><img src=""></div></a>
            <div class="nav_handle"><em class="middle_holder"></em><b class="middle"><i class="l_1"></i><i class="l_2"></i></b></div>

            <div class="inmuen">

                 <ul>
                  <input type="text" placeholder="搜索" style="border:1px solid white">
                    <a href="?type=image"><li>图片</li></a>
                    <a href="?type=video"><li>视频</li></a>

                    

                    <a href="#"><li><?php echo $_SESSION['username']?></a> <a href="logout.php">[退出]</a></li>
                    <div class="clean"></div>
                </ul>
            </div>
            <div class="clean"></div>
        </div>
    </div>
          <div class="image-info" id="image-info"></div>

         <div class="image-gallery">
  <?php if ($type === 'video'): ?>
    <?php foreach ($files as $video): 
        $videoUrl = str_replace('D:/AiM/ComfyUI-aki-20240925stb/output/', '../comfyui/ComfyUI-aki-20240925stb/output/', $video);
        $videoName = basename($video);
    ?>
      <a href="#" >
        <video src="<?php echo $videoUrl; ?>" controls preload="metadata" style="width:100%;display:block;border:1px solid #000;"></video>
      </a>
    <?php endforeach; ?>
  <?php else: ?>
    <?php foreach ($files as $image): 
        $imageUrl = str_replace('D:/AiM/ComfyUI-aki-20240925stb/output/', '../comfyui/ComfyUI-aki-20240925stb/output/', $image);
        $imageName = basename($image);
    ?>
      <a href="<?php echo $imageUrl; ?>" >
        <img src="<?php echo $imageUrl; ?>" alt="Image"
             onmouseover="showImageInfo(event, '<?php echo $imageName; ?>', this)"
             onmouseout="hideImageInfo()">
      </a>
    <?php endforeach; ?>
  <?php endif; ?>
</div>



    <div class="footer">

            <div class="banq">Copyright © 2024 深圳市融易达科技有限公司. 保留所有权利。</div>
            <form id="myForm" action="1movement.php" method="post">
                <!-- 隐藏输入字段 -->
                <input type="text" id="pic" name="pic" value="">

    </form>
        </div>
    </div>


    <div class="page-down"><i class="fa fa-angle-up"></i></div>
    <script type="text/javascript" src="js/web.js"></script>
      <script>
        function submitform(vl, event) {
            event.preventDefault(); // 阻止 <a> 标签默认行为
            document.getElementById('pic').value = vl;
            document.getElementById('myForm').submit();
        }


        // 当鼠标悬停在图片上时显示图片信息
        function showImageInfo(event, imageName, imageElement) {
          var infoBox = document.getElementById('image-info');

          // 获取图片的宽度和高度
          var width = imageElement.naturalWidth;
          var height = imageElement.naturalHeight;

          // 显示图片信息
          infoBox.innerHTML = "名称: " + imageName + "<br>宽度: " + width + "px<br>高度: " + height + "px";
          infoBox.style.display = "block";
          infoBox.style.left = event.pageX + 10 + "px";  // X轴位置
          infoBox.style.top = event.pageY + 10 + "px";   // Y轴位置
        }

        // 当鼠标离开图片时隐藏图片信息
        function hideImageInfo() {
          var infoBox = document.getElementById('image-info');
          infoBox.style.display = "none";
        }
      </script>
</div><!-- web main end -->

</body>
</html>