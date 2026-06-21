<?php
// 引入 auth.php 文件，进行认证检查
include('auth.php');
//--------------------------------实例权限控制点-------------------------
$permission_thispage = 2;//-----------------------权限级别
if (!isset($_SESSION['instance']) or $_SESSION['permission'] < $permission_thispage){
    header("Location: instance.php?source=" . basename($_SERVER['PHP_SELF']));
    exit;
}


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

// 设置图片文件夹路径为绝对路径
$imageFolder = 'D:/comfyui/old_file/pic';


// 获取所有图片文件路径
$imageFiles = getFiles($imageFolder);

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
            标准版营销员实例
        </div>
        
    </div>

    <div class="header">
        <div>
            <div class="inmuen">
                
                <ul style="z-index: 999;">

                    <li><a href="index.php">首页</a></li>
                    <li><a href="00standard.php">形象库</a></li>
                    <li><a href="00tts.php">声音生成</a></li>                  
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
  <div class="image-info" id="image-info"></div>

          <div class="image-gallery">
            <?php
              // 遍历图片文件并展示
              foreach ($imageFiles as $image) {
                  // 将绝对路径转化为虚拟路径
                  // 假设虚拟目录路径为 http://127.0.0.1:7710/pic/
                  $imageUrl = str_replace($imageFolder, '../comfyui/old_file/pic', $image);
                  $imageName = basename($image);  // 获取图片的文件名
                  echo '<a href="#" onclick="submitform(\'' . $imageUrl  . '\', event)">
      <img src="' . $imageUrl . '" alt="Image"
      onmouseover="showImageInfo(event, \'' . $imageName . '\', this)"
      onmouseout="hideImageInfo()"></a>';

              }
            ?>
          </div>


    <div class="footer">

            <div class="banq">中国移动通信集团广东有限公司佛山分公司荣誉出品</div>
            <form id="myForm" action="00gen.php" method="post">
                <!-- 隐藏输入字段 -->
                <input type="hidden" id="pic" name="pic" value="">
                <!-- 添加图片宽度和高度隐藏字段 -->
                <input type="hidden" id="image_width" name="image_width" value="">
                <input type="hidden" id="image_height" name="image_height" value="">

    </form>
        </div>
    </div>


    <div class="page-down"><i class="fa fa-angle-up"></i></div>
    <script type="text/javascript" src="js/web.js"></script>
      <script>
        function submitform(vl, event) {
            event.preventDefault(); // 阻止 <a> 标签默认行为
            document.getElementById('pic').value = vl;
            
            // 创建一个Image对象来获取原始图片尺寸
            const img = new Image();
            img.onload = function() {
                // 设置图片宽度和高度到隐藏字段
                document.getElementById('image_width').value = this.width;
                document.getElementById('image_height').value = this.height;
                // 提交表单
                document.getElementById('myForm').submit();
            };
            img.src = vl;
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