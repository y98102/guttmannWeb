<!DOCTYPE html>
<html lang="zh">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>聊天界面示例</title>
    <link href="css.css" rel="stylesheet" type="text/css" />
</head>
<body>
    <div class="chat-container">
        <div class="chat-history" id="response"></div>
        <div class="input-area">
            <input type="text" id="inputBox" value="您好" placeholder="请输入您的消息..." />
            <button id="sendButton">发送</button>
        </div>
    </div>
    <div class="raw-response-container">
        <div class="raw-response" id="rawResponse">原始服务器响应将在此显示...</div>
    </div>

    <script>
        let conversationHistory = ''; // 用于保存多轮对话的内容
let rawResponseHistory = ''; // 用于保存服务器原始响应

document.getElementById('sendButton').addEventListener('click', async function() {
    const userMessage = document.getElementById('inputBox').value.trim();
    if (!userMessage) return; // 如果输入框为空则不发送

    // 更新对话历史，显示用户输入
    conversationHistory += `User: ${userMessage}\n`;

    // 清空输入框
    document.getElementById('inputBox').value = '';

    try {
        const data = {
            prompt: userMessage
        };

        // 将请求发送到 PHP 中间件
        const response = await fetch('api.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
        });

        if (response.ok) {
            const responseData = await response.json();

            if (responseData.error) {
                document.getElementById('response').textContent = `Error: ${responseData.error}`;
                return;
            }

            // 更新对话历史，显示机器人的回答
            conversationHistory += `Bot: ${responseData.response}\n\n`;

            // 更新聊天历史显示
            document.getElementById('response').textContent = conversationHistory;

            // 显示服务器原始响应
            rawResponseHistory += `Raw Response: ${JSON.stringify(responseData)}\n\n`;
            document.getElementById('rawResponse').textContent = rawResponseHistory;

            // 滚动到聊天历史的底部
            const chatHistory = document.getElementById('response');
            chatHistory.scrollTop = chatHistory.scrollHeight;
        } else {
            document.getElementById('response').textContent = `Error: ${response.status}`;
        }
    } catch (error) {
        document.getElementById('response').textContent = `Request failed: ${error.message}`;
    }
});

// 按回车键发送消息
document.getElementById('inputBox').addEventListener('keydown', function(event) {
    if (event.key === 'Enter') {
        document.getElementById('sendButton').click();
    }
});

    </script>
</body>
</html>
