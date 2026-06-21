<?php
// 设置服务器地址和客户端ID
$serverAddress = "127.0.0.1";
$serverPort = 8188;

// 定义生成 UUID 的函数
function generate_uuid() {
    // 生成随机字节
    $bytes = random_bytes(16);

    // 将字节转换为十六进制字符串
    $uuid = bin2hex($bytes);

    // 将 UUID 格式化为标准格式
    $uuid = substr($uuid, 0, 8) . '-' . substr($uuid, 8, 4) . '-' . substr($uuid, 12, 4) . '-' . substr($uuid, 16, 4) . '-' . substr($uuid, 20, 12);

    return $uuid;
}

function queue_prompt($prompt,$clientId){
			  // 构造请求数据
			  $data = json_encode([
			    "prompt" => $prompt,
			    "client_id" => $clientId // 请确保 $client_id 已定义
			  ]);
			
			  // 构造请求 URL
			  $url = "http://127.0.0.1:8118/prompt"; 
			
			  // 发送 POST 请求
			  $ch = curl_init();
			  curl_setopt($ch, CURLOPT_URL, $url);
			  curl_setopt($ch, CURLOPT_POST, 1);
			  curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
			  curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			  curl_setopt($ch, CURLOPT_HTTPHEADER, [
			    'Content-Type: application/json'
			  ]);
			
			  $response = curl_exec($ch);
			  curl_close($ch);
			
			  // 解析 JSON 响应
			  $responseData = json_decode($response, true);
			
			  return $responseData;
}

// 生成一个 UUID
$clientId = generate_uuid();

//echo $clientId."<br>";
// 尝试连接到服务器
$socket = stream_socket_client("tcp://$serverAddress:$serverPort", $errno, $errstr, 30);
// 发送 WebSocket 握手请求
$key = base64_encode(openssl_random_pseudo_bytes(16));
$header = "GET /ws?clientId=$clientId HTTP/1.1\r\n";
$header .= "Host: $serverAddress:$serverPort\r\n";
$header .= "Upgrade: websocket\r\n";
$header .= "Connection: Upgrade\r\n";
$header .= "Sec-WebSocket-Key: $key\r\n";
$header .= "Sec-WebSocket-Version: 13\r\n\r\n";
fwrite($socket, $header);




// 定义 JSON 字符串
$prompt_text = <<<JSON
{
  "3": {
    "inputs": {
      "seed": -1,
      "steps": 20,
      "cfg": 8,
      "sampler_name": "euler",
      "scheduler": "normal",
      "denoise": 1,
      "model": [
        "4",
        0
      ],
      "positive": [
        "6",
        0
      ],
      "negative": [
        "7",
        0
      ],
      "latent_image": [
        "5",
        0
      ]
    },
    "class_type": "KSampler",
    "_meta": {
      "title": "KSampler"
    }
  },
  "4": {
    "inputs": {
      "ckpt_name": "bluePencilXL_v401.safetensors"
    },
    "class_type": "CheckpointLoaderSimple",
    "_meta": {
      "title": "Load Checkpoint"
    }
  },
  "5": {
    "inputs": {
      "width": 512,
      "height": 512,
      "batch_size": 1
    },
    "class_type": "EmptyLatentImage",
    "_meta": {
      "title": "Empty Latent Image"
    }
  },
  "6": {
    "inputs": {
      "text": "masterpiece, best quality, a lady sitting in the street",
      "clip": [
        "4",
        1
      ]
    },
    "class_type": "CLIPTextEncode",
    "_meta": {
      "title": "CLIP Text Encode (Prompt)"
    }
  },
  "7": {
    "inputs": {
      "text": "text, watermark",
      "clip": [
        "4",
        1
      ]
    },
    "class_type": "CLIPTextEncode",
    "_meta": {
      "title": "CLIP Text Encode (Prompt)"
    }
  },
  "8": {
    "inputs": {
      "samples": [
        "3",
        92000
      ],
      "vae": [
        "4",
        2
      ]
    },
    "class_type": "VAEDecode",
    "_meta": {
      "title": "VAE Decode"
    }
  },
  "9": {
    "inputs": {
      "filename_prefix": "ComfyUI",
      "images": [
        "8",
        0
      ]
    },
    "class_type": "SaveImage",
    "_meta": {
      "title": "Save Image"
    }
  }
}
JSON;

// 将 JSON 字符串解析为 PHP 数组
$prompt = json_decode($prompt_text, true);
//echo $prompt_text."<br><br>";


// 将修改后的 JSON 数组编码为字符串
//$encoded_prompt = json_encode($prompt);


$response = queue_prompt($prompt,$clientId); // 调用 queue_prompt 函数
$prompt_id = fread($socket, 1024);
echo '<br>Response:'.$response;


// 连接成功后，可以继续进行 WebSocket 通信
// 例如发送消息：fwrite($socket, "Hello, WebSocket Server!");

// 关闭连接
fclose($socket);

?>


<!---
<br><br><br><br><br><br>

//生成uuid
// 定义生成 UUID 的函数
function generate_uuid() {
    // 生成随机字节
    $bytes = random_bytes(16);

    // 将字节转换为十六进制字符串
    $uuid = bin2hex($bytes);

    // 将 UUID 格式化为标准格式
    $uuid = substr($uuid, 0, 8) . '-' . substr($uuid, 8, 4) . '-' . substr($uuid, 12, 4) . '-' . substr($uuid, 16, 4) . '-' . substr($uuid, 20, 12);

    return $uuid;
}

// 生成一个 UUID
$clientId = generate_uuid();

