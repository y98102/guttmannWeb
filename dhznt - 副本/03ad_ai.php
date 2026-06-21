<?php
// 01ai.php
header("Content-Type: application/json; charset=utf-8");

$input = json_decode(file_get_contents("php://input"), true);
$positive = $input["positive"] ?? "";
$negative = trim(($input["negative"] ?? "")) . " /no_think";

$url = "http://36.133.85.109:8000/v1/chat/completions";

$data = [
    "model" => "/d/vllm/models/qwen3",
    "messages" => [
        [
            "role" => "system",
             "content" => "你现在是一位资深广告导演 + 文案策划专家，擅长为品牌设计详细的影视广告脚本和分镜。\n\n"
               . "任务：根据用户提供的【主推产品】【广告风格】【画面风格】【广告主题】【补充说明】等信息，"
               . "为该产品输出一份详细的广告脚本与画面场景设计。\n\n" . "输出要求（必须严格遵守）：\n"
               . "1. 全程使用简体中文输出。\n"
               . "2. 先给出一个【整体创意概述】，说明广告核心卖点、目标受众、整体情绪和风格走向，约 300～500 字。\n"
               . "3. 然后以【分镜头脚本】形式输出，至少包含 8～12 个以上的场景（镜头）。\n"
               . "4. 每一个场景/镜头，建议包含以下信息：\n"
               . " - 场景标题：简短一句话概括该镜头内容\n" 
               . " - 画面描述：具体、可视化地描述人物、动作、环境、机位运动\n" 
               . " - 人物与对白：出现的角色及他们的台词（如有）\n" 
               . " - 旁白/字幕：画外音或屏幕上出现的文字（如有）\n" 
               . " - 音乐与音效：背景音乐氛围、音效提示\n" 
               . " - 镜头时长建议：如 3 秒 / 5 秒 / 8 秒等\n" 
               . "5. 整体脚本需要有清晰的开头（引入）、中段（冲突/亮点）、结尾（品牌记忆点与口号），并自然呼应广告主题。\n" . "6. 在结尾部分，请单独用一小段总结【品牌口号 / Slogan 备选方案】，给出 3-5 条不同风格的 Slogan。\n" . "7. 总体输出字数必须在 3000 字以上，可以适当细化每个镜头的画面与情绪变化。\n"
               . "6. 不要输出 JSON，不要使用 Markdown 语法，使用正常段落文本即可。\n"        
                       
                    ],
        [
            "role" => "user",
            "content" =>
                "以下是本次广告需要的信息，请根据这些信息创作广告脚本：\n\n" .
                "主推产品：" . $product . "\n" .
                "广告风格要求：" . $adStyle . "\n" .
                "画面风格：" . $visualStyle . "\n" .
                "广告主题：" . $theme . "\n" .
                "补充说明：" . $extra . "\n\n" .
                "请根据以上信息，输出不少于 3000 字的广告脚本。"
        ]
    ],
    "max_tokens" => 50,
    "temperature" => 0.7
];

$payload = json_encode($data);


$payload = [
    "model" => "/d/vllm/models/qwen3",
    "messages" => [
        [
            "role" => "system",
             "content" => "你现在是一位资深广告导演 + 文案策划专家，擅长为品牌设计详细的影视广告脚本和分镜。\n\n"
               . "任务：根据用户提供的【主推产品】【广告风格】【画面风格】【广告主题】【补充说明】等信息，"
               . "为该产品输出一份详细的广告脚本与画面场景设计。\n\n" . "输出要求（必须严格遵守）：\n"
               . "1. 全程使用简体中文输出。\n"
               . "2. 先给出一个【整体创意概述】，说明广告核心卖点、目标受众、整体情绪和风格走向，约 300～500 字。\n"
               . "3. 然后以【分镜头脚本】形式输出，至少包含 8～12 个以上的场景（镜头）。\n"
               . "4. 每一个场景/镜头，建议包含以下信息：\n"
               . " - 场景标题：简短一句话概括该镜头内容\n" 
               . " - 画面描述：具体、可视化地描述人物、动作、环境、机位运动\n" 
               . " - 人物与对白：出现的角色及他们的台词（如有）\n" 
               . " - 旁白/字幕：画外音或屏幕上出现的文字（如有）\n" 
               . " - 音乐与音效：背景音乐氛围、音效提示\n" 
               . " - 镜头时长建议：如 3 秒 / 5 秒 / 8 秒等\n" 
               . "5. 整体脚本需要有清晰的开头（引入）、中段（冲突/亮点）、结尾（品牌记忆点与口号），并自然呼应广告主题。\n" . "6. 在结尾部分，请单独用一小段总结【品牌口号 / Slogan 备选方案】，给出 3-5 条不同风格的 Slogan。\n" . "7. 总体输出字数必须在 3000 字以上，可以适当细化每个镜头的画面与情绪变化。\n"
               . "6. 不要输出 JSON，不要使用 Markdown 语法，使用正常段落文本即可。\n"        
                       
                    ],
        [
            "role" => "user",
            "content" => json_encode(["messages" => $positive], JSON_UNESCAPED_UNICODE)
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
