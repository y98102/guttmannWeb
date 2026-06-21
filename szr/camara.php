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
            overflow: hidden;
        }

        video#main-video {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .image-layer {
            position: absolute;
            top: 50%;
            left: 50%;
            width: 100%;
            height: auto;
            max-height: 100%;
            z-index: 50;
            transform: translate(-50%, -50%);
        }

      
        #small-video {
            position: absolute; /* 右上角视频 */
            top: 20px; /* 距离顶部20像素 */
            right: 20px; /* 距离右侧20像素 */
            width: 600px; /* 宽度300像素 */
            height: 600px; /* 高度300像素 */
            object-fit: cover; /* 保持视频的纵横比 */
            z-index: 60; /* 确保在图片和背景视频之下 */
        }

        #toggle-button {
            position: absolute;
            bottom: 20%;
            left: 80%;
            transform: translateX(-50%);
            width: 200px;
            height: 200px;
            border-radius: 50%;
            background-color: red;
            border: none;
            cursor: pointer;
            z-index: 100;
        }

        #waveform {
            position: absolute;
            bottom: 10%;
            left: 50%;
            width: 80%;
            height: 100px;
            display: flex;
            justify-content: space-between;
            transform: translateX(-50%);
            z-index: 70;
            border:solid 3px white;
            
        }


        
        .bar {
				    width: 10px; /* 每个条形的宽度 */
				    background: rgba(0, 255, 2, 0.5); /* 条形颜色 */
				    height: 0; /* 初始高度为0 */
				    bottom: 0; /* 从底部开始 */
				    transition: height 0.1s; /* 平滑过渡 */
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
    <div id="waveform"></div>

    <script>
        let isPlaying = false;
        let audioContext, microphoneAnalyser, dataArray;
        const waveformElement = document.getElementById('waveform');
        const barCount = 12; // 条形数量

        // 创建条形元素
        for (let i = 0; i < barCount; i++) {
            const bar = document.createElement('div');
            bar.className = 'bar';
            waveformElement.appendChild(bar);
        }

        function startCamera() {
            navigator.mediaDevices.getUserMedia({ video: true, audio: true })
                .then(stream => {
                    const video = document.getElementById('main-video');
                    video.srcObject = stream;
                    video.play();

                    setupAudio(stream);
                })
                .catch(error => {
                    console.error('Error accessing media devices.', error);
                });
        }

        function setupAudio(stream) {
            audioContext = new (window.AudioContext || window.webkitAudioContext)();
            const microphoneSource = audioContext.createMediaStreamSource(stream);
            microphoneAnalyser = audioContext.createAnalyser();
            microphoneSource.connect(microphoneAnalyser);
            microphoneAnalyser.fftSize = 2048;
            dataArray = new Uint8Array(microphoneAnalyser.frequencyBinCount);

            drawWaveform();
        }

        function drawWaveform() {
            requestAnimationFrame(drawWaveform);
            microphoneAnalyser.getByteFrequencyData(dataArray);

            for (let i = 0; i < barCount; i++) {
                const bar = waveformElement.children[i];
                const height = dataArray[i] / 2 ; // 计算高度
                bar.style.height = height + 'px'; // 设置条形高度
            }
        }

        function toggleVideo() {
            const smallVideo = document.getElementById('small-video');
            const button = document.getElementById('toggle-button');

            if (isPlaying) {
                smallVideo.pause();
                button.style.backgroundColor = 'red';
            } else {
                smallVideo.play();
                button.style.backgroundColor = 'green';
            }
            isPlaying = !isPlaying;
        }

        window.onload = startCamera;
    </script>
</body>
</html>
