<?php
session_start();

// 将会话认证设置为 false
$_SESSION['authenticated'] = false;

// 销毁整个会话
session_destroy();

// 返回响应
 header("Location: login.php");
?>
