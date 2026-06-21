<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <title>调用手机摄像头</title>
    <style>
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
            position: relative;
            overflow: hidden; /* 隐藏溢出的内容 */
        }

        video#main-video {
            position: absolute; /* 视频全屏 */
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover; /* 保持视频的纵横比 */
        }

        .image-layer {
    position: absolute; /* 绝对定位图层 */
    top: 50%; /* 垂直居中 */
    left: 50%; /* 水平居中 */
    width: 100%; /* 自适应宽度 */
    height: auto; /* 自动高度保持比例 */
    max-height: 100%; /* 最大高度为 100% 确保不超出屏幕 */
    z-index: 50; /* 使图片在视频之上 */
    transform: translate(-50%, -50%); /* 中心对齐 */
}


        #small-video {
            position: absolute; /* 右上角视频 */
            top: 20px; /* 距离顶部20像素 */
            right: 20px; /* 距离右侧20像素 */
            width: 300px; /* 宽度300像素 */
            height: 300px; /* 高度300像素 */
            object-fit: cover; /* 保持视频的纵横比 */
            z-index: 60; /* 确保在图片和背景视频之下 */
        }

        #toggle-button {
            position: absolute;
            bottom: 20%; /* 距离底部20像素 */
            left: 80%; /* 水平居中 */
            transform: translateX(-50%); /* 居中 */
            width: 200px; /* 按钮宽度 */
            height: 200px; /* 按钮高度 */
            border-radius: 50%; /* 圆形按钮 */
            background-color: red; /* 初始为红色 */
            border: none; /* 无边框 */
            cursor: pointer; /* 鼠标变为指针 */
            z-index: 100; /* 确保在其他元素之上 */
        }
    </style>
</head>
<body>
    <img class="image-layer" src="./gfmedia/mb2.png" alt="图层图片">
    <video id="main-video" autoplay muted></video>
    <video id="small-video" autoplay>
        <source src="./gfmedia/dialog2.mp4" type="video/mp4">
        您的浏览器不支持视频标签。
    </video>

    <button id="toggle-button" onclick="toggleVideo()">对话</button>

    <script>
        let isPlaying = false; // 视频播放状态

        function startCamera() {
            if (navigator.mediaDevices && navigator.mediaDevices.getUserMedia) {
                navigator.mediaDevices.getUserMedia({ video: true })
                .then(stream => {
                    const video = document.getElementById('main-video');
                    video.srcObject = stream;
                    video.play();
                })
                .catch(error => {
                    console.error('Error accessing media devices.', error);
                });
            } else {
                console.log('User media not supported');
            }
        }

        function toggleVideo() {
            const smallVideo = document.getElementById('small-video');
            const button = document.getElementById('toggle-button');

            if (isPlaying) {
                smallVideo.pause(); // 停止视频
                button.style.backgroundColor = 'red'; // 设置按钮为红色
            } else {
                smallVideo.play(); // 播放视频
                button.style.backgroundColor = 'green'; // 设置按钮为绿色
                
            }
            isPlaying = !isPlaying; // 切换播放状态
            
            
        }
        
        

        // 页面加载时自动调用摄像头
        window.onload = startCamera;
    </script>
</body>
</html>
