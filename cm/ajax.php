<?php
// 示例JSON字符串，表示要使用的提示
// 读取 JSON 文件内容


$n_iter = $_POST["n_iter"];
$steps = $_POST["steps"];
$cfg_scale = $_POST["cfg_scale"];
$json_data = file_get_contents('20241114.json');

// 将 JSON 字符串解析为 PHP 关联数组
$prompt = json_decode($json_data, true);
// 设置服务器地址和客户端ID
$client_id = uniqid();
// 修改数组中的值
$prompt["3"]["inputs"]["sampler_name"] = $_POST["sampler_index"];
if ($_POST["seed"]=="-1"){$prompt["3"]["inputs"]["seed"] = rand(10000000,99999999);} else {$prompt["3"]["inputs"]["seed"] = $_POST["seed"];}
$prompt["4"]["inputs"]["ckpt_name"] = $_POST["sd_model_checkpoint"];
$prompt["5"]["inputs"]["width"] = $_POST["width"];
$prompt["5"]["inputs"]["height"] = $_POST["height"];
$prompt["5"]["inputs"]["batch_size"] = $_POST["batch_size"];
$prompt["6"]["inputs"]["text"] = "((masterpiece,bestquality,4k,ultra detailed))".$_POST["prompt"];
$prompt["7"]["inputs"]["text"] = "lowers,low quality,nsfw, bad quality,tits,breasts,tits,nude,Pussy". $_POST["negative_prompt"];

$prompt["9"]["inputs"]["filename_prefix"] = $client_id;


// 创建一个WebSocket连接到服务器
$socket = fsockopen("127.0.0.1", 8189, $errno, $errstr, 30);
if (!$socket) {
    echo "连接失败: $errstr ($errno)";
} else {
    // 向服务器发送提示
    $data = json_encode(["prompt" => $prompt, "client_id" => $client_id]);
    $header = "POST /prompt HTTP/1.1\r\n";
    $header .= "Host: 127.0.0.1:8189\r\n";
    $header .= "Content-Type: application/json\r\n";
    $header .= "Content-Length: " . strlen($data) . "\r\n";
    $header .= "Connection: close\r\n\r\n";
    $header .= $data;
    fwrite($socket, $header);

    // 读取服务器响应
    $response = '';
    while (!feof($socket)) {
        $response .= fgets($socket, 1024);
    }
    fclose($socket);
		$rs='';
    // 处理响应
    list($header, $body) = explode("\r\n\r\n", $response, 2);
    $statusCode = explode(' ', $header)[1];
    if ($statusCode == 200) {
        $responseData = json_decode($body, true);
        //echo  "client_id:".$client_id."<br>body:".$body."<br>header:".$header;
        for ($i = 1; $i <= $_POST["batch_size"]; $i++) {
    			$rs = $rs."|".$client_id . '_0000' . $i . '_.png';
				}


		echo $rs;
				//*/
    } else {
        echo "请求失败，状态码：$statusCode";
    }
}
?>

