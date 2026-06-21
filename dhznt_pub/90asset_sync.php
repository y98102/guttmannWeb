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
            // 只保留视频文件且文件名包含"audio"
            if (preg_match('/\.(mp4|mov|avi|wmv|flv|webm)$/i', $file) && stripos($file, '-audio') !== false) {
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
$videoFolder ='D:/comfyui/output/dhznt/sync/';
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
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Montserrat:100,200,300,400,600,700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Playfair+Display:400,400i,700,700i,900,900i&display=swap" rel="stylesheet">
    <!-- CSS -->
    <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css"/>
    <link rel="stylesheet" type="text/css" href="css/style.css" />
    <link rel="stylesheet" type="text/css" href="css/az-styles.css" />
    <link rel="stylesheet" type="text/css" href="css/animate.css">
    <link rel="stylesheet" type="text/css" href="css/aos.css">
    <link rel="stylesheet" type="text/css" href="css/slick.css">
    <link rel="stylesheet" type="text/css" href="css/slick-theme.css">
    <link rel="stylesheet" href="css/form.css">
    <!-- FontAwesome -->
    <script src="https://kit.fontawesome.com/747940bb1c.js"></script>
    <script type="text/javascript" src="js/jquery-1.10.1.min.js"></script>
<style>
/* 视频画廊样式 */
.video-gallery {
  display: grid;
  grid-template-columns: repeat(4, 1fr); /* 每行 4 个 */
  gap: 20px;
  padding: 40px;
  max-width: 1200px;
  margin: 0 auto;
}

/* 视频容器 */
.video-item {
  position: relative;
  display: block;
  width: 100%;
  aspect-ratio: 1/1;
  overflow: hidden;
  background: #f5f5f5;
  border-radius: 8px;
  border: 1px solid #ddd;
  transition: all 0.3s ease-out;
  -webkit-transition: all 0.3s ease-out;
  -moz-transition: all 0.3s ease-out;
  -ms-transition: all 0.3s ease-out;
  -o-transition: all 0.3s ease-out;
}

/* 视频悬停效果 */
.video-item:hover {
  transform: translateY(-5px);
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
  transition: all 0.3s ease-out;
  -webkit-transition: all 0.3s ease-out;
  -moz-transition: all 0.3s ease-out;
  -ms-transition: all 0.3s ease-out;
  -o-transition: all 0.3s ease-out;
}

/* 视频样式 */
.video-item video {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: all 0.3s ease-out;
  -webkit-transition: all 0.3s ease-out;
  -moz-transition: all 0.3s ease-out;
  -ms-transition: all 0.3s ease-out;
  -o-transition: all 0.3s ease-out;
}

/* 工具栏（右上角） */
.video-toolbar {
  position: absolute;
  top: 10px;
  right: 10px;
  display: flex;
  gap: 8px;
  opacity: 0;
  transition: opacity 0.3s ease-out;
  -webkit-transition: opacity 0.3s ease-out;
  -moz-transition: opacity 0.3s ease-out;
  -ms-transition: opacity 0.3s ease-out;
  -o-transition: opacity 0.3s ease-out;
  z-index: 10;
}

.video-item:hover .video-toolbar {
  opacity: 1;
}

/* 工具栏按钮 */
.video-toolbar button {
  background-color: rgba(0, 0, 0, 0.8);
  color: white;
  border: none;
  width: 32px;
  height: 32px;
  border-radius: 6px;
  font-size: 16px;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: all 0.3s ease-out;
  -webkit-transition: all 0.3s ease-out;
  -moz-transition: all 0.3s ease-out;
  -ms-transition: all 0.3s ease-out;
  -o-transition: all 0.3s ease-out;
}

.video-toolbar button:hover {
  background-color: #3f382e;
  transform: scale(1.1);
  transition: all 0.3s ease-out;
  -webkit-transition: all 0.3s ease-out;
  -moz-transition: all 0.3s ease-out;
  -ms-transition: all 0.3s ease-out;
  -o-transition: all 0.3s ease-out;
}

/* 溶解动画 */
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
  background: rgba(63, 56, 46, 0.85);
  color: #fff;
  font-size: 16px;
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 8px;
  opacity: 0;
  animation: fadeIn 0.4s 0.3s forwards;
  font-family: 'Montserrat', sans-serif;
  font-weight: 500;
}

