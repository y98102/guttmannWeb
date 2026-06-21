<?php
// PHP 部分：服务器端检查文件是否存在
$filePath = 'guttmann20250308131219_00001.mp4';
?>

<!DOCTYPE html>
<html lang="zh">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>视频加载进度</title>
    <style>
        /* CSS 样式 */
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #f0f0f0;
            margin: 0;
        }

        .progress-container {
            width: 80%;
            max-width: 600px;
            background-color: #ddd;
            border-radius: 20px;
            height: 30px;
            margin: 0 auto;
        }

        .progress-bar {
            height: 100%;
            width: 0;
            background-color: #4caf50;
            border-radius: 20px;
            text-align: center;
            line-height: 30px;
            color: white;
            font-weight: bold;
        }

        .video-container {
            visibility: hidden; /* 使用 visibility 代替 display */
            opacity: 0; /* 初始透明度为 0 */
            margin-top: 20px;
            text-align: center;
            transition: opacity 0.5s ease; /* 添加过渡效果 */
        }

        video {
            width: 100%;
            max-width: 600px;
        }
    </style>
</head>
<body>

    <div style="width:80%">
        <div id="logger">生成中</div>
    <div class="progress-container">
        <div id="progressBar" class="progress-bar">0%</div>
    </div>
    </div>
    <div id="videoContainer" class="video-container">

        <video id="videoPlayer" controls preload="auto">
            <source src="<?php echo $filePath ?>" type="video/mp4">

        </video>
    </div>

    <script>
        // JavaScript 部分
        let progress = 0;
        let progressInterval;
        let videoLoaded = false;

        // 更新进度条
        function updateProgressBar() {
            if (progress < 95) {
                progress += 1;
                document.getElementById('progressBar').style.width = progress + '%';
                document.getElementById('progressBar').innerText = progress + '%';
            }
            if (progress === 95) {
                checkFileExistence();
            }
        }

        // 停止进度条
        function stopProgressBar() {
            clearInterval(progressInterval);
        }

        // 检查视频文件是否成功加载
        function checkFileExistence() {
            const videoPath = "<?php echo $filePath; ?>";

            fetch(videoPath)
                .then(response => {
                    if (response.ok) {
                        stopProgressBar();
                        progress = 100;
                        document.getElementById('progressBar').style.width = progress + '%';
                        document.getElementById('progressBar').innerText = progress + '%';
                        document.getElementById('logger').innerHTML = "语音合成中..."

                    } else {
                        // 文件不存在，5秒后重新检查
                        setTimeout(checkFileExistence, 5000);
                    }
                })
                .catch(error => {
                    // 发生错误，5秒后重新检查
                    setTimeout(checkFileExistence, 5000);
                });
        }

        // 初始进度条更新
        progressInterval = setInterval(updateProgressBar, 50); // 每50毫秒更新一次进度
    </script>
</body>
</html>