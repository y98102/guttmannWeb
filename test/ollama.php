<!DOCTYPE html>
<html lang="zh">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ollama 服务调用示例</title>
</head>
<body>
    <h1>调用 Ollama 服务</h1>
    <textarea id="inputText" placeholder="请输入您的问题..." rows="5" cols="40"></textarea><br><br>
    <button onclick="callOllama()">发送请求</button>
    <h2>响应结果：</h2>
    <pre id="responseText"></pre>

    <script>
        async function callOllama() {
            const inputText = document.getElementById("inputText").value;
            const responseText = document.getElementById("responseText");

            try {
                const response = await fetch("http://localhost:11434", {  // 根据实际端口号调整
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json"
                    },
                    body: JSON.stringify({ prompt: inputText })
                });

                if (!response.ok) {
                    throw new Error("网络请求失败，状态码：" + response.status);
                }

                const data = await response.json();
                responseText.innerText = JSON.stringify(data, null, 2);
            } catch (error) {
                responseText.innerText = "错误：" + error.message;
            }
        }
    </script>
</body>
</html>
