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
$imageFolder = 'D:/comfyui/output/dhznt/pic';
$baseUrl = ''; 
$usernamePrefix = $username ? $username . '_' : '';

// ====== 获取图片文件 ======
$imageFiles = getFiles($imageFolder, $baseUrl, $usernamePrefix);
?>

<style>
/* ✅ 图片方形容器样式 */


.image-gallery {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 10px;
  padding: 20px;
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

.image-item img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  object-position: top center;
  display: block;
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

<div class="webmain">
  <div class="image-info" id="image-info"></div>
  <div class="image-gallery">
<?php


foreach ($imageFiles as $image) {
    // 获取文件的名称
    $imageName = basename($image['local_path']);  // 确保传递的是文件路径字符串
    $imageUrl = str_replace('D:/comfyui/output', '../output', $image['path']);  // 替换路径
    $imageUrl = preg_replace('/^\/(.*)$/', '../output//$1', $imageUrl);  // 确保路径格式

    // 点击图片，放大显示图片
    echo '<a href="#" class="image-item">';


    // ✅ 工具栏（右上角）
    echo '<div class="image-toolbar">';     
    ?>
    <button title="图片优化" onclick="selectImage('<?php echo $imageUrl; ?>', event)">✨</button>
    <button title="删除图片" onclick="deleteMedia('<?php echo $imageUrl; ?>', event)">🗑️</button>
    </div>
<?php
    echo '<img src="' . $imageUrl . '" alt="' . htmlspecialchars($imageName) . '" onclick="selectImage(\'' . $imageUrl . '\', event)" onmouseover="updateInfoBox(this, \'' . $imageName . '\')">';
    echo '<div class="image-info-box"></div>';
    echo '</a>';
}
?>

  </div>
  </div>
    </div>
  
<script>
  // ✅ 选择图片函数
function selectImage(imageUrl, event) {
    // 阻止默认行为和事件冒泡
    if (event) {
        event.preventDefault();
        event.stopPropagation();
    }
    // 向父页面发送数据
    window.parent.postMessage(
        {action: "clicked", value: imageUrl, type: 'pic'},  
        "*"
    );
    console.log('console备份消息:', {action: "clicked", value: imageUrl, type: 'pic'});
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


