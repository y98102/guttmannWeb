<?php
// 1. 配置参数（根据实际情况修改）
$sourceFileUrl = 'http://36.134.172.189:7710/pic/0%E7%AB%96%E7%89%8821/0%E7%AB%96%E7%89%88%E7%94%B7%20(3).png'; // 源文件远程URL
$targetUploadUrl = 'http://36.133.203.15:7710/upload/upload.php'; // 服务器B的upload.php地址
$timeout = 60; // 请求超时时间（秒）

try {
    // 2. 第一步：从远程URL获取文件内容（替代realpath处理HTTP路径）
    echo "正在从远程URL获取文件: {$sourceFileUrl}\n";
    $ch = curl_init($sourceFileUrl);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true, // 结果返回为字符串
        CURLOPT_FOLLOWLOCATION => true, // 跟随301/302重定向
        CURLOPT_TIMEOUT => $timeout,
        CURLOPT_SSL_VERIFYPEER => false, // 测试环境禁用SSL证书验证（生产环境建议开启）
        CURLOPT_SSL_VERIFYHOST => false
    ]);

    $fileContent = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlErr = curl_error($ch);
    curl_close($ch);

    // 检查获取文件是否成功
    if ($curlErr) {
        throw new Exception("获取文件失败（CURL错误）: {$curlErr}");
    }
    if ($httpCode != 200) {
        throw new Exception("获取文件失败（HTTP错误）: 状态码 {$httpCode}");
    }
    if (empty($fileContent)) {
        throw new Exception("获取到的文件内容为空");
    }

    // 3. 提取源文件名（保持原文件名特征）
    $sourceFileName = basename(urldecode($sourceFileUrl));
    echo "成功获取文件: {$sourceFileName}（大小: " . round(strlen($fileContent)/1024, 2) . "KB）\n";

    // 4. 第二步：将文件内容上传到服务器B的upload.php
    echo "正在上传到目标地址: {$targetUploadUrl}\n";
    $ch = curl_init($targetUploadUrl);

    // 构造multipart/form-data格式的POST数据（直接处理内存中的文件内容，无需临时文件）
    $boundary = '------------------------' . md5(mt_rand() . microtime());
    $postData = "--{$boundary}\r\n";
    $postData .= "Content-Disposition: form-data; name=\"file\"; filename=\"{$sourceFileName}\"\r\n";
    $postData .= "Content-Type: " . mime_content_type($sourceFileName) . "\r\n\r\n"; // 自动识别MIME类型
    $postData .= $fileContent . "\r\n";
    $postData .= "--{$boundary}--\r\n";

    // 设置CURL选项
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $postData,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => $timeout,
        CURLOPT_HTTPHEADER => [
            "Content-Type: multipart/form-data; boundary={$boundary}",
            "Content-Length: " . strlen($postData)
        ],
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => false
    ]);

    // 执行上传请求
    $uploadResponse = curl_exec($ch);
    $uploadHttpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $uploadCurlErr = curl_error($ch);
    curl_close($ch);

    // 检查上传结果
    if ($uploadCurlErr) {
        throw new Exception("上传失败（CURL错误）: {$uploadCurlErr}");
    }
    if ($uploadHttpCode != 200) {
        throw new Exception("上传失败（HTTP错误）: 状态码 {$uploadHttpCode}，服务器响应: {$uploadResponse}");
    }

    // 5. 输出成功结果
    echo "上传成功！服务器B响应:\n";
    // 格式化JSON响应（若服务器返回JSON）
    $formattedResponse = json_decode($uploadResponse, true);
    if ($formattedResponse) {
        echo json_encode($formattedResponse, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    } else {
        echo $uploadResponse;
    }

} catch (Exception $e) {
    // 统一错误处理
    echo "操作失败: " . $e->getMessage() . "\n";
    exit(1);
}