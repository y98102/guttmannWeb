<?php
header('Content-Type: application/json; charset=utf-8');

$data = json_decode(file_get_contents('php://input'), true);
$file = $data['img'] ?? '';

$basePath = 'D:/comfyui';

if (!$file) {
    echo json_encode(['status' => 'fail', 'msg' => '未收到图片路径']);
    echo $file;
    exit;
}

// 格式化路径
$file = str_replace('\\', '/', $file);

$file = str_replace('../', $basePath . '/', $file);

// 去掉多余的斜杠（确保没有重复的斜杠）
$file = preg_replace('#/+#', '/', $file); // 这行代码会将多个斜杠替换成单个斜杠

// 转换为系统默认的路径分隔符（Windows 下是反斜杠）
$file = str_replace('/', DIRECTORY_SEPARATOR, $file);
//$file=../output//test_20251006060043_00001.png
// 删除文件
if (file_exists($file) && is_file($file)) {
    if (@unlink($file)) {
        echo json_encode(['status' => 'ok']);
    } else {
        echo json_encode(['status' => 'fail', 'msg' => '删除失败']);
    }
} else {
    echo json_encode(['status' => 'fail', 'msg' => '文件' . $file. '不存在']);
}
