<?php

// 递归获取指定目录及其子文件夹中的所有文件路径
function getFiles($dir, $baseUrl, $usernamePrefix = '') {
    $files = [];

    // 确认目录存在
    if (!is_dir($dir)) {
        echo "目录不存在: " . htmlspecialchars($dir);
        return $files;
    }

    // 获取目录中的所有文件
    $allFiles = scandir($dir);

    // 检查 scandir 是否成功读取目录
    if ($allFiles === false) {
        echo "无法读取目录: " . htmlspecialchars($dir);
        return $files;
    }

    // 处理所有文件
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
                $webPath = str_replace(
                    ['D:/comfyui', '\\'],
                    ['', '/'],
                    $filePath
                );

                // 确保转换后的路径不会重复加上 '/output'
                if (strpos($webPath, '/output') === 0) {
                    $webPath = substr($webPath, strlen('/output'));
                }

                // 拼接 baseUrl 和文件路径
                $webPath = $baseUrl . $webPath;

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
                    'local_path' => $filePath // 本地文件路径
                ];
            }
        }
    }

    // 按修改时间倒序排序
    usort($files, function($a, $b) {
        return $b['mtime'] - $a['mtime'];
    });

    // 提取排序后的文件路径
    $sortedPaths = [];
    foreach ($files as $file) {
        $sortedPaths[] = $file['path'];
    }

    return $files; // 返回所有文件的详细信息，包括本地路径
}

// 调用示例
$dir = 'D:/comfyui/output';  // 目录路径
$baseUrl = 'http://localhost:7710/output';  // 网页路径
$usernamePrefix = '';  // 可根据需求传入用户名前缀

// 获取文件
$imageFiles = getFiles($dir, $baseUrl, $usernamePrefix);

// 输出文件路径
echo "<h3>最终文件信息：</h3><pre>";
print_r($imageFiles);
echo "</pre>";
?>
