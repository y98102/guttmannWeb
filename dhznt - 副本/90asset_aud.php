<?php
session_start();
$username = $_SESSION['username'] ?? 'guest';

// ====== 获取目录下音频文件 ======
// ====== 获取目录下音频文件（按时间由新到旧排列） ======
function getAudioFiles($dir, $usernamePrefix = '') {
    $files = [];

    if (!is_dir($dir)) return $files;

    $allFiles = scandir($dir);
    foreach ($allFiles as $file) {
        if ($file == '.' || $file == '..') continue;

        $filePath = $dir . '/' . $file;
        if (is_dir($filePath)) {
            // 递归扫描子文件夹
            $files = array_merge($files, getAudioFiles($filePath, $usernamePrefix));
        } else {
            if (preg_match('/\.(mp3|wav|flac|m4a|ogg)$/i', $file)) {
                if ($usernamePrefix && strpos($file, $usernamePrefix) !== 0) continue;
                $files[] = $filePath;
            }
        }
    }

    // ✅ 按文件修改时间由新到旧排序
    usort($files, function($a, $b) {
        return filemtime($b) <=> filemtime($a);
    });

    return $files;
}

// ====== 配置部分 ======
$audioFolder = 'D:/comfyui/output/dhznt/audio';
$usernamePrefix = $username ? $username . '_' : '';

// ====== 获取音频文件 ======
$audioFiles = getAudioFiles($audioFolder, $usernamePrefix);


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
/* 音频画廊样式 */
.audio-gallery {
  display: grid;
  grid-template-columns: repeat(4, 1fr); /* 每行 4 个 */
  gap: 20px;
  padding: 40px;
  max-width: 1200px;
  margin: 0 auto;
}

/* 音频容器 */
.audio-item {
  position: relative;
  border: 1px solid #ddd;
  border-radius: 8px;
  padding: 20px;
  background: #f5f5f5;
  transition: all 0.3s ease-out;
  -webkit-transition: all 0.3s ease-out;
  -moz-transition: all 0.3s ease-out;
  -ms-transition: all 0.3s ease-out;
  -o-transition: all 0.3s ease-out;
  min-height: 180px;
  display: flex;
  flex-direction: column;
}

/* 音频悬停效果 */
.audio-item:hover {
  transform: translateY(-5px);
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
  transition: all 0.3s ease-out;
  -webkit-transition: all 0.3s ease-out;
  -moz-transition: all 0.3s ease-out;
  -ms-transition: all 0.3s ease-out;
  -o-transition: all 0.3s ease-out;
}

