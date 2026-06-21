<?php
// 数据库连接参数
$host = '127.0.0.1';  // MySQL 地址
$db   = 'sty';  // 请替换为实际的数据库名称
$user = 'root';  // 数据库用户名
$pass = 'Yy139231';  // 数据库密码
$charset = 'utf8mb4';

// 创建数据库连接
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    // 创建 PDO 实例
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    // 捕获数据库连接异常
    die("数据库连接失败: " . $e->getMessage());
}
?>