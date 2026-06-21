<?php 
// 获取ComfyUI任务队列数量的函数
function getComfyQueueSize($comfyui) {
    $ch = curl_init($comfyui . "/queue");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    
    $response = curl_exec($ch);
    $queueInfo = [
        'running' => 0,
        'pending' => 0,
        'total' => 0
    ];
    
    if ($response !== false) {
        $data = json_decode($response, true);
        if (isset($data['queue_running'])) {
            $queueInfo['running'] = count($data['queue_running']);
        }
        if (isset($data['queue_pending'])) {
            $queueInfo['pending'] = count($data['queue_pending']);
        }
        $queueInfo['total'] = $queueInfo['running'] + $queueInfo['pending'];
    }
    
    curl_close($ch);
    return $queueInfo;
}
?>