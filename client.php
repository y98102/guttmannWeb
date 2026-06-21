<?php
// WebSocket服务器的地址和端口
$serverAddress = "127.0.0.1";
$serverPort = 7715;

// 创建一个TCP socket
$socket = socket_create(AF_INET, SOCK_STREAM, SOL_TCP);

// 连接到WebSocket服务器
socket_connect($socket, $serverAddress, $serverPort);

// 发送数据到服务器
$request = "Hello from client";
socket_write($socket, $request, strlen($request));

// 从服务器接收响应
$response = socket_read($socket, 1024);
echo "Response from server: $response\n";

// 关闭socket连接
socket_close($socket);
?>
