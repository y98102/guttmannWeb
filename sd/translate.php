<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
     <link rel="stylesheet" href="css.css">
    <title>翻译测试</title>
  
</head>
<body>
	<?php

// 获取 POST 数据
$prompt_cn = $_POST['prompt'];
$negative_prompt_cn = $_POST['negative_prompt'];


// 翻译内容
$prompt = translate($prompt_cn , 'zh-CN', 'en');
$negative_prompt = translate($negitive_prompt_cn , 'zh-CN', 'en');
// 输出翻译结果
echo $prompt.'<br>';
echo $negative_prompt;

function translate($text, $source_language, $target_language) {
    // 使用 Google 翻译 API 翻译内容
    $url = 'https://translate.googleapis.com/translate_a/single?client=gtx&sl=' . $source_language . '&tl=' . $target_language . '&dt=t&q=' . urlencode($text);
    $response = file_get_contents($url);
    $result = json_decode($response, true);

    // 返回翻译结果
    return $result['translations'][0]['translatedText'];
}

?>
</body>
</html>
