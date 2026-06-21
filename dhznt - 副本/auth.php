<?php
// 安全地开启 session（避免重复调用）
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 检查用户是否已经登录，假设登录成功时将认证信息存入 session
if (isset($_SESSION['authenticated']) && $_SESSION['authenticated'] === true) {

} else {
    // 如果没有认证，重定向到登录页面
    header("Location: login.php");
    exit;  // 确保脚本停止执行，防止后续代码执行
}

?>
