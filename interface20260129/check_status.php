<?php
// 设置ComfyUI接口URL
$comfyui_url = 'http://36.133.109.183:7722/status';

// 发送GET请求到ComfyUI接口
$response = file_get_contents($comfyui_url);

// 检查请求是否成功
if ($response === FALSE) {
    die('Error occurred while fetching data from ComfyUI API.');
}

// 解析返回的JSON数据
$data = json_decode($response, true);

// 检查返回数据是否有效
if (isset($data['queue']) && isset($data['task'])) {
    // 获取任务队列信息
    $queue = $data['queue'];
    $task = $data['task'];
    
    // 输出任务队列数量、任务ID、当前运行ID、运行节点和百分比
    echo "任务队列数量: " . $queue['total'] . "<br>";
    echo "当前任务ID: " . $task['prompt_id'] . "<br>";
    echo "当前运行ID: " . $task['state'] . "<br>";

    // 输出每个节点的运行信息
    if (isset($task['result']) && is_array($task['result'])) {
        foreach ($task['result'] as $node) {
            echo "节点ID: " . $node['node_id'] . "<br>";
            echo "进度: " . (isset($node['progress']) ? $node['progress'] : 'N/A') . "%<br>";
        }
    } else {
        echo "没有节点信息<br>";
    }
} else {
    echo "无法获取任务队列信息<br>";
}
?>
