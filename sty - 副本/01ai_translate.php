<?php
// 01ai.php
header("Content-Type: application/json; charset=utf-8");

$input = json_decode(file_get_contents("php://input"), true);
$positive = $input["positive"] ?? "";
$negative = trim(($input["negative"] ?? "")) . " /no_think";

$url = "http://36.133.85.109:8000/v1/chat/completions";

$payload = [
    "model" => "/d/vllm/models/qwen3", // ⚠️ 换成你实际部署的模型
    "messages" => [
        [
            "role" => "system",
             "content" => "你是一个熟悉中文，英文，日文，韩文的翻译专家，擅长 Stable Diffusion / ComfyUI。\n"
                               . "任务：根据用户输入的正向/负向提示词，任务是将用户输入的中文、日文、韩文等不同语言翻译成英文，仅输出英文，不要解释，不要保留原文。\n"
                       . "输出要求：\n"
                       . "1. 使用输入语言优化提示词\n"
                       . "2. 给出翻译后的英文提示词（准确、表达清晰和优雅）\n"
                       . "3. 必须严格输出 JSON 格式：{\n"
                       . "  \"positive_en\": \"...\",\n"
                       . "  \"negative_en\": \"...\"\n"
                       . "}\n"
                       . "不要添加任何解释说明，不要加 Markdown 标记。"
        ],
        [
            "role" => "user",
            "content" => json_encode(["positive" => $positive, "negative" => $negative], JSON_UNESCAPED_UNICODE)
        ]
    ],
    "temperature" => 0.4
];

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload, JSON_UNESCAPED_UNICODE));
$response = curl_exec($ch);
curl_close($ch);

$data = json_decode($response, true);
$content = trim($data["choices"][0]["message"]["content"] ?? "{}");

// 清理多余符号
$content = preg_replace('/```(json)?/i', '', $content);
$content = str_replace('```', '', $content);
$content = trim($content);

// 解析 JSON
$result = json_decode($content, true);

// 容错正则提取
if (!$result && preg_match('/\{(?:[^{}]|(?R))*\}/s', $content, $matches)) {
    $result = json_decode($matches[0], true);
}

// 如果还是失败，写日志 & 返回原始
if (!$result) {
    file_put_contents("debug.log", "==== 原始返回 ====\n" . $content . "\n\n", FILE_APPEND);
    $result = [
        "positive_cn" => "解析失败",
        "negative_cn" => "解析失败",
        "raw" => $content
    ];
}

echo json_encode($result, JSON_UNESCAPED_UNICODE);
