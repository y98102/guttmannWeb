
<?php
if(!isset($_GET['version'])){
    $_GET['version']='';
}
?>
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
#translate-result {
  display: none;
  position: fixed;
  top: 18vh;
  bottom:5vh;
  right: 5vh;
  width: 50vh;
  height: 50vh;       /* ⚡ 最多占屏幕 60% 高度 */
  overflow-y: auto;       /* 内容过长可滚动 */
  background: #fff8dc;    /* 浅黄色 */
  border: 1px solid #f0e68c;
  border-radius: 8px;
  padding: 12px;
  font-size: 14px;
  line-height: 1.5;
  color: #333;
  box-shadow: 2px 2px 6px rgba(0,0,0,0.2);
  z-index: 9999;
  word-wrap: break-word;
  white-space: pre-wrap;

  /* 隐藏滚动条 */
  scrollbar-width: none;     /* Firefox */
  -ms-overflow-style: none;  /* IE/Edge */
}
#translate-result::-webkit-scrollbar {
  display: none;  /* Chrome/Safari */
}

</style>

</head>
<body>
    <div class="intopadv">   
        <div class="content" >
            <?php echo $_GET['version']?>营销员实例
        </div>
    </div>

    <div class="header">
        <div>
            <div class="inmuen">
                <ul style="z-index: 999;">
                    <li><a href="index.php">首页</a></li>
                    <li><a href="01advance.php?version=<?php echo $_GET['version']?>">形象定制</a></li>
                    <li>
                        <?php if($_GET['version']=='高级版'){?>
                        <a href="01tts.php?version=<?php echo $_GET['version']?>">声音生成</a>
                        <?php }else if($_GET['version']=='定制版'){ ?>
                        <a href="02tts.php?version=<?php echo $_GET['version']?>">声音生成</a>
                        <?php } else{ ?>
                        <a href="01tts.php?version=<?php echo $_GET['version']?>">声音生成</a>
                        <?php }?>
                    </li>
                    <li><a href="00gen.php">生成实例</a></li>                    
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