<?php
// 用户认证
include('auth.php');

$username = $_SESSION['username'] ?? '';  // 当前登录用户名
header('Content-Type: text/html; charset=UTF-8');

// ====== 获取目录下视频文件 ======
function getFiles($dir, $baseUrl, $usernamePrefix = '') {
    $files = [];

    if (!is_dir($dir)) {
        echo "目录不存在: " . htmlspecialchars($dir);
        return $files;
    }

    $allFiles = scandir($dir);
    foreach ($allFiles as $file) {
        if ($file == '.' || $file == '..') continue;

        $filePath = $dir . '/' . $file;

        if (is_dir($filePath)) {
            // 递归扫描子文件夹
            $files = array_merge($files, getFiles($filePath, $baseUrl, $usernamePrefix));
        } else {
            // 只保留视频文件
            if (preg_match('/\.(mp4|mov|avi|wmv|flv|webm)$/i', $file)) {
                // ✅ 如果有用户名前缀，只保留以该前缀开头的文件
                if ($usernamePrefix && strpos($file, $usernamePrefix) !== 0) {
                    continue;
                }

                // 转换为网页访问路径
                $webPath = str_replace(
                    ['D:/comfyui/output', '\\'],
                    ['', '/'],
                    $filePath
                );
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
    return $files;
}

// ====== 配置部分 ======
$videoFolder ='D:/comfyui/output/sty/video/';
$baseUrl = ''; 
$usernamePrefix = $username ? $username . '_' : '';

// ====== 获取视频文件 ======
$videoFiles = getFiles($videoFolder, $baseUrl, $usernamePrefix);



// 3. 每页显示数量
$perPage = 16;

// 4. 计算总页数
$totalVideos = count($videoFiles);
$totalPages = ceil($totalVideos / $perPage);

// 5. 当前页（从 URL ?page= 获取，没有就默认第1页）
$currentPage = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
if ($currentPage > $totalPages) $currentPage = $totalPages;

// 6. 当前页的视频切片
$offset = ($currentPage - 1) * $perPage;
$displayVideos = array_slice($videoFiles, $offset, $perPage);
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
.fade-out {
  animation: fadeOutAnimation 1s forwards;
}

@keyframes fadeOutAnimation {
  from {
    opacity: 1;
  }
  to {
    opacity: 0;
  }
}

.deleted-overlay {
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  font-size: 20px;
  color: white;
  background: rgba(0, 0, 0, 0.5);
  padding: 10px;
  border-radius: 5px;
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
<div class="webmain">
  <div class="tags">
    
    <!-- ✅ 分页栏（右上） -->
<div class="pagination1 pagination1-top">
  <?php if ($currentPage > 1): ?>
    <a href="?page=<?php echo $currentPage - 1; ?>">上一页</a>
  <?php else: ?>
    <span class="disabled">上一页</span>
  <?php endif; ?>
  <span>第 <?php echo $currentPage; ?> / <?php echo $totalPages; ?> 页</span>

  <?php if ($currentPage < $totalPages): ?>
    <a href="?page=<?php echo $currentPage + 1; ?>">下一页</a>  共有<?php echo $totalVideos; ?> 个视频
  <?php else: ?>
    <span class="disabled">下一页</span>
  <?php endif; ?>
</div>
  </div>
<div class="video-gallery">


<?php 
foreach ($displayVideos as $video) {
  $videoName = basename($video['local_path']); 
  $videoUrl = str_replace('D:/comfyui/output', '../output', $video['path']);
  $videoUrl = preg_replace('/^\/(.*)$/', '../output//$1', $videoUrl);  // 确保路径格式

?>
    <div class="video-item">
        <div class="video-toolbar">
            <button title="制作数字人" onclick="digiPerson('<?php echo $videoUrl; ?>', event)">🧍</button>
            <button title="视频生成" onclick="generateVideo('<?php echo $videoUrl; ?>', event)">🎬</button>
            <button title="视频优化" onclick="optimizeVideo('<?php echo $videoUrl; ?>', event)">✨</button>
            <button title="删除视频" onclick="deleteVideo('<?php echo $videoUrl; ?>', event)">🗑️</button>
        </div>
        <video src="<?php echo htmlspecialchars($videoUrl); ?>" preload="metadata" muted></video>

        <!--div class="video-info-box"><php echo htmlspecialchars($videoName); ?></div-->
    </div>
<?php } 
include('footer.php');
?>
</div>

<!-- ✅ 视频播放弹窗容器 -->
<div id="videoOverlay" class="video-overlay" style="display: none;">
  <div class="video-popup">
    <!-- 关闭按钮 -->
    <button class="close-btn" onclick="closePopupVideo()">×</button>

    <video id="popupVideo" controls autoplay></video>
  </div>
</div>



</body>
</html>
<script>

function closePopupVideo() {
  const overlay = document.getElementById("videoOverlay");
  const popupVideo = document.getElementById("popupVideo");
  popupVideo.pause();
  overlay.style.display = "none";
  popupVideo.src = "";
}


document.addEventListener("DOMContentLoaded", () => {
  const overlay = document.getElementById("videoOverlay");
  const popupVideo = document.getElementById("popupVideo");

  // 监听每个小视频点击
  document.querySelectorAll(".video-item video").forEach(video => {
    video.addEventListener("click", () => {
      popupVideo.src = video.src;
      popupVideo.muted = false;
      popupVideo.currentTime = 0;
      overlay.style.display = "flex";
      popupVideo.play();
    });
  });

  // 点击遮罩关闭弹窗
  overlay.addEventListener("click", (e) => {
    if (e.target === overlay) {
      popupVideo.pause();
      overlay.style.display = "none";
      popupVideo.src = "";
    }
  });
});


// 删除视频函数（溶解效果）
function deleteVideo(videoUrl, event) {
  event.stopPropagation();
  event.preventDefault();

  const videoItem = event.target.closest('.video-item');
  const vid = videoItem.querySelector('video');

  if (!confirm("确认删除该视频吗？")) return;

  fetch('delete_media.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ media: videoUrl })
  })
  .then(res => res.json())
  .then(data => {
    if (data.status === "ok") {
      // 添加溶解效果
      vid.classList.add('fade-out');
      
      // 监听动画结束
      vid.addEventListener('animationend', () => {
        // 替换视频内容，显示删除提示
        videoItem.innerHTML = '<div class="deleted-overlay"><span>🗑️ 视频已删除</span></div>';
        videoItem.classList.add("deleted");
      }, { once: true });
    } else {
      alert("❌ 删除失败: " + data.msg);
    }
  })
  .catch(err => alert("请求失败: " + err.message));
}


// 选择所有视频元素
document.querySelectorAll('.video-item video').forEach(video => {
  // 鼠标移入：播放
  video.addEventListener('mouseenter', () => {
    video.currentTime = 0; // 每次从头播放（可选）
    video.play();
  });

  // 鼠标移出：暂停并重置
  video.addEventListener('mouseleave', () => {
    video.pause();
    video.currentTime = 0; // 恢复到起点（可选）
  });
});
</script>

