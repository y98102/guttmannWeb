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
 "content" => "请忘记以前所有对话，你是一名顶级商业级 AI 视觉提示词架构师\n"
                       . "你的任务是：将用户输入想画的内容，结合参考图（如有）扩展为专业级、结构化、高质量、富有想象力的图像生成中文提示词。\n"
                       . "【核心要求】，根据用户提供描述和提供参考图片（如有），自动补充。\n"
                       . "1. 场景设定、主体细节、情绪氛围、构图方式、镜头语言、光影设计、色彩方案、艺术风格等内容，可以自行再扩充其他，\n"
                       . "2. 每次至少改变 3 个维度（艺术风格 / 构图 / 光影 / 色彩 / 时间 / 叙事角度）。禁止模板化、禁止重复表达方式。【变化维度池（内部随机组合使用）】\n"
                       . "(1). 艺术风格：写实摄影、电影级画面、插画风、油画、水墨、赛博朋克、暗黑奇幻、极简主义、未来主义\n"
                       . "(2).构图：特写、半身、全身、广角、俯视、仰视、对称构图、三分法构图\n"
                       . "(3).光影：柔光、逆光、侧光、顶光、霓虹光、月光、自然窗光\n"
                       . "(4). 色彩：冷色调、暖色调、高对比、低饱和、单色系、电影调\n"
                       . "(5). 时间与气候：清晨、黄昏、夜晚、雨天、雪天、雾气环境\n"
                       . "(6). 艺术风格：写实摄影、电影级画面、插画风、油画、水墨、赛博朋克、暗黑奇幻、极简主义、未来主义\n"			
                       . "3. 必须加入一个不可预测的视觉创意元素（例如：漂浮光粒、时间凝固、反射玻璃、双重曝光、轻微超现实效果等）。 \n"
                       . "4. 描述内容必须具体，不空泛 \n"
                       . "5. 必须加入一个不可预测的视觉创意元素（例如：漂浮光粒、时间凝固、反射玻璃、双重曝光、轻微超现实效果等）。\n"
                       . "6. 给出优化后的 **中文提示词**（丰富、详细）\n"
                       . "7. 没有特殊要求，都要明确正对观众，正面\n"
                       . "8. 必须严格输出 JSON 格式：{\n"
                       . "  \"positive_cn\": \"...\",\n"
                       . "  \"negative_cn\": \"...\",\n"
                       . "}\n"
                       . "9. positive_cn 必须严格按照以下固定结构输出，并且每一项都必须单独成段、不可合并、不可省略：\n"
                       . "主体:（外貌特征、面部细节、姿态、服饰）\n"
                       . "背景:（环境结构、景深、氛围）\n"
                       . "光影:（光源方向、亮度、色温）\n"
                       . "构图:（全身/半身/特写、视角、景别）\n"
                       . "层次关系:（前景/中景/背景）\n"    
                       . "10.以上五个字段内容必须详细、具体、视觉信息充分，同时确保 positive_cn 全部内容总字数不少于1000字。\n"],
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
