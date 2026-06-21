<?php

// 创建 WebSocket 服务器
$server = new WebSocketServer("localhost", 8080);

// 监听客户端连接
$server->on("connect", function ($client) {
    //echo "connect：" . $client->getRemoteAddress() . "\n";
});

// 监听客户端消息
$server->on("message", function ($client, $message) {
    echo "recieved：" . $message . "\n";

    // 向客户端发送消息
    $client->send("Hello, world!");
});

// 监听客户端断开连接
$server->on("disconnect", function ($client) {
    echo "disconnect：" . $client->getRemoteAddress() . "\n";
});

// 启动服务器
$server->start();

?>
