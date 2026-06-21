<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" lang="en-US">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>带货智能体</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Montserrat:100,200,300,400,600,700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Playfair+Display:400,400i,700,700i,900,900i&display=swap" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css"/>
    <link rel="stylesheet" type="text/css" href="css/style.css" />
    <link rel="stylesheet" type="text/css" href="css/az-styles.css" />
    <link rel="stylesheet" type="text/css" href="css/animate.css">
    <link rel="stylesheet" type="text/css" href="css/aos.css">
    <link rel="stylesheet" type="text/css" href="css/slick.css">
    <link rel="stylesheet" type="text/css" href="css/slick-theme.css">
     <link rel="stylesheet" href="css/form.css">
    <!-- FontAwesome -->
    <script src="https://kit.fontawesome.com/747940bb1c.js"></script>
</head>
<body class="white">

<header class="b-gold white">
    <div class="container"> 
        <nav class="navbar navbar-expand-lg navbar-light">
            <a class="navbar-brand logo" href="index.php">
                <img src="assets/img/cn_logo.png" alt="Exodus" class="img-fluid">
            </a>
            <button class="navbar-toggler first-button" type="button" data-toggle="collapse" 
                    data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" 
                    aria-expanded="false" aria-label="Toggle navigation">
                <span class="animated-icon"><span></span><span></span><span></span></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="videoDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            图像设计
                        </a>
                        <div class="dropdown-menu video-dropdown" aria-labelledby="videoDropdown">
                            <a class="dropdown-item" href="04sence.php">
                                <i class="fa fa-image"></i>
                                <span class="item-title">人物设计</span>                                
                            </a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="05tx.php">
                                <i class="fa fa-film"></i>
                                <span class="item-title">镜头控制</span>                                
                            </a>
                        </div>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="03tts.php">声音创作</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="videoDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            视频制作
                        </a>
                        <div class="dropdown-menu video-dropdown" aria-labelledby="videoDropdown">
                            <a class="dropdown-item" href="02ti2v.php">
                                <i class="fa fa-image"></i>
                                <span class="item-title">图生视频</span>                                
                            </a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="05flmov.php">
                                <i class="fa fa-film"></i>
                                <span class="item-title">首尾帧视频</span>                                
                            </a>
                        </div>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="04sync.php">口型同步</a></li>
                    <li class="nav-item"><a class="nav-link" href="logout.php">退出登录</a></li>
                </ul>
                
                <style>
                    /* 修复header的overflow限制 */
                    header {
                        overflow: visible !important;
                    }
                    
                    header .container {
                        overflow: visible !important;
                    }
                    
                    .navbar-collapse {
                        overflow: visible !important;
                    }
                    
                    /* 视频制作下拉菜单样式 */
                    .nav-item.dropdown {
                        position: relative;
                    }
                    
                    .video-dropdown {
                        min-width: 280px;
                        padding: 10px;
                        border: none;
                        border-radius: 12px;
                        box-shadow: 0 10px 40px rgba(0,0,0,0.15);
                        background: linear-gradient(145deg, #ffffff, #f8f8f8);
                        margin-top: 5px;
                        position: absolute;
                        top: 100%;
                        left: 0;
                        right: 0;
                        margin-left: auto;
                        margin-right: auto;
                        z-index: 99999 !important;
                    }
                    
                    .video-dropdown .dropdown-item {
                        display: flex;
                        flex-direction: column;
                        padding: 15px 20px;
                        border-radius: 8px;
                        transition: all 0.3s ease;
                        position: relative;
                        overflow: hidden;
                    }
                    
                    .video-dropdown .dropdown-item::before {
                        content: '';
                        position: absolute;
                        top: 0;
                        left: 0;
                        width: 4px;
                        height: 100%;
                        background: linear-gradient(180deg, #4a8ef0, #3a7ee0);
                        transform: scaleY(0);
                        transition: transform 0.3s ease;
                    }
                    
                    .video-dropdown .dropdown-item:hover::before {
                        transform: scaleY(1);
                    }
                    
                    .video-dropdown .dropdown-item:hover {
                        background: linear-gradient(145deg, #f0f4ff, #e8eeff);
                        transform: translateX(5px);
                    }
                    
                    .video-dropdown .dropdown-item i {
                        font-size: 24px;
                        color: #4a8ef0;
                        margin-bottom: 8px;
                    }
                    
                    .video-dropdown .item-title {
                        font-size: 16px;
                        font-weight: 600;
                        color: #333;
                        margin-bottom: 4px;
                    }
                    
                    .video-dropdown .item-desc {
                        font-size: 12px;
                        color: #888;
                    }
                    
                    .video-dropdown .dropdown-divider {
                        margin: 8px 0;
                        border-color: rgba(0,0,0,0.08);
                    }
                    
                    /* 下拉箭头动画 */
                    .dropdown-toggle::after {
                        transition: transform 0.3s ease;
                    }
                    
                    .dropdown.show .dropdown-toggle::after {
                        transform: rotate(180deg);
                    }
                    
                    /* 下拉菜单容器 - 使用transition实现延迟关闭 */
                    .nav-item.dropdown {
                        position: relative;
                    }
                    
                    .nav-item.dropdown .dropdown-menu {
                        position: absolute;
                        top: 100%;
                        left: 0;
                        right: 0;
                        margin-left: auto;
                        margin-right: auto;
                        opacity: 0;
                        visibility: hidden;
                        transform: translateY(-15px) scale(0.95);
                        transition: opacity 0.3s ease, visibility 0.3s ease, transform 0.3s ease;
                        transition-delay: 0s;
                        pointer-events: none;
                    }
                    
                    /* 悬停时显示下拉菜单 - 无延迟 */
                    .nav-item.dropdown:hover .dropdown-menu,
                    .nav-item.dropdown .dropdown-menu:hover {
                        opacity: 1;
                        visibility: visible;
                        transform: translateY(0) scale(1);
                        transition-delay: 0s;
                        pointer-events: auto;
                    }
                    
                    /* 鼠标离开导航项时延迟关闭 */
                    .nav-item.dropdown:not(:hover) .dropdown-menu:not(:hover) {
                        transition-delay: 1s;
                    }
                    
                    @keyframes fadeInDown {
                        from {
                            opacity: 0;
                            transform: translateY(-15px) scale(0.95);
                        }
                        to {
                            opacity: 1;
                            transform: translateY(0) scale(1);
                        }
                    }
                </style>
            </div>
        </nav>
    </div>
</header>


