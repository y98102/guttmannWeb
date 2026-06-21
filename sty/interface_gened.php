<?php 
include("header.php");
?>
</div>


    <div class="webmain" style="position: fixed; top: 15vh; left: 0; width: 100%; height: 100%;">
            <!-- 全屏半透明黑色覆盖层，包含loading-bar -->
        <div style="position: fixed; top: 15vh; left: 0; width: 100%; height: 100%; background-color: rgba(0, 0, 0, 0.7); z-index: 9999;
          display: flex; flex-direction: column; justify-content: center; align-items: center;">
            <div style="color: white; font-size: 24px; margin-bottom: 30px;">
                内容预计5分钟内生成，请在
                <a style="color: #fff;font-size:30px;" href='90asset_pic.php'>数字资产</a>中查看。
            <br>
            </div>
            <div class="loading-bar" style="width: 50%; height: 20px; background-color: rgba(255, 255, 255, 0.2); border-radius: 10px; overflow: hidden;">
                <div class="fill" style="width: 0%; height: 100%; background-color: #4CAF50; transition: width 0.3s ease;"></div>
            </div>
            <div style="color: white; font-size: 24px; margin-top: 30px;">
                <a style="color: #fff;font-size:30px;" href='index.php'>返回首页</a>
            </div>
        </div>
        <div class="banner">
            <div class="swiper-wrapper">
                <div class="swiper-slide"><a href="#"><img src="images/1.jpg"></a></div>
                <div class="swiper-slide"><a href="#"><img src="images/2.jpg"></a></div>
                <div class="swiper-slide"><a href="#"><img src="images/3.jpg"></a></div>
            </div>
            <div class="pagination"></div>
        </div>
    </div>

<?php
include("footer.php");
?>