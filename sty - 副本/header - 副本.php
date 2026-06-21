<?php
// 引入 auth.php 文件，进行认证检查
include('auth.php');
?>
<!DOCTYPE html>
<html>
<head>
    <title>仿真广告数创生成服务</title>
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
        })})
    </script>
</head>
<body>
    <div class="intopadv">   
        <div class="content" >
            仿真广告数创生成服务
        </div>
    </div>

    <div class="header">
        <div>
            <div class="inmuen">
                <ul style="z-index: 999;">
                    <li><a href="index.php">首页</a></li>
                    <li><a href="0standard.php">拟真营销员</a></li>
                    <li><a href="01ti2i.php">图像中心</a></li>
                    <li><a href="02ti2v.php">影视制作</a></li>
                    <li><a href="03tts.php">声音生成</a></li>
                    <li><a href="90asset_pic.php">数字资产</a></li>
                    <li><a href="#"><?php echo $_SESSION['username']?></a> <a href="logout.php">[退出]</a></li>
                 
                </ul>
            </div>
            
        </div>
    </div>

