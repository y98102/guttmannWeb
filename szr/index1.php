<!DOCTYPE html>  
<html lang="zh">  
<head>  
    <meta charset="UTF-8">  
    <meta name="viewport" content="width=device-width, initial-scale=1.0">  
    <title>银行手机网站</title>  
    <link rel="stylesheet" href="styles.css">  
</head>  
<body>  

<header>  
    <div class="logo">银行Logo</div>  
    <nav>  
        <ul>  
            <li><a href="#">首页</a></li>  
            <li><a href="#">公司介绍</a></li>  
            <li><a href="#">企业文化</a></li>  
            <!-- 更多导航项 -->  
        </ul>  
    </nav>  
</header>  
  
<main>  
    <video id="video-player" autoplay>  
        <source src="./video/a.mp4" type="video/mp4">  
        您的浏览器不支持视频标签。  
    </video>  
    
    
    <div class="controls">
        <?php
        // 获取视频文件夹中的文件
        $videoFiles = glob("video/*.mp4"); // 根据你的需求修改文件类型
        foreach ($videoFiles as $file) {
            $fileName = basename($file);
            echo "<button onclick=\"playVideo('$fileName')\">播放视频 $fileName</button>";
        }
        ?>
        <button onclick="stopVideo()">停止视频</button>
    </div>

    <p class="video-description">这里是视频的描述或标题。</p>  
</main>  
  
<footer>  
    <p>版权所有 &copy; 2024 银行名称</p>  
    <p>安全服务 | 找回密码</p>  
</footer>  
  
</body>  
</html>
<script src="js.js"></script>
