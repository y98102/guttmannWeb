<?php
session_start();
require_once 'conn.php';

// 获取提交的用户名和密码
$id = $_POST['id'] ?? '';
$password = $_POST['password'] ?? '';

// 防止SQL注入，查询用户信息
$sql = "SELECT id, password, img, auth FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $id);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows === 1) {
    $stmt->bind_result($uid, $dbpass, $img, $auth);
    $stmt->fetch();

    // 验证密码（生产环境应使用 password_hash/verify）
    if ($password === $dbpass) {
        // 设置 session
        $_SESSION['id'] = $uid;
        $_SESSION['img'] = $img;
        $_SESSION['auth'] = $auth;

        // 查询余额
        $balanceSql = "SELECT Balance FROM bglbets WHERE usr_id = ? ORDER BY game_id DESC LIMIT 1";
        $balanceStmt = $conn->prepare($balanceSql);
        $balanceStmt->bind_param("s", $uid);
        $balanceStmt->execute();
        $balanceStmt->bind_result($balance);
        $balanceStmt->fetch();
        $balanceStmt->close();

        $_SESSION['balance'] = $balance ?? 0;

        // 返回来源页
        header("Location: " . ($_SERVER["HTTP_REFERER"] ?? "index.php"));
        exit;
    }
}

// 登录失败
echo "<script>alert('登录失败，用户名或密码错误');history.back();</script>";
