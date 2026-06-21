<?php
session_start();

// 获取跳转目标（默认回主页）
$redirect = $_GET['redirect'] ?? $_SERVER['HTTP_REFERER'] ?? 'index.php';

if (!empty($_SESSION['id'])) {
  header("Location: $redirect");
  exit;
}

// 数据库连接配置
$db_host = '127.0.0.1';
$db_user = 'root';
$db_pass = 'Yy139231';
$db_name = 'bgl';

// 初始化错误信息
$error = '';

// 登录逻辑
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $id = $_POST['id'] ?? '';
  $password = $_POST['password'] ?? '';

  // 创建数据库连接
  $conn = new mysqli($db_host, $db_user, $db_pass, $db_name);
  if ($conn->connect_error) {
    die("数据库连接失败：" . $conn->connect_error);
  }

  // 查询用户信息
  $stmt = $conn->prepare("SELECT password, img, auth FROM users WHERE id = ?");
  $stmt->bind_param("s", $id);
  $stmt->execute();
  $stmt->store_result();

  if ($stmt->num_rows === 1) {
    $stmt->bind_result($db_password, $img, $auth);
    $stmt->fetch();

    // 密码验证（明文对比，建议后期改为 hash 加密）
    if ($password === $db_password) {
      $_SESSION['id'] = $id;
      $_SESSION['img'] = $img;
      $_SESSION['auth'] = $auth;
      header("Location: $redirect");
      exit;
    } else {
      $error = '密码错误';
    }
  } else {
    $error = '用户不存在';
  }

  $stmt->close();
  $conn->close();
}
?>

<!DOCTYPE html>
<html lang="zh-CN">
<head>
  <meta charset="UTF-8">
  <title>用户登录</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div style="
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 80vw;
    max-width: 400px;
    background-color: rgb(251, 251, 251);
    border: 2px solid rgb(250, 250, 250);
    border-radius: 15px;
    padding: 4vh 4vw;
    text-align: center;
    color: black;
    box-shadow: 0 0 20px rgba(0,0,0,0.5);
    z-index: 999;">
    
    <h2 style="font-size: 3vh; margin-bottom: 3vh;">用户登录</h2>
    <?php if (!empty($error)): ?>
      <p style="color: red; font-size: 2vh;"><?php echo $error; ?></p>
    <?php endif; ?>
    <form method="post" action="auth.php?redirect=<?php echo urlencode($redirect); ?>">
      <input type="text" name="id" placeholder="用户名" required style="
        width: 80%;
        padding: 1vh;
        font-size: 2vh;
        border-radius: 10px;
        border: 1px solid #ccc;
        margin-bottom: 2vh;"><br>
        
      <input type="password" name="password" placeholder="密码" required style="
        width: 80%;
        padding: 1vh;
        font-size: 2vh;
        border-radius: 10px;
        border: 1px solid #ccc;
        margin-bottom: 2vh;"><br>

      <button type="submit" style="
        width: 85%;
        padding: 1.5vh;
        font-size: 2.2vh;
        font-weight: bold;
        background-color: #ffcc00;
        color: black;
        border: none;
        border-radius: 10px;
        cursor: pointer;">登录</button>
    </form>
  </div>
</body>
</html>
