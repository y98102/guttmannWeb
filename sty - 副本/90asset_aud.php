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
$audioFolder = 'D:/comfyui/output/sty/audio/';
$usernamePrefix = $username ? $username . '_' : '';

// ====== 获取音频文件 ======
$audioFiles = getAudioFiles($audioFolder, $usernamePrefix);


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
.audio-gallery {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 15px;
  padding: 20px;
  width: 90%;
  left: 5%;
  top: 22vh;
  position: absolute;
  bottom: 10vh;
  overflow-y: auto;
}
.audio-gallery::-webkit-scrollbar { display: none; }

.audio-item {
  position: relative;
  border: 1px solid #444;
  border-radius: 8px;
  padding: 15px;
  transition: transform .2s ease;
  height:15vh
}
.audio-item:hover {
  transform: scale(1.02);
}
.audio-toolbar {
  position: absolute;
  top: 6px;
  right: 6px;
  display: flex;
  gap: 4px;
  opacity: 0;
  transition: opacity .2s;
  z-index: 10;
}
.audio-item:hover .audio-toolbar {
  opacity: 1;
}
.audio-toolbar button {
  cursor: pointer;
  background: rgba(255,255,255,0.15);
  border: none;
  color: #fff;
  border-radius: 4px;
  padding: 4px 6px;
  font-size: 14px;
}
.audio-toolbar button:hover {
  background: rgba(255,255,255,0.3);
}

.audio-item audio {
  width: 100%;
  outline: none;
  margin-top: 25px;
}

.audio-info-box {
  position: absolute;
  bottom: 8px;
  right: 8px;
  background: rgba(0,0,0,0.6);
  color: #fff;
  font-size: 13px;
  padding: 4px 8px;
  border-radius: 6px;
  pointer-events: none;
}

/* 外层容器用于承载动画和覆盖提示 */
.audio-item { position: relative; }

/* 与 pic 一致的溶解动画：轻微缩小 + 透明 + 模糊 */
.media-fade-leave {
  animation: mediaFadeOut .28s ease forwards;
}
@keyframes mediaFadeOut {
  from { opacity: 1; transform: scale(1); filter: blur(0); }
  to   { opacity: 0; transform: scale(.98); filter: blur(2px); }
}

/* 删除后的提示覆盖层 */
.deleted-overlay{
  position:absolute; inset:0;
  display:grid; place-items:center;
  background:rgba(0,0,0,.5); color:#fff;
  border-radius:8px;
  opacity:0; animation: overlayIn .18s .1s ease forwards;
}
@keyframes overlayIn {
  from { opacity:0; transform: scale(.98); }
  to   { opacity:1; transform: scale(1); }
}

.audio-item.deleted{
  background:#f6f6f6; border:1px dashed #c9c9c9;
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
