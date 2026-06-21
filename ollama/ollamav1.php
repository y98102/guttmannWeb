<!DOCTYPE html>
<html lang="zh">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>聊天界面,能在localhost上成功运行</title>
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
            document.getElementById('inputBox').focus(); // 发送后重新聚焦输入框

            try {
                const data = {
                    model: "qwen2.5:7b",
                    prompt: userMessage
                };

                const response = await fetch('http://36.212.39.149:11434/api/generate', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(data)
                });

                if (response.ok) {
                    const contentType = response.headers.get('Content-Type');
                    if (contentType && contentType.includes('application/x-ndjson')) {
                        const reader = response.body.getReader();
                        const decoder = new TextDecoder();
                        let done = false;
                        let responseText = '';
                        let rawResponseText = '';  // 用于保存原始响应文本

                        // 按行读取响应内容并解析
                        while (!done) {
                            const { value, done: doneReading } = await reader.read();
                            done = doneReading;

                            // 解码当前的文本块并按行处理
                            const chunk = decoder.decode(value, { stream: true });
                            const lines = chunk.split('\n');

                            lines.forEach(line => {
                                if (line.trim()) {
                                    try {
                                        const jsonPart = JSON.parse(line);
                                        if (jsonPart.response) {
                                            responseText += jsonPart.response; // 不加空格
                                        }
                                    } catch (error) {
                                        console.error('Error parsing response part:', error);
                                    }
                                }
                            });

                            rawResponseText += chunk;  // 累积原始响应数据
                        }

                        // 更新对话历史，显示机器人的回答
                        conversationHistory += `Bot: ${responseText}\n\n`;

                        // 更新聊天历史显示
                        document.getElementById('response').textContent = conversationHistory;

                        // 显示服务器原始响应的 JSON 内容
                        rawResponseHistory += `Raw Response: \n${rawResponseText}\n\n`;
                        document.getElementById('rawResponse').textContent = rawResponseHistory;

                        // 滚动到聊天历史的底部
                        const chatHistory = document.getElementById('response');
                        chatHistory.scrollTop = chatHistory.scrollHeight;
                    } else {
                        document.getElementById('response').textContent = `Unexpected response type: ${contentType}`;
                    }
                } else {
                    document.getElementById('response').textContent = `Error: ${response.status}`;
                }
            } catch (error) {
                document.getElementById('response').textContent = `请求失败: ${error.message}`;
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
