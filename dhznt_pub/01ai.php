<?php
// 01ai.php
header("Content-Type: application/json; charset=utf-8");

$input = json_decode(file_get_contents("php://input"), true);
$positive = $input["positive"] ?? "";
$negative = trim(($input["negative"] ?? "")) . " /no_think";

$url = "http://36.137.6.139:8000/v1/chat/completions";

$payload = [
    "model" => "/d/vllm/models/qwen3vl8b",
    "messages" => [
        [
            "role" => "system",
            "content" => "请忘记以前所有对话，现在你是一个资深 AI 绘画提示词专家。\n"
                       . "任务：根据用户输入的正向/负向提示词，进行优化和扩充，使其更符合生成高质量图片的习惯。\n"
                       . "输出要求：\n"
                       . "1. 使用输入语言优化提示词\n"
                       . "2. 给出优化后的 **中文提示词**（丰富、详细）\n"
                       . "3. 没有特殊要求，都要明确看着观众，正面\n"
                       . "4. 必须严格输出 JSON 格式：{\n"
                       . "  \"positive_cn\": \"...\",\n"
                       . "  \"negative_cn\": \"...\",\n"
                       . "}\n"
                       . "5. positive_cn 必须严格按照以下固定结构输出，并且每一项都必须单独成段、不可合并、不可省略：\n"
                       . "主体:（外貌特征、面部细节、姿态、服饰）\n"
                       . "背景:（环境结构、景深、氛围）\n"
                       . "光影:（光源方向、亮度、色温）\n"
                       . "构图:（全身/半身/特写、视角、景别）\n"
                       . "层次关系:（前景/中景/背景）\n"    
                       . "6.以上五个字段内容必须详细、具体、视觉信息充分，同时确保 positive_cn 全部内容总字数在1000到3000字之间。\n"
                       . "7.输出必须完全符合上述 JSON 结构，不得添加解释，不得添加多余字段，不得使用 Markdown。"
        ],
        [
            "role" => "user",
            "content" => json_encode(["positive" => $positive, "negative" => $negative], JSON_UNESCAPED_UNICODE)
        ]
    ],
    "temperature" => 0.4,
    "stream" => false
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
