<?php
// 允许来自任何源的请求（根据需要可以限制为特定的前端域）
header("Access-Control-Allow-Origin: *");  // 允许所有域名的请求
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");  // 允许的 HTTP 请求方法
header("Access-Control-Allow-Headers: Content-Type");  // 允许的请求头

$username = $_POST['username'] ?? 'zyy';  // 当前登录用户名
$width = '';
$height = '';
header('Content-Type: application/json; charset=UTF-8');

// 获取指定目录及其子文件夹中的所有文件路径（递归）
function getFiles($dir, $baseUrl, $usernamePrefix = '') {
    $files = [];

    // 确认目录存在
    if (!is_dir($dir)) {
        echo json_encode(["error" => "目录不存在: " . htmlspecialchars($dir)]);
        return $files;
    }

    // 获取目录中的所有文件
    $allFiles = scandir($dir);
    foreach ($allFiles as $file) {
        if ($file == '.' || $file == '..') continue;

        $filePath = $dir . '/' . $file;

        if (is_dir($filePath)) {
            // 递归遍历子目录
            $files = array_merge($files, getFiles($filePath, $baseUrl, $usernamePrefix));
        } else {
            // 仅保留图片文件
            if (preg_match('/\.(jpg|jpeg|png|gif)$/i', $file)) {
                // 检查是否以用户名开头
                if ($usernamePrefix && strpos($file, $usernamePrefix) !== 0) {
                    continue;
                }

                // 转换为网页路径
                $img_name = str_replace(
                    ['D:/comfyui/output/zyy/', '\\'],
                    ['', '/'],
                    $filePath
                );

                // 确保前缀正确拼接baseUrl
                if ($baseUrl && strpos($img_name, $baseUrl) !== 0) {
                    $webPath = $baseUrl . "/" . $img_name;
                }

                // 获取文件修改时间
                $mtime = filemtime($filePath);
                if ($mtime === false) {
                    // 如果修改时间获取失败，使用当前时间作为默认值
                    $mtime = time();
                }

                // 存储文件路径、修改时间和本地路径
                $files[] = [
                    'path' => $webPath,      // 网页路径
                    'mtime' => $mtime,       // 修改时间
                    'name' => $img_name,
                    'local_path' => $filePath // 本地文件路径
                ];
            }
        }
    }

    // 按修改时间倒序排序
    usort($files, function($a, $b) {
        return $b['mtime'] - $a['mtime'];
    });

    return $files;
}

// ====== 配置部分 ======
$imageFolder = 'D:/comfyui/output/zyy';  // 图片文件夹路径
$baseUrl = '../output/zyy';  // 设置你的基本 URL，替换为你实际的 URL
$usernamePrefix = $username ? $username . '_' : '';  // 如果有用户名，则添加前缀

// ====== 获取图片文件 ======
$imageFiles = getFiles($imageFolder, $baseUrl, $usernamePrefix);

// 返回数据
echo json_encode($imageFiles);
?>
