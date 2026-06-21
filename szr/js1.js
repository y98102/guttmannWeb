function playVideo(videoName) {
    const videoPlayer = document.getElementById('video-player');
    videoPlayer.src = `video/${videoName}`;
    videoPlayer.play();
}

function stopVideo() {
    const videoPlayer = document.getElementById('video-player');
    videoPlayer.pause();
    videoPlayer.currentTime = 0; // 重置视频
}

// 预加载视频的函数
function preloadVideos(videoFiles) {
    const videoPlayer = document.getElementById('video-player');
    const description = document.querySelector('.video-description');

    videoFiles.forEach(file => {
        const source = document.createElement('source');
        source.src = `video/${file}`;
        source.type = 'video/mp4';
        videoPlayer.appendChild(source);

        // 监听视频加载完成事件
        const videoClone = document.createElement('video');
        videoClone.src = `video/${file}`;
        videoClone.addEventListener('loadeddata', () => {
            description.textContent += ` finish: ${file}`;
        });
    });

    videoPlayer.load(); // 加载所有源
}
