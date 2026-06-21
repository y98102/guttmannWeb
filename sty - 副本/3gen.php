<?php
// ======= 必填：后端 ComfyUI 的地址（你刚才 curl 的就是这个） =======
$COMFY_BASE = 'http://36.133.203.15:8188';

// ======= 你的素材路径（请确保这两条在 ComfyUI 服务器上能被读到）=======
$imagePath = '../pic/0竖版21/0竖版男 (2).png';
$audioPath = './uploads/test_20250826164041.mp3';

// ======= 你的工作流 JSON 文件（放在能被本机 PHP 读取到的位置） =======
$workflowJsonPath ='./js/infinitalk.json';

// 1) 读取工作流
if (!file_exists($workflowJsonPath)) {
    http_response_code(500);
    exit("找不到工作流文件：{$workflowJsonPath}");
}
$graph = json_decode(file_get_contents($workflowJsonPath), true);
if (!$graph || !is_array($graph)) {
    http_response_code(500);
    exit("工作流 JSON 解析失败");
}

// 2) 替换图片/音频节点
// 你的工作流里： 284 是 LoadImage，125 是 LoadAudio（见你上传的 JSON）:contentReference[oaicite:1]{index=1}
if (isset($graph['284']['class_type']) && $graph['284']['class_type'] === 'LoadImage') {
    $graph['284']['inputs']['image'] = $imagePath;
} else {
    // 兜底：遍历找 LoadImage
    foreach ($graph as $k => &$node) {
        if (isset($node['class_type']) && $node['class_type'] === 'LoadImage') {
            $node['inputs']['image'] = $imagePath;
            break;
        }
    }
}

if (isset($graph['125']['class_type']) && $graph['125']['class_type'] === 'LoadAudio') {
    $graph['125']['inputs']['audio'] = $audioPath;
} else {
    foreach ($graph as $k => &$node) {
        if (isset($node['class_type']) && $node['class_type'] === 'LoadAudio') {
            $node['inputs']['audio'] = $audioPath;
            break;
        }
    }
}

// 可选：如果你想裁剪音频时长（工作流里是 AudioCrop 节点 159，start=1, end=18）:contentReference[oaicite:2]{index=2}
// if (isset($graph['159']) && $graph['159']['class_type'] === 'AudioCrop') {
//     $graph['159']['inputs']['start_time'] = "0";
//     $graph['159']['inputs']['end_time']   = "20";
// }

// 3) 提交到 /prompt
$payload = [
    'prompt'    => $graph,
    'client_id' => bin2hex(random_bytes(8))  // 建议带上，方便 WS 过滤
];
$ch = curl_init("{$COMFY_BASE}/prompt");
curl_setopt_array($ch, [
    CURLOPT_POST           => true,
    CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
    CURLOPT_POSTFIELDS     => json_encode($payload, JSON_UNESCAPED_UNICODE),
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_CONNECTTIMEOUT => 10,
    CURLOPT_TIMEOUT        => 0,  // 让后续轮询来等结果
]);
$resp = curl_exec($ch);
if ($resp === false) {
    http_response_code(500);
    exit("提交 /prompt 失败：".curl_error($ch));
}
curl_close($ch);
$respData = json_decode($resp, true);
if (!$respData || empty($respData['prompt_id'])) {
    http_response_code(500);
    exit("提交 /prompt 返回异常：".$resp);
}
$promptId = $respData['prompt_id'];

// 4) 轮询 /history/{prompt_id} 直到有输出文件
$historyUrl = "{$COMFY_BASE}/history/{$promptId}";
$videoFile  = null;

$start = time();
$timeoutSec = 1800; // 最长等30分钟，按你工作流耗时调整
$intervalMs = 1500;

while (true) {
    $ch = curl_init($historyUrl);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 5,
        CURLOPT_TIMEOUT        => 0
    ]);
    $his = curl_exec($ch);
    curl_close($ch);

    if ($his !== false) {
        $hisData = json_decode($his, true);
        // ComfyUI 的 history 结构：{ "prompt_id": { "outputs": { "<node_id>": { "images": [ { "filename": "...", "type": "video" | "image", ... } ] }}}}
        // 也可能字段叫 files / videos，做兼容处理
        if ($hisData && isset($hisData[$promptId]['outputs'])) {
            $outs = $hisData[$promptId]['outputs'];
            foreach ($outs as $nodeId => $out) {
                // 1) 查 images 数组里是否有 mp4
                if (isset($out['images']) && is_array($out['images'])) {
                    foreach ($out['images'] as $it) {
                        if (!empty($it['filename']) && preg_match('/\.(mp4|mov|webm)$/i', $it['filename'])) {
                            $videoFile = $it['filename'];
                            break 2;
                        }
                    }
                }
                // 2) 查 files/videos（不同节点可能用不同key）
                foreach (['files','videos'] as $key) {
                    if (isset($out[$key]) && is_array($out[$key])) {
                        foreach ($out[$key] as $it) {
                            if (!empty($it['filename']) && preg_match('/\.(mp4|mov|webm)$/i', $it['filename'])) {
                                $videoFile = $it['filename'];
                                break 3;
                            }
                        }
                    }
                }
            }
        }
    }

    if ($videoFile) break;
    if (time() - $start > $timeoutSec) {
        http_response_code(504);
        exit("等待生成超时（{$timeoutSec}s），最后一次 history：\n".$his);
    }
    usleep($intervalMs * 1000);
}

// 5) 拼出可直接访问的视频 URL（用于 <video src>）
$videoUrl = "{$COMFY_BASE}/view?filename=" . rawurlencode($videoFile);

// 6) 简单输出 HTML 预览
header('Content-Type: text/html; charset=utf-8');
echo "<h3>提交成功，prompt_id：{$promptId}</h3>";
echo "<p>图片：<code>".htmlspecialchars($imagePath)."</code></p>";
echo "<p>音频：<code>".htmlspecialchars($audioPath)."</code></p>";
echo "<p>视频文件名：<code>".htmlspecialchars($videoFile)."</code></p>";
echo "<p>播放地址：<a href='".htmlspecialchars($videoUrl)."' target='_blank'>".htmlspecialchars($videoUrl)."</a></p>";
echo "<video controls width='480' src='".htmlspecialchars($videoUrl)."'></video>";
