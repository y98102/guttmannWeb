<?php 
include("header.php");
?>
</div>


    <div class="webmain" style="position: fixed; top: 15vh; left: 0; width: 100%; height: 100%;">
            <!-- 全屏半透明黑色覆盖层，包含loading-bar -->
        <div style="position: fixed; top: 15vh; left: 0; width: 100%; height: 100%; background-color: rgba(0, 0, 0, 0.7); z-index: 9999;
          display: flex; flex-direction: column; justify-content: center; align-items: center;">
            <div style="color: white; font-size: 24px; margin-bottom: 30px;">
                内容在后台生成中，您可以先退出本页，稍后请在
                <a style="color: #fff;font-size:30px;" href='90asset_pic.php'>数字资产</a>中查看。
            <br>
            </div>
            <!-- 科技感圆环加载动画 -->
            <div class="tech-loader" style="position: relative; width: 150px; height: 150px;">
                <!-- 外环 -->
                <svg style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; transform: rotate(-90deg);">
                    <circle cx="75" cy="75" r="65" fill="none" stroke="rgba(0, 255, 255, 0.1)" stroke-width="4"/>
                    <circle id="progress-circle" cx="75" cy="75" r="65" fill="none" stroke="url(#gradient)" stroke-width="4"
                            stroke-linecap="round" stroke-dasharray="408" stroke-dashoffset="408"
                            style="transition: stroke-dashoffset 0.5s ease;"/>
                    <defs>
                        <linearGradient id="gradient" x1="0%" y1="0%" x2="100%" y2="0%">
                            <stop offset="0%" style="stop-color:#00ffff;stop-opacity:1" />
                            <stop offset="50%" style="stop-color:#0080ff;stop-opacity:1" />
                            <stop offset="100%" style="stop-color:#8000ff;stop-opacity:1" />
                        </linearGradient>
                    </defs>
                </svg>
                
                <!-- 旋转光环 -->
                <div class="glow-ring" style="position: absolute; top: 5px; left: 5px; width: 140px; height: 140px; border-radius: 50%;
                        border: 2px solid transparent; border-top-color: #00ffff; border-right-color: #0080ff;
                        animation: rotate 2s linear infinite;"></div>
                
                <!-- 内环装饰 -->
                <div class="inner-ring" style="position: absolute; top: 20px; left: 20px; width: 110px; height: 110px; border-radius: 50%;
                        border: 1px dashed rgba(0, 255, 255, 0.3); animation: rotate 10s linear infinite reverse;"></div>
                
                <!-- 中心内容 -->
                <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); text-align: center;">
                    <div id="progress-text" style="font-size: 28px; font-weight: bold; color: #00ffff; text-shadow: 0 0 10px rgba(0, 255, 255, 0.5);">0%</div>
                    <div style="font-size: 11px; color: rgba(255,255,255,0.6); margin-top: 5px;">加载中</div>
                </div>
                
                <!-- 脉冲点 -->
                <div class="pulse-dot" style="position: absolute; top: 50%; left: 10px; transform: translateY(-50%); width: 8px; height: 8px;
                        background: #00ffff; border-radius: 50%; box-shadow: 0 0 10px #00ffff; animation: pulse 1.5s ease-in-out infinite;"></div>
            </div>
            
            <style>
                @keyframes rotate {
                    from { transform: rotate(0deg); }
                    to { transform: rotate(360deg); }
                }
                @keyframes pulse {
                    0%, 100% { opacity: 1; transform: translateY(-50%) scale(1); }
                    50% { opacity: 0.5; transform: translateY(-50%) scale(1.2); }
                }
                .tech-loader::before {
                    content: '';
                    position: absolute;
                    top: -10px; left: -10px; right: -10px; bottom: -10px;
                    border-radius: 50%;
                    background: radial-gradient(circle, rgba(0, 255, 255, 0.1) 0%, transparent 70%);
                    animation: pulse-glow 2s ease-in-out infinite;
                }
                @keyframes pulse-glow {
                    0%, 100% { transform: scale(1); opacity: 0.5; }
                    50% { transform: scale(1.1); opacity: 0.8; }
                }
            </style>
            
            <script>
                // 圆环进度动画
                const circle = document.getElementById('progress-circle');
                const progressText = document.getElementById('progress-text');
                const circumference = 2 * Math.PI * 65; // 408
                let progress = 0;
                
                function updateProgress() {
                    if (progress < 90) {
                        progress += Math.random() * 2;
                        if (progress > 90) progress = 90;
                        
                        const offset = circumference - (progress / 100) * circumference;
                        circle.style.strokeDashoffset = offset;
                        progressText.textContent = Math.floor(progress) + '%';
                        
                        setTimeout(updateProgress, 800 + Math.random() * 1500);
                    }
                }
                
                setTimeout(updateProgress, 500);
            </script>
            <div style="color: white; font-size: 24px; margin-top: 30px;">
                <a style="color: #fff;font-size:30px;" href='index.php'>返回首页</a>
            </div>
        </div>
                <div class="slider-container">
                    <div id="slide-item" class="carousel slide" data-ride="carousel">
                        <div class="carousel-inner">
                            <!-- Slider Navigation -->
                            <ol class="carousel-indicators">
                                <li data-target="#slide-item" data-slide-to="0" class="active white"></li>
                                <li data-target="#slide-item" data-slide-to="1" class="white"></li>
                                <li data-target="#slide-item" data-slide-to="2" class="white" ></li>
                                <li data-target="#slide-item" data-slide-to="3" class="white" ></li>
                                <li data-target="#slide-item" data-slide-to="4" class="white" ></li>
                            </ol>

                            <!-- Slide -->
                            <!-- Slide -->
                            <div class="carousel-item active">
                               <div class="img-container slide one">  
                                    <!-- 添加视频元素 -->
                                    <video autoplay muted loop playsinline 
                                        style="position:absolute;top:0;left:0;width:100%;height:100%;
                                                object-fit:cover;object-position:top;z-index:0;">
                                    <source src="assets/img/slider/01.mp4" type="video/mp4">
                                    </video>
                                   <div class="gradient-overlay op-5"></div>
                                </div>
                            </div>
                            
                            <!-- Slide -->
                            <div class="carousel-item">
                               <div class="img-container slide two">
                               </div>
                            </div>
                            
                            <!-- Slide -->
                            <div class="carousel-item">
                               <div class="img-container slide three">                                      </div>
                                   <div class="gradient-overlay op-5"></div>
                                </div>
                            </div>

                            <!-- Slide -->
                            <!-- Slide -->
                            <div class="carousel-item">
                               <div class="img-container slide four">  
                                    <!-- 添加视频元素 -->
                                    <video autoplay muted loop playsinline class="video-background" style="position:absolute;top:0;left:0;width:100%;height:100%;
                                                object-fit:cover;object-position:top;z-index:0;">
                                        <source src="assets/img/slider/04.mp4" type="video/mp4">
                                    </video>
                                   <div class="gradient-overlay op-5"></div>
                                </div>
                            </div>

                            <!-- Slide -->
                            <div class="carousel-item">
                               <div class="img-container slide five">  
                                    <video autoplay muted loop playsinline class="video-background" style="position:absolute;top:0;left:0;width:100%;height:100%;
                                                object-fit:cover;object-position:top;z-index:0;">
                                        <source src="assets/img/slider/05.mp4" type="video/mp4">
                                    </video>
                                    <div class="gradient-overlay op-5"></div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
    </div>

<?php
include("footer.php");
?>