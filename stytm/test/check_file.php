<?php
// 配置文件监控参数
$watchPath = 'D:/AiM/ComfyUI-aki-20240925stb/output';
$targetFile = 'guttmann20250121171323_00001.mp4';
$fullPath = $watchPath . DIRECTORY_SEPARATOR . $targetFile;

echo "[" . date('Y-m-d H:i:s') . "] 启动文件监控服务" . PHP_EOL;
echo "监控目录：" . $watchPath . PHP_EOL;
echo "目标文件：" . $targetFile . PHP_EOL;
echo "操作提示：按 Ctrl+Break 可终止监控" . PHP_EOL;
echo str_repeat("-", 50) . PHP_EOL;

// 设置执行超时（仅对Web环境有效）
set_time_limit(0);

try {
    while (true) {
        // 清除文件状态缓存
        clearstatcache(true);

        if (file_exists($fullPath)) {
            echo PHP_EOL . "[" . date('Y-m-d H:i:s') . "] 发现目标文件 ➔ " . $targetFile . PHP_EOL;

            /*********************
            执行下一步操作在此处添加
            例如：
            - 调用外部程序 exec()
            - 发送HTTP请求 file_get_contents()
            - 处理文件 rename()/copy()
            *********************/

            exit("文件处理完成，退出监控" . PHP_EOL);
        } else {
            echo "[" . date('Y-m-d H:i:s') . "] 状态检查：文件尚未生成" . PHP_EOL;
        }

        // 控制台检测中断（仅CLI模式有效）
        if (PHP_SAPI === 'cli' && connection_aborted()) {
            exit("监控已终止" . PHP_EOL);
        }

        // 等待间隔（秒）
        sleep(5);
    }
} catch (Exception $e) {
    exit("发生异常: " . $e->getMessage());
}
