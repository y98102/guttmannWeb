<?php
// 检查是否存在文件数据
if (isset($_FILES['face_image']) && !empty($_FILES['face_image']['name'])) {
    // 文件存在，执行上传操作
    $fileTmpPath = $_FILES['face_image']['tmp_name'];
    $fileName = $_FILES['face_image']['name'];
    $uploadDir = 'D:/comfyui/input/';  // 目标上传目录
    $destination = $uploadDir . $fileName;

    // 尝试将文件移动到目标目录
    if (move_uploaded_file($fileTmpPath, $destination)) {
        // 返回 JSON 响应，包含文件名和上传成功的消息
        echo json_encode(["status" => "success", "message" => "文件上传成功", "file" => $fileName]);
    } else {
        // 上传失败
        echo json_encode(["status" => "error", "message" => "文件上传失败"]);
    }
} else {
    // 没有文件上传
    echo json_encode(["status" => "error", "message" => "没有文件上传或发生错误"]);
}
?>
