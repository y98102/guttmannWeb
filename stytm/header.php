<?php
// 引入 auth.php 文件，进行认证检查
include('auth.php');
?>
<!DOCTYPE html>
<html>
<head>
    <title>带货智能体服务</title>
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
    })
});

// ======================== 悬浮跟随菜单逻辑 ========================
const items = document.querySelectorAll(".inmuen ul li");
const panel = document.createElement("div");
panel.className = "hover-panel";
document.body.appendChild(panel);

let hideTimer = null;

items.forEach(li => {

    li.addEventListener("mouseenter", () => {
        if (hideTimer) clearTimeout(hideTimer);
        panel.innerHTML = li.querySelector(".hover-content").innerHTML;
        panel.style.display = "block";
    });

    li.addEventListener("mousemove", (e) => {
        panel.style.top = (e.clientY + 20) + "px";
        panel.style.left = (e.clientX + 20) + "px";
    });

    li.addEventListener("mouseleave", () => {
        hideTimer = setTimeout(() => {
            panel.style.display = "none";
        }, 120); // 延迟判断是否进入浮层
    });

});

// ⭐ 鼠标进入浮层，保持显示
panel.addEventListener("mouseenter", () => {
    if (hideTimer) clearTimeout(hideTimer);
});

// ⭐ 鼠标离开浮层，才关闭
panel.addEventListener("mouseleave", () => {
    panel.style.display = "none";
});
</script>

    <style>
        /* ======================= 悬停浮层样式 ======================= */
.hover-panel {
    position: fixed;
    display: none;
    padding: 15px;
    background: rgba(49, 49, 49, 0.95);
    border-radius: 8px;
    color: #fff;
    z-index: 99999;
    pointer-events: auto; /* ← 必须允许鼠标事件！！！ */
}

.inmuen ul li:hover .hover-panel {
    display: block;
}

.hover-panel h4 {
    margin: 0 0 8px 0;
    font-size: 16px;
    font-weight: bold;
}

.hover-panel p,
.hover-panel a {
    font-size: 14px;
    line-height: 22px;
    color: #eee;
    text-decoration: none;
}

.hover-panel a:hover {
    text-decoration: underline;
    color: #fff;
}

/* 动画 */
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translate(-50%, 10px);
    }
    to {
        opacity: 1;
        transform: translate(-50%, 0);
    }
}
</style>
</head>
<body>
    <div class="intopadv">   
        <div class="content" >
            带货智能体服务
        </div>
    </div>

    <div class="header">
        <div>
            <div class="inmuen">
                <ul>
                    <li><a href="index.php">首页</a></li>
                    <!-- 拟真营销员 -->
                    <li>
                        <a href="#">形象生成</a>
                        <div class="hover-panel">                            
                            <a href="01advance.php">定制实例</a><br>
                        </div>
                    </li>



                    <!--仿真广告实例 -->
                    <li>
                    <a href="#">视频生成</a>
                        <div class="hover-panel">
                            <a href="03article.php">文案</a><br>
                            <a href="03tts.php">声音</a><br>
                            <a href="03sence.php">场景生成</a><br>
                            <a href="03tts.php">动画生成</a><br>

                        </div>
                    </li>

                    <!-- 数字资产 -->
                    <li>
                         <a href="#">数字资产</a>
                        <div class="hover-panel">
                            <a href="90asset_pic.php">我的图片</a><br>
                            <a href="90asset_aud.php">我的音频</a><br>
                            <a href="90asset_mov.php">我的视频</a><br>
                        </div>
                    </li>
                    <li>
                    <a href="#"><?php echo $_SESSION['username']?></a> <a href="logout.php">[退出]</a>
                    </li>

                </ul>
            </div>
            
        </div>
    </div>

