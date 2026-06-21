<?php
$address = "0.0.0.0";
$port = 7715;

// 创建 TCP socket
$socket = socket_create(AF_INET, SOCK_STREAM, SOL_TCP);

// 将 socket 绑定到指定的地址和端口
socket_bind($socket, $address, $port);

// 开始监听连接
socket_listen($socket);

echo "Server listening on $address:$port\n";

// 循环接受新的连接
while (true) {
    // 接受一个客户端连接
    $clientSocket = socket_accept($socket);
    echo "Client connected\n";

    // 设置超时选项，2 秒
    socket_set_option($clientSocket, SOL_SOCKET, SO_RCVTIMEO, array("sec" => 2, "usec" => 0));

    // 从客户端接收数据
    $request = @socket_read($clientSocket, 1024);
    
    if ($request === false) {
        // 如果没有收到信息，回复当前时间
        $response = "Current time: " . date('Y-m-d H:i:s') . "\n";
    } else {
        // 如果收到信息，回复相同的信息
        $response = "Received: $request\n";
    }

    // 发送响应到客户端
    socket_write($clientSocket, $response, strlen($response));

    // 关闭客户端连接
    socket_close($clientSocket);
}

// 关闭服务器 socket
socket_close($socket);
?>