.video-item.deleted {
  border: 1px dashed #888;
  background: #222;
}

@keyframes fadeIn {
  from { opacity: 0; }
  to { opacity: 1; }
}

/* 页面标题 */
.page-title {
  text-align: center;
  padding: 40px 0 20px;
  font-family: 'Montserrat', sans-serif;
}

.page-title h1 {
  font-size: 40px;
  font-weight: 600;
  color: #3f382e;
  margin-bottom: 20px;
  text-transform: uppercase;
  letter-spacing: 2px;
}

/* 分页样式 */
.pagination1 {
  display: flex;
  justify-content: center;
  align-items: center;
  margin: 20px 0;
  font-family: 'Montserrat', sans-serif;
}

.pagination1 a, .pagination1 span {
  padding: 8px 16px;
  margin: 0 5px;
  border-radius: 6px;
  text-decoration: none;
  color: #3f382e;
  transition: all 0.3s ease-out;
}

.pagination1 a:hover {
  background-color: #3f382e;
  color: white;
}

.pagination1 .disabled {
  opacity: 0.5;
  cursor: not-allowed;
}

/* 视频播放弹窗 */
.video-overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background-color: rgba(0, 0, 0, 0.9);
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 1000;
}

.video-popup {
  position: relative;
  width: 80vw;
  max-width: 1000px;
}

.video-popup .close-btn {
  position: absolute;
  top: 20px;
  right: 20px;
  background: rgba(0, 0, 0, 0.7);
  border: 2px solid white;
  color: white;
  font-size: 24px;
  cursor: pointer;
  z-index: 1001;
  width: 40px;
  height: 40px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
}

.video-popup video {
  width: 100%;
  max-height: 80vh;
  object-fit: contain;
}

/* 响应式布局 */
@media only screen and (max-width: 991px) {
  .video-gallery {
    grid-template-columns: repeat(3, 1fr);
    padding: 20px;
  }
}

@media only screen and (max-width: 768px) {
  .video-gallery {
    grid-template-columns: repeat(2, 1fr);
    padding: 15px;
    gap: 15px;
  }
  
  .page-title h1 {
    font-size: 30px;
  }
}

@media only screen and (max-width: 480px) {
  .video-gallery {
    grid-template-columns: 1fr;
    padding: 10px;
    gap: 10px;
  }
  
  .page-title h1 {
    font-size: 24px;
  }
  
  .video-popup {
    width: 95vw;
    height: 70vh;
  }
}

</style>
</head>
<body class="white">

<header class="b-gold white">
    <div class="container"> 
        <nav class="navbar navbar-expand-lg navbar-light">
            <a class="navbar-brand logo" href="index.php">
                <img src="assets/img/cn_logo.png" alt="Exodus" class="img-fluid">
            </a>
            <button class="navbar-toggler first-button" type="button" data-toggle="collapse" 
                    data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" 
                    aria-expanded="false" aria-label="Toggle navigation">
                <span class="animated-icon"><span></span><span></span><span></span></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">首页</a></li>
                    <li class="nav-item"><a class="nav-link" href="90asset_pic.php">我的图片</a></li>
                    <li class="nav-item"><a class="nav-link" href="90asset_aud.php">我的音频</a></li>
                    <li class="nav-item"><a class="nav-link active" href="90asset_mov.php">我的视频</a></li>
                    <li class="nav-item"><a class="nav-link" href="#"><?php echo $_SESSION['username']?></a></li>
                    <li class="nav-item"><a class="nav-link" href="logout.php">退出</a></li>
                </ul>
            </div>
        </nav>
    </div>
</header>

<div class="section white1">
    <div class="container">
            <!-- 分页栏 -->
        <div class="pagination1">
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

