<?php
// 配置路径（全部转换为Windows格式）
$pythonExe = '"D:\\AiM\\ComfyUI-aki-20240925stb\\python\\python.exe"';  // 注意双引号包裹防止空格路径
$scriptPath = '"D:\\AiM\\wav2lip\\inference.py"';
$checkpoint = '"D:\\AiM\\wav2lip\\wav2lip_gan.pth"';

// 输入输出文件（注意转义）
$faceVideo = 'D:\\AiM\\ComfyUI-aki-20240925stb\\output\\wans21_00053.mp4';
$audioFile = 'D:\\AiM\\1.wav';
$outputFile = 'D:\\AiM\\output\\synced_'.time().'.mp4';

// 构建命令
$command = "{$pythonExe} {$scriptPath}   --checkpoint_path {$checkpoint}  --face {$faceVideo}  --audio {$audioFile}  --outfile {$outputFile} ";

// 执行命令
set_time_limit(0);  // 解除30秒超时限制
exec($command, $output, $return_var);

// 结果处理
if($return_var == 0) {
    echo "生成成功：<br>".nl2br(implode("\n", $output));
} else {
    echo "错误代码：{$return_var}<br>".nl2br(implode("\n", $output));
}
?>
