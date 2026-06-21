<?php
// 通用参数显示页面
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>传入参数</title>
</head>
<body style="font-family: monospace; padding: 20px;">
    <h2>POST 参数 (<?php echo count($_POST); ?> 个)</h2>
    <pre><?php
    if (empty($_POST)) {
        echo "无 POST 参数\n";
    } else {
        foreach ($_POST as $key => $value) {
            echo htmlspecialchars($key) . ":\n";
            if (is_array($value)) {
                foreach ($value as $i => $v) {
                    echo "  [" . $i . "] " . htmlspecialchars($v) . "\n";
                }
            } else {
                echo "  " . htmlspecialchars($value) . "\n";
            }
        }
    }
    ?></pre>

    <h2>FILES 参数 (<?php echo count($_FILES); ?> 个)</h2>
    <pre><?php
    if (empty($_FILES)) {
        echo "无文件上传\n";
    } else {
        foreach ($_FILES as $key => $file) {
            echo htmlspecialchars($key) . ":\n";
            if (is_array($file['name'])) {
                for ($i = 0; $i < count($file['name']); $i++) {
                    echo "  [" . $i . "] " . htmlspecialchars($file['name'][$i]) . " (" . $file['size'][$i] . " bytes)\n";
                }
            } else {
                echo "  " . htmlspecialchars($file['name']) . " (" . $file['size'] . " bytes)\n";
            }
        }
    }
    ?></pre>

    <br><a href="05flmov.php">返回</a>
</body>
</html>