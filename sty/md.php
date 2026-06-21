<?php
// 引入 auth.php 文件，进行认证检查
include('auth.php');
include '../php/open172db.php';


?>

<!DOCTYPE html>
<html lang="zh">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>标准营销员</title>
    <link href="css/simcss.css" rel="stylesheet" type="text/css" />
</head>


<body>

<div class="webmain">
<div class="intopadv">
    <div class="content">
        动作生成
    </div>
</div>

<div class="header">
    <div>
        <div class="nav_handle"><em class="middle_holder"></em><b class="middle"><i class="l_1"></i><i class="l_2"></i></b></div>
        <div class="inmuen">
            <ul>
                <a href="index.php"><li>首页</li></a>
                <a href="0standard.php"><li>标准营销员</li></a>
                <a href="#"><li>高级营销员</li></a>
                <a href="#"><li>专属营销员</li></a>
                <a href="#"><li>形象中心</li></a>
                <a href="#"><li>文案中心</li></a>
                <a href="#"><li><?php echo $_SESSION['username']?></a> <a href="logout.php">[退出]</a></li>
                <div class="clean"></div>
            </ul>
        </div>
        <div class="clean"></div>
    </div>
</div>
<div class="ctn">

</div>

<div class="footer">
    <div class="banq">Copyright © 2025 深圳市融易达科技有限公司. 保留所有权利。</div>
</div>



</body>
</html>
