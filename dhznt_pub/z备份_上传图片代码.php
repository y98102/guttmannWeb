<?php
// 确保中文显示正常
header('Content-Type: text/html; charset=utf-8');

// 打印接收到的所有内容
echo '<h2>接收到的表单数据：</h2>';
echo '<pre>';
print_r($_POST);
echo '</pre>';

// 如果有文件上传
if (!empty($_FILES)) {
    echo '<h2>接收到的文件数据：</h2>';
    echo '<pre>';
    print_r($_FILES);
    echo '</pre>';
    
    // 获取ID参数
    $id = isset($_POST['id']) ? $_POST['id'] : 'default';
    
    $uploadDir = 'D:\AiM\ComfyUI-aki-20240925stb\input\\';

        
    // 获取当前时间戳，格式为YYYYmmddHis
    $timestamp = date('YmdHis');
    
    // 处理上传的文件
    $uploadedFiles = [];
    $counter = 1;
    
    // 处理多文件上传（数组形式）
    if (isset($_FILES['face_images']) && is_array($_FILES['face_images']['name'])) {
        $totalFiles = count($_FILES['face_images']['name']);
        
        for ($i = 0; $i < $totalFiles; $i++) {
            if ($_FILES['face_images']['error'][$i] === UPLOAD_ERR_OK) {
                $originalName = $_FILES['face_images']['name'][$i];
                $tmpName = $_FILES['face_images']['tmp_name'][$i];
                $fileSize = $_FILES['face_images']['size'][$i];
                $fileType = $_FILES['face_images']['type'][$i];
                
                // 获取文件扩展名
                $fileExt = pathinfo($originalName, PATHINFO_EXTENSION);
                
                // 生成新文件名：id+YYYYmmddHis+两位序号
                $newFileName = $id . $timestamp . str_pad($counter, 2, '0', STR_PAD_LEFT) . '.' . $fileExt;
                $counter++;
                
                // 保存文件到服务器
                $destination = $uploadDir . $newFileName;
                if (move_uploaded_file($tmpName, $destination)) {
                    $uploadedFiles[] = [
                        'original_name' => $originalName,
                        'new_name' => $newFileName,
                        'size' => $fileSize,
                        'type' => $fileType,
                        'path' => $destination
                    ];
                } else {
                    echo '<p style="color:red;">文件上传失败：' . $originalName . '</p>';
                }
            }
        }
    }
    
    // 显示上传结果
    if (!empty($uploadedFiles)) {
        echo '<h2>上传成功的文件：</h2>';
        echo '<table border="1" cellpadding="5" cellspacing="0">';
        echo '<tr><th>原始文件名</th><th>保存文件名</th><th>文件大小</th><th>文件类型</th><th>保存路径</th></tr>';
        
        foreach ($uploadedFiles as $file) {
            echo '<tr>';
            echo '<td>' . $file['original_name'] . '</td>';
            echo '<td>' . $file['new_name'] . '</td>';
            echo '<td>' . formatFileSize($file['size']) . '</td>';
            echo '<td>' . $file['type'] . '</td>';
            echo '<td>' . $file['path'] . '</td>';
            echo '</tr>';
        }
        
        echo '</table>';
    }
} else {
    echo '<p>没有接收到文件上传</p>';
}

// 文件大小格式化函数
function formatFileSize($bytes) {
    if ($bytes >= 1073741824) {
        $bytes = number_format($bytes / 1073741824, 2) . ' GB';
    } elseif ($bytes >= 1048576) {
        $bytes = number_format($bytes / 1048576, 2) . ' MB';
    } elseif ($bytes >= 1024) {
        $bytes = number_format($bytes / 1024, 2) . ' KB';
    } elseif ($bytes > 1) {
        $bytes = $bytes . ' bytes';
    } elseif ($bytes == 1) {
        $bytes = $bytes . ' byte';
    } else {
        $bytes = '0 bytes';
    }
    
    return $bytes;
}

// 提供返回按钮
?> 

<br><br>
<a href="javascript:history.back()">返回上一页</a>