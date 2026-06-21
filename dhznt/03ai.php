<?php
// 03ai.php — 最终稳定版

// 不限制 PHP 执行时间（长文本必备）
set_time_limit(0);
ini_set("max_execution_time", 0);

header("Content-Type: application/json; charset=utf-8");

// 读取前端输入
$input = json_decode(file_get_contents("php://input"), true);
$positive = trim($input["positive"] ?? "");

// vLLM 地址
$url = "http://36.133.85.109:8000/v1/chat/completions";

// 构造 Prompt
$payload = [
    "model" => "/d/vllm/models/qwen3",
    "messages" => [
        [
            "role" => "system",
            "content" =>
                "你是一位文案策划专家，非常有创意，熟练针对产品和客户要求，编制非常有创意的广告脚本，内容可以搞笑、曲折、强烈反差感、突出产品优势。\n\n" .
                "任务：根据用户提供的【主推产品】【广告风格】【画面风格】【广告主题】【补充说明】等信息，创作广告脚本。\n\n" .
                "输出要求：\n" .
                "1. 全程使用简体中文。\n" .
                "2. 不要输出 JSON，使用Markdown格式输出。\n" .
                "3. 输出300字左右的广告大纲\n" .
                "4. 广告主题，广告风格和特点。\n" .
                "5. 提供分镜适用于 qwen image 的中文文生图提示词\n" .
                "6. 整体字数需700字左右。\n"
        ],
        [
            "role" => "user",
            "content" =>
                "以下是广告信息，请根据内容生成脚本：\n\n主推产品：" . $positive . " /no_think\n"
        ]
    ],
    "temperature" => 0.4,
    "stream" => false,   // 禁用流式输出
    "max_tokens" => 4000 // 保证完整返回
];

// 发送请求到 vLLM
$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload, JSON_UNESCAPED_UNICODE));
$response = curl_exec($ch);
curl_close($ch);

// 解析模型返回
$data = json_decode($response, true);
$content = trim($data["choices"][0]["message"]["content"] ?? "");

// 清理不必要字符（例如模型可能输出 ```）
$content = preg_replace('/```(json)?/i', '', $content);
$content = str_replace('```', '', $content);
$content = trim($content);

// 输出 JSON 给前端
echo json_encode([
    "content" => $content
], JSON_UNESCAPED_UNICODE);
