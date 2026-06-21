<?php
set_time_limit(0);
ini_set("max_execution_time", 0);

header("Content-Type: text/event-stream");
header("Cache-Control: no-cache");
header("X-Accel-Buffering: no");

$positive = trim($_GET["positive"] ?? "");

$url = "http://36.133.85.109:8000/v1/chat/completions";

$payload = [
    "model" => "/d/vllm/models/qwen3",
    "messages" => [
        [
            "role" => "system",
            "content" => "你是一名资深广告导演……（完整内容省略）"
        ],
        [
            "role" => "user",
            "content" => "主推产品：" . $positive
        ]
    ],
    "temperature" => 0.4,
    "stream" => true
];

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload, JSON_UNESCAPED_UNICODE));

// ★★★关键：逐行处理 vLLM 的 SSE 流★★★
curl_setopt($ch, CURLOPT_WRITEFUNCTION, function ($ch, $chunk) {

    // 按行拆分 vLLM 返回的 SSE 数据
    $lines = explode("\n", $chunk);

    foreach ($lines as $line) {

        $line = trim($line);
        if ($line === "") continue;

        // 去掉 “data: ” 前缀（vLLM 自带）
        if (str_starts_with($line, "data:")) {
            $line = substr($line, 5);
            $line = trim($line);
        }

        // 再输出成 SSE 格式给前端
        echo "data: {$line}\n\n";
    }

    // 刷新输出缓冲
    @ob_flush();
    @flush();

    return strlen($chunk);
});

curl_exec($ch);
curl_close($ch);

// 结束标记
echo "data: [DONE]\n\n";
@ob_flush();
@flush();
