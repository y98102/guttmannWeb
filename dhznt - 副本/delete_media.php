<?php
header('Content-Type: application/json; charset=utf-8');

$data = json_decode(file_get_contents('php://input'), true);
$media = $data['media'] ?? '';

$basePath = 'D:/comfyui';

// ✅ 允许删除的文件类型（图片、视频、音频）
$allowedExtensions = [
    'jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp',        // 图片
    'mp4', 'mov', 'avi', 'mkv', 'webm',                // 视频
    'mp3', 'wav', 'ogg', 'flac', 'm4a'                 // 音频
];

if (!$media) {
    echo json_encode(['status' => 'fail', 'msg' => '未收到文件路径']);
    exit;
}

// ✅ 格式化路径
$media = str_replace('\\', '/', $media);

$media = str_replace('../output', $basePath.'/output', $media);

$file = str_replace('/', DIRECTORY_SEPARATOR, $media);

// ✅ 检查文件存在与类型
if (!file_exists($file) || !is_file($file)) {
    echo json_encode(['status' => 'fail', 'msg' => '文件不存在'].$media);
    exit;
}

$ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
if (!in_array($ext, $allowedExtensions)) {
    echo json_encode(['status' => 'fail', 'msg' => '不允许删除该类型文件']);
    exit;
}

// ✅ 删除文件
if (@unlink($file)) {
    echo json_encode(['status' => 'ok', 'msg' => '文件已删除']);
} else {
    echo json_encode(['status' => 'fail', 'msg' => '删除失败']);
}
