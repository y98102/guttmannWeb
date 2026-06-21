<!DOCTYPE php>
<?php 
include("auth.php");
$id=$_SESSION['username'];
include("header.php"); 

?>
        
        <!-- Section -->
        <div id="home" class="white"> 
            <div class="content center">
                <!-- SLIDER-->
                <!-- Carousel Container -->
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

                                    
                                    <div class="content-box">
                                        <div class="content-data">
                                            <h5 class="t-white">创意设计</h5>
                                            <span class="line gold"></span>
                                            <div class="display t-white" data-aos="fade-down" data-aos-anchor-placement="center-bottom">描绘新形象</div>
                                            <a href="04sence.php" data-aos="fade-up" data-aos-anchor-placement="center-bottom" class="primary-btn no-bg large border-2 b-white white t-white">图像设计</a>
                                        </div>
                                    </div>
                                   <div class="gradient-overlay op-5"></div>
                                </div>
                            </div>
                            
                            <!-- Slide -->
                            <div class="carousel-item">
                               <div class="img-container slide two">  
                                    <div class="content-box">
                                        <div class="content-data">
                                            <h5 class="t-white">声音工坊</h5>
                                            <span class="line gold"></span>
                                            <div class="display t-white" data-aos="fade-down" data-aos-anchor-placement="center-bottom">塑造声音</div>
                                            <a href="03tts.php" data-aos="fade-up" data-aos-anchor-placement="center-bottom" class="primary-btn no-bg large border-2 b-white white t-white">声音创作</a>
                                        </div>
                                    </div>
                                   <div class="gradient-overlay op-5"></div>
                                </div>
                            </div>
                            
                            <!-- Slide -->
                            <div class="carousel-item">
                               <div class="img-container slide three">  
                                    <div class="content-box">
                                        <div class="content-data">
                                            <h5 class="t-white">视频制作</h5>
                                            <span class="line white"></span>
                                            <div class="display t-white" data-aos="fade-down" data-aos-anchor-placement="center-bottom">让故事动起来</div>
                                            <a href="2video.php" data-aos="fade-up" data-aos-anchor-placement="center-bottom" class="primary-btn no-bg large border-2 b-white white t-white">视频制作</a>
                                        </div>
                                    </div>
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
                                    
                                    <div class="content-box">
                                        <div class="content-data">
                                            <h5 class="t-white">音乐工坊</h5>
                                            <span class="line white"></span>
                                            <div class="display t-white" data-aos="fade-down" data-aos-anchor-placement="center-bottom">营造氛围</div>
                                            <a href="3bgm.php" data-aos="fade-up" data-aos-anchor-placement="center-bottom" class="primary-btn no-bg large border-2 b-white white t-white">BGM制作</a>
                                        </div>
                                    </div>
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
                                    <div class="content-box">
                                        <div class="content-data">
                                            <h5 class="gradient-overlay.white">口型同步</h5>
                                            <span class="line white"></span>
                                            <div class="display t-white" data-aos="fade-down" data-aos-anchor-placement="center-bottom">让动作与语言同步</div>
                                            <a href="04sync.php" data-aos="fade-up" data-aos-anchor-placement="center-bottom" class="primary-btn light-blue large t-dark-clay">口型同步</a>
                                        </div>
                                    </div>
                                   <div class="gradient-overlay op-5"></div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div><!-- Section Ends -->
        
        
<?php include("footer.php"); ?>

     