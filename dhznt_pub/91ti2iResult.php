<?php
// 91ti2iResult.php
// 轮询 output 路径，检测文件是否生成

$filenamePrefix = isset($_GET['prefix']) ? $_GET['prefix'] : '';
$outputDir = __DIR__ . "/output";  // 假设 output 在同级目录
$timeout = 60;  // 最大等待时间（秒）
$interval = 2;  // 每次检查间隔（秒）
$startTime = time();

if (empty($filenamePrefix)) {
    die("请提供 prefix 参数，例如：91ti2iResult.php?prefix=test");
}

echo "正在等待文件生成: 前缀 = <b>{$filenamePrefix}</b><br>\n";
ob_flush();
flush();

$fileFound = null;

while ((time() - $startTime) < $timeout) {
    $files = glob($outputDir . '/' . $filenamePrefix . '*');

    if (!empty($files)) {
        $fileFound = $files[0];
        break;
    }

    sleep($interval);
}

// 输出结果
if ($fileFound) {
    $basename = basename($fileFound);
    echo "文件已生成: <a href='output/{$basename}' target='_blank'>{$basename}</a><br>\n";
    if (preg_match('/\.(png|jpg|jpeg|gif)$/i', $basename)) {
        echo "<img src='../output/output/{$basename}' style='max-width:600px;'><br>\n";
    }
} else {
    echo "超时 {$timeout} 秒，未找到包含前缀 {$filenamePrefix} 的文件。\n";
}
?>
