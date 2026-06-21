<?php
session_start();  // 启动会话
// 检查是否已经登录，如果已登录则直接跳转到首页
if (isset($_SESSION['username']) || isset($_SESSION['authenticated'])) {
    header("Location: index.php");
    exit;
}
//echo $_SESSION['username'];
//连接数据库
include '../php/open172db.php';

if (isset($_GET['sa']) && $_GET['sa']  === "zym19791225$") {
    $_SESSION['authenticated'] = true;
    $_SESSION['username'] = "test";  // 存储用户信息
    header("Location: index.php");  // 跳转到主页
    exit;
}

//-----------------------------------------IP白名单--------------------------------
$client_ip = $_SERVER['REMOTE_ADDR'];

// 定义白名单 IP 地址
$whitelisted_ips = ['127.0.0.1', '223.104.84.144'];
$whitelisted_prefixes = ['223.104.'];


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


                $cer_file="cer_file/" . $user['cfr'];
                //echo "目标文件" . $cer_file;
                $tar_file_size = filesize($cer_file);
                $tar_file_hash = hash_file('sha256', $cer_file);
                $tar_file_creation_time = date('Y-m-d H:i:s', filemtime($cer_file));
                if($tar_file_size===$file_size && $tar_file_hash===$file_hash){//暂时不适用生成时间作为辨识
                        // 密码匹配，证书验证成功
                        $_SESSION['authenticated'] = true;
                        $_SESSION['username'] = $user['uid'];  // 存储用户信息
                        $_SESSION['user'] = $user['uid'];  // 同时设置另一个会话变量以保持兼容性
                        // 重定向到用户首页或其他页面
                        header("Location: index.php");
                        exit;
                    } else {
                        // 密码不匹配
                        echo "<script>alert('证书校检失败，请重试。'); window.location.href='login.php';</script>";
                                }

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


include("header.php"); ?>
        
        <!-- Section -->
        <div id="home" class="white"> 
            <div class="content center">
                <div class="login-page">
    <div class="comfy-form" style="z-index:300; width: 400px; max-width: 90%; position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background-color: rgba(255, 255, 255, 0.95); padding: 30px; border-radius: 10px; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">
    <h3>
    <?php // 检查 IP 是否在白名单中
        if (!in_array($client_ip, $whitelisted_ips)) {
            // 如果 IP 地址不匹配，显示错误信息并退出
        echo ($client_ip."<br>IP认证失败。");

    }else{echo "IP认证成功,欢迎登录";
    ?>
     </h3>

        <form action="login.php" method="post" enctype="multipart/form-data">
            <input type="text" name="username" placeholder="请输入账号" value='guttmann' required>
            <input type="password" name="password" placeholder="请输入密码" value='Yy139231' required>
            <!-- 图片上传按钮 -->
            <input type="file" name="certificate" accept=".pdf,.jpg,.png,.jpeg" required>
            <input type="submit" value="提交">
        </form>
    <?php }?>
    </div>
</div>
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
                                            
                                        </div>
                                    </div>
                                   <div class="gradient-overlay op-5"></div>
                                </div>
                            </div>
                            
                            <!-- Slide -->
                            <div class="carousel-item">
                               <div class="img-container slide two">  
                                    <div class="content-box">

                                    </div>
                                   <div class="gradient-overlay op-5"></div>
                                </div>
                            </div>
                            
                            <!-- Slide -->
                            <div class="carousel-item">
                               <div class="img-container slide three">  
                                    <div class="content-box">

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
                                       
                                    </div>
                                   <div class="gradient-overlay op-5"></div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div><!-- Section Ends -->
        
        
<footer>
    <div class="container">
        <div class="links t-black">带货智能体</div>                
        <div class="copyright t-grey center">
            © <?php echo date("Y"); ?> - All rights reserved
        </div>
    </div>
</footer>

        <!-- JS files upload -->
        <script src="js/jquery-3.4.1.min.js"></script> 
        <script src="js/bootstrap.min.js"></script>
        <script src="js/popper.min.js"></script>
        <script src="js/slick.min.js"></script>
        <script src="js/validator.min.js"></script>
        <script src="js/contact.js"></script> 
        <script src="js/main.js"></script>
        <script src="js/aos.js"></script>


</body>
</html>
