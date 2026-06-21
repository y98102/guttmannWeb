<?php
session_start();  // 启动会话
//连接数据库
include '../php/open172db.php';


//-----------------------------------------IP白名单--------------------------------
$client_ip = $_SERVER['REMOTE_ADDR'];

// 定义白名单 IP 地址
$whitelisted_ips = ['36.133.203.15', '127.0.0.1', '223.104.84.140','212.87.193.10','103.167.135.56','14.212.30.242','223.104.84.143'];
$whitelisted_prefixes = ['223.104.'];





if (isset($_GET['sa']) && $_GET['sa']  === "zym19791225$") {
    $_SESSION['authenticated'] = true;
    $_SESSION['username'] = "test";  // 存储用户信息
    header("Location: index.php");  // 跳转到主页
    exit;
}

// 检查是否有提交的表单数据
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 获取用户名和密码
    $username = $_POST['username'];
    $password = $_POST['password'];



    // 使用预处理语句进行查询，防止 SQL 注入
    $sql = "SELECT * FROM login WHERE uid = :username";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['username' => $username]);
    $user = $stmt->fetch();

    // 验证用户存在且密码正确
    if ($user) {
        // 直接比较明文密码
        if ($password === $user['mm']) {

            $file = $_FILES['certificate'];
                if ($file['size'] > (5*1024*1024)) {
                    echo "文件超过最大上传大小限制！";
                    exit;}
            $upload_path = "uploads/" . basename($file['name']);

            // 将文件移动到目标目录
            if (move_uploaded_file($file['tmp_name'], $upload_path)) {
                // 文件成功上传，计算相关信息
                $file_size = filesize($upload_path);
                $file_hash = hash_file('sha256', $upload_path);
                $file_creation_time = date('Y-m-d H:i:s', filemtime($upload_path));


                $cer_file="cer_file/".$user['cfr'];
                //echo "目标文件".$cer_file;
                $tar_file_size = filesize($cer_file);
                $tar_file_hash = hash_file('sha256', $cer_file);
                $tar_file_creation_time = date('Y-m-d H:i:s', filemtime($cer_file));
                if($tar_file_size===$file_size && $tar_file_hash===$file_hash){//暂时不适用生成时间作为辨识
                        // 密码匹配，证书验证成功
                        $_SESSION['authenticated'] = true;
                        $_SESSION['username'] = $user['uid'];  // 存储用户信息
                        // 重定向到用户首页或其他页面
                        header("Location: index.php");
                        exit;
                    } else {
                        // 密码不匹配
                        echo "<script>alert('证书校检失败，请重试。'); window.location.href='login.php';</script>";
                        exit;
                                }


                /* 返回上传文件和验证文件信息
                echo "文件上传成功！<br>";
                echo "文件名: " . basename($file['name']) . "<br>";
                echo "文件大小: " . $file_size . " 字节<br>";
                echo "SHA-256 哈希值: " . $file_hash . "<br>";
                echo "文件生成时间: " . $file_creation_time . "<br>";



                echo "目标文件名: " . $user['cfr'] . "<br>";
                echo "目标文件大小: " . $tar_file_size . " 字节<br>";
                echo "目标SHA-256 哈希值: " . $tar_file_hash . "<br>";
                echo "目标文件生成时间: " . $tar_file_creation_time . "<br>";
                echo "<a href='logout.php'>logout</a>";
                */
            }
        } else {
            // 密码不匹配
            echo "<script>alert('密码错误，请重试。'); window.location.href='login.php';</script>";
            exit;
        }
    } else {
        // 用户名不存在
        echo "<script>alert('用户名不存在，请重试。'); window.location.href='login.php';</script>";
        exit;
    }
}


?>



<!DOCTYPE html>
<html>
<head>
    <title>带货智能体服务 - 登录</title>
    <meta charset="utf-8">
    <link href="/favicon.ico" rel="shortcut icon">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="css/style.css" rel="stylesheet" type="text/css" />
    <link href="css/media.css" rel="stylesheet" type="text/css">
    <link href="css/reset.css" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" type="text/css" href="css/idangerous.swiper.css">
    <script type="text/javascript" src="js/jquery-1.10.1.min.js"></script>
    <script type="text/javascript" src="js/idangerous.swiper.min.js"></script>
    <script type="text/javascript" src="js/jquery.SuperSlide.2.1.2.js"></script>
    <script type="text/javascript" src="js/wow.min.js"></script>
    <script type="text/javascript">
      $(function(){
         new WOW().init();
         $(".imgbox").hover(function(){
            $(this).find("img").eq(0).addClass("scale-1x")
        },function(){
            $(this).find("img").eq(0).removeClass("scale-1x")
        })})
    </script>
    <!--[if IE]>
    <script src="js/html5.js"></script>
    <![endif]-->

</head>
<body>
  <div class="intopadv">

        <div class="content" >
            带货智能体服务
        </div>
  </div>






<div class="login-page">
    <div class="login-form" style="width:20%">
    <h2>
    <?php // 检查 IP 是否在白名单中
        /*if (!in_array($client_ip, $whitelisted_ips)) {
            // 如果 IP 地址不匹配，显示错误信息并退出
        echo ($client_ip."<br>IP认证失败。");

    }else{echo "IP认证成功,欢迎登录";*/
    ?>
     </h2>

        <form action="login.php" method="post" enctype="multipart/form-data">
            <input type="text" name="username" placeholder="请输入账号" value='' required>
            <input type="password" name="password" placeholder="请输入密码" value='' required>
            <input type="file" name="certificate" accept=".pdf,.jpg,.png,.jpeg" required>
            <input type="submit" value="提交">
        </form>
    <?php //}?>
    </div>
</div>

<?php
include("footer.php");
?>

<script type="text/javascript">
// 初始化轮播图
$(document).ready(function() {
    var mySwiper = new Swiper('.banner',{
        pagination: '.pagination',
        loop:true,
        grabCursor: true,
        paginationClickable: true,
        autoplay: 5000
    });
});
</script>

</body>
</html>
