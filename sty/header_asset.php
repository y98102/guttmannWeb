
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

<style>
.fade-out {
  animation: fadeOutAnimation 1s forwards;
}

@keyframes fadeOutAnimation {
  from {
    opacity: 1;
  }
  to {
    opacity: 0;
  }
}

.deleted-overlay {
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  font-size: 20px;
  color: white;
  background: rgba(0, 0, 0, 0.5);
  padding: 10px;
  border-radius: 5px;
}

</style>
</head>
<body>
    <div class="intopadv">   
        <div class="content" >
           定制版营销员实例
        </div>
    </div>

    <div class="header">
        <div>
            <div class="inmuen">
                <ul style="z-index: 999;">
                    <li><a href="index.php">首页</a></li>
                    <li><a href="90asset_pic.php">我的图片</a></li>
                    <li><a href="90asset_aud.php">我的音频</a></li>
                    <li><a href="90asset_mov.php">我的视频</a></li>  
                    <li><a href="90asset_sync.php">拟真营销员</a></li>                  
                    <li class="dropdown">
                        <a href="#" class="dropbtn"><?php echo $_SESSION['username']?></a>
                        <div class="dropdown-content">
<!----------------------------实例控制点---------------------------->
                            <a href="instance.php?source=<?php echo basename($_SERVER['PHP_SELF']); ?>">
                            我的实例</a>
<!----------------------------实例控制点---------------------------->                            
                            <a href="logout.php">[退出]</a>
                        </div>
                    </li>
                </ul>
            </div>
            
        </div>
    </div>