/* 工具栏（右上角） */
.audio-toolbar {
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

.audio-item:hover .audio-toolbar {
  opacity: 1;
}

/* 工具栏按钮 */
.audio-toolbar button {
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

.audio-toolbar button:hover {
  background-color: #3f382e;
  transform: scale(1.1);
  transition: all 0.3s ease-out;
  -webkit-transition: all 0.3s ease-out;
  -moz-transition: all 0.3s ease-out;
  -ms-transition: all 0.3s ease-out;
  -o-transition: all 0.3s ease-out;
}

/* 音频播放器样式 */
.audio-item audio {
  width: 100%;
  margin-top: 20px;
  margin-bottom: 10px;
  flex-grow: 1;
}

/* 信息框 */
.audio-info-box {
  margin-top: 10px;
  font-size: 14px;
  color: #333;
  font-family: 'Montserrat', sans-serif;
  line-height: 1.4;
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

.media-fade-leave, .fade-out {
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

@keyframes fadeIn {
  from { opacity: 0; }
  to { opacity: 1; }
}

.audio-item.deleted {
  background: #f6f6f6;
  border: 1px dashed #888;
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

/* 响应式布局 */
@media only screen and (max-width: 991px) {
  .audio-gallery {
    grid-template-columns: repeat(3, 1fr);
    padding: 20px;
  }
}

@media only screen and (max-width: 768px) {
  .audio-gallery {
    grid-template-columns: repeat(2, 1fr);
    padding: 15px;
    gap: 15px;
  }
  
  .page-title h1 {
    font-size: 30px;
  }
  
  .audio-item {
    min-height: 160px;
    padding: 15px;
  }
}

@media only screen and (max-width: 480px) {
  .audio-gallery {
    grid-template-columns: 1fr;
    padding: 10px;
    gap: 10px;
  }
  
  .page-title h1 {
    font-size: 24px;
  }
  
  .audio-item {
    min-height: 140px;
    padding: 12px;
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
                    <li class="nav-item"><a class="nav-link active" href="90asset_aud.php">我的音频</a></li>
                    <li class="nav-item"><a class="nav-link" href="90asset_mov.php">我的视频</a></li>
                    <li class="nav-item"><a class="nav-link" href="#"><?php echo $_SESSION['username']?></a></li>
                    <li class="nav-item"><a class="nav-link" href="logout.php">退出</a></li>
                </ul>
            </div>
        </nav>
    </div>
</header>

<div class="section white1">
    <div class="container">
       
        <div class="audio-gallery">
<?php
foreach ($audioFiles as $audio) {
    $audioUrl = str_replace('D:/comfyui/output/', '../output/', $audio);
    $audioName = basename($audio);
?>
  <div class="audio-item">
    <div class="audio-toolbar">
      <button title="优化音频" onclick="optimizeAudio('<?php echo $audioUrl; ?>', event)">✨</button>
      <button title="删除音频" onclick="deleteMedia('<?php echo $audioUrl; ?>', event)">🗑️</button>
    </div>
    <audio controls preload="metadata">
      <source src="<?php echo htmlspecialchars($audioUrl); ?>" type="audio/mpeg">
      您的浏览器不支持音频播放。
    </audio>
    <div class="audio-info-box"><?php echo htmlspecialchars($audioName); ?></div>
  </div>
<?php } ?>
</div>

<?php include('footer.php'); ?>

<script>
// ✅ 删除媒体文件函数（支持音频/视频/图片）— 淡出后保留“已删除”框（与 90asset_pic 对齐，含兜底）
function deleteMedia(mediaUrl, event) {
  event.stopPropagation();
  event.preventDefault();

  const mediaItem = event.target.closest('.audio-item, .video-item, .pic-item, .media-item');
  if (!mediaItem) return;

  const media = mediaItem.querySelector('audio, video, img');
  if (!confirm("确认删除该文件吗？")) return;

  fetch('delete_media.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ media: mediaUrl })
  })
  .then(res => res.json())
  .then(data => {
    if (data.status !== "ok") {
      alert("❌ 删除失败: " + (data.msg || '未知错误'));
      return;
    }

    // 暂停音/视频，避免播放中的报错或卡顿
    if (media && (media.tagName === 'AUDIO' || media.tagName === 'VIDEO')) {
      try { media.pause(); } catch(e) {}
    }

    // 锁定容器高度，避免淡出后塌陷
    const rect = mediaItem.getBoundingClientRect();
    mediaItem.style.height = rect.height + 'px';
    mediaItem.style.minHeight = rect.height + 'px';
    if (getComputedStyle(mediaItem).position === 'static') {
      mediaItem.style.position = 'relative';
    }

    // 监听动画结束（并加兜底定时器）
    let ended = false;
    const cleanupAndShowBox = () => {
      if (ended) return;
      ended = true;
      mediaItem.removeEventListener('animationend', onEnd);

      // 构建“已删除”占位盒
      const box = document.createElement('div');
      box.className = 'deleted-box'; // 用块级盒子保证能看见
      box.innerHTML = '<span>🗑️ 已删除</span>';

      mediaItem.innerHTML = '';
      mediaItem.appendChild(box);
      mediaItem.classList.add('deleted'); // 虚线边框/灰底等样式

      // 如需恢复自适应高度，下一帧解除固定高度
      // requestAnimationFrame(() => { mediaItem.style.height = ''; mediaItem.style.minHeight = ''; });
    };

    const onEnd = () => cleanupAndShowBox();
    mediaItem.addEventListener('animationend', onEnd, { once: true });

    // 兜底：若 animationend 未触发（类名不匹配/动画名缺失等），300ms 后也显示占位框
    const fallbackTimer = setTimeout(cleanupAndShowBox, 350);

    // 强制回流，确保下面加类能触发动画
    void mediaItem.offsetWidth;

    // 触发容器淡出动画（确保 CSS 有对应选择器）
    mediaItem.classList.add('media-fade-leave'); // 推荐：与你的 pic 动画同名
    mediaItem.classList.add('fade-out');         // 兼容旧命名

    // 若你 CSS 里没有上述类（紧急兜底：用过渡实现一次淡出）
    if (getComputedStyle(mediaItem).animationName === 'none') {
      mediaItem.style.transition = mediaItem.style.transition || 'opacity .28s ease, transform .28s ease, filter .28s ease';
      mediaItem.style.opacity = '0';
      mediaItem.style.transform = 'scale(.98)';
      mediaItem.style.filter = 'blur(2px)';
    }

    // 清理兜底计时器（在真正结束里执行）
    mediaItem.addEventListener('animationend', () => clearTimeout(fallbackTimer), { once: true });
  })
  .catch(err => alert("请求失败: " + err.message));
}



</script>
