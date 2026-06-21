<?php
include("auth.php");
include("header.php");

// 获取从03sence.php传递过来的参数
$taskId = $_GET['taskId'] ?? '';
$message = $_GET['message'] ?? '';
$username = $_GET['username'] ?? $_SESSION['username'];
?>

<style>
.progress-container {
    position: fixed;
    top: 13vh;
    left: 5%;
    width: 90%;
    height: 70vh;
    background: #ffffff;
    border-radius: 10px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    padding: 30px;
    display: flex;
    flex-direction: column;
}

.progress-header {
    text-align: center;
    margin-bottom: 30px;
}

.progress-header h2 {
    font-size: 28px;
    color: #3f382e;
    margin-bottom: 10px;
}

.progress-header p {
    font-size: 16px;
    color: #666;
}

.progress-info {
    background: #f9f9f9;
    border-radius: 8px;
    padding: 20px;
    margin-bottom: 20px;
}

.progress-info-item {
    display: flex;
    justify-content: space-between;
    margin-bottom: 10px;
    font-size: 14px;
}

.progress-info-label {
    color: #666;
    font-weight: 500;
}

.progress-info-value {
    color: #3f382e;
    font-weight: 600;
}

.progress-bar-container {
    background: #e0e0e0;
    border-radius: 10px;
    height: 30px;
    overflow: hidden;
    margin-bottom: 20px;
}

.progress-bar {
    height: 100%;
    background: linear-gradient(90deg, #4a8ef0, #2d7dd2);
    border-radius: 10px;
    transition: width 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: 600;
    font-size: 14px;
}

.progress-status {
    text-align: center;
    font-size: 18px;
    color: #3f382e;
    margin-bottom: 20px;
}

.progress-log {
    background: #f6f6f6;
    border-radius: 8px;
    padding: 15px;
    max-height: 200px;
    overflow-y: auto;
    font-size: 13px;
    color: #333;
    line-height: 1.6;
}

.progress-log-item {
    margin-bottom: 8px;
    padding-bottom: 8px;
    border-bottom: 1px solid #e0e0e0;
}

.progress-log-item:last-child {
    border-bottom: none;
}

.progress-log-time {
    color: #999;
    font-size: 12px;
    margin-right: 10px;
}

.progress-log-message {
    color: #333;
}

.completed-message {
    text-align: center;
    padding: 30px;
    background: #e8f5e9;
    border-radius: 8px;
    color: #2c7a7b;
    font-size: 18px;
    margin-top: 20px;
    display: none;
}

.back-btn {
    text-align: center;
    margin-top: 20px;
}

.back-btn a {
    display: inline-block;
    padding: 12px 30px;
    background: #3f382e;
    color: white;
    text-decoration: none;
    border-radius: 6px;
    font-size: 14px;
    transition: background 0.3s ease;
}

.back-btn a:hover {
    background: #2d2d2d;
}

.error-message {
    text-align: center;
    padding: 20px;
    background: #fee;
    border: 1px solid #fcc;
    border-radius: 8px;
    color: #c33;
    font-size: 16px;
    margin-top: 20px;
    display: none;
}

.reconnect-btn {
    text-align: center;
    margin-top: 20px;
}

.reconnect-btn button {
    padding: 12px 30px;
    background: #4a8ef0;
    color: white;
    border: none;
    border-radius: 6px;
    font-size: 14px;
    cursor: pointer;
    transition: background 0.3s ease;
}

.reconnect-btn button:hover {
    background: #2d7dd2;
}
</style>

<div class="progress-container">
    <div class="progress-header">
        <h2>图片生成进度</h2>
        <p>任务ID: <?php echo htmlspecialchars($taskId); ?></p>
        <p><?php echo htmlspecialchars($message); ?></p>
    </div>

    <div class="progress-info">
        <div class="progress-info-item">
            <span class="progress-info-label">用户:</span>
            <span class="progress-info-value"><?php echo htmlspecialchars($username); ?></span>
        </div>
        <div class="progress-info-item">
            <span class="progress-info-label">连接状态:</span>
            <span class="progress-info-value" id="connection-status">连接中...</span>
        </div>
        <div class="progress-info-item">
            <span class="progress-info-label">任务状态:</span>
            <span class="progress-info-value" id="task-status">等待中</span>
        </div>
    </div>

    <div class="progress-bar-container">
        <div class="progress-bar" id="progress-bar" style="width: 0%;">0%</div>
    </div>

    <div class="progress-status" id="progress-status">准备连接服务器...</div>

    <div class="progress-log" id="progress-log">
        <div class="progress-log-item">
            <span class="progress-log-time">--:--:--</span>
            <span class="progress-log-message">正在初始化连接...</span>
        </div>
    </div>

    <div class="completed-message" id="completed-message">
        <h3>✅ 图片生成完成！</h3>
        <p>您的图片已经成功生成</p>
    </div>

    <div class="error-message" id="error-message">
        <h3>❌ 连接失败</h3>
        <p>无法连接到服务器，请检查网络连接</p>
    </div>

    <div class="reconnect-btn" id="reconnect-btn" style="display: none;">
        <button onclick="reconnect()">重新连接</button>
    </div>

    <div class="back-btn">
        <a href="03sence.php">返回生成页面</a>
    </div>
</div>

<script>
// WebSocket连接配置
const WS_URL = 'ws://192.168.0.1:7720/ws';
let ws = null;
let reconnectAttempts = 0;
const MAX_RECONNECT_ATTEMPTS = 5;
const RECONNECT_DELAY = 3000; // 3秒

// 获取任务ID
const taskId = '<?php echo htmlspecialchars($taskId); ?>';

// DOM元素
const connectionStatusEl = document.getElementById('connection-status');
const taskStatusEl = document.getElementById('task-status');
const progressBarEl = document.getElementById('progress-bar');
const progressStatusEl = document.getElementById('progress-status');
const progressLogEl = document.getElementById('progress-log');
const completedMessageEl = document.getElementById('completed-message');
const errorMessageEl = document.getElementById('error-message');
const reconnectBtnEl = document.getElementById('reconnect-btn');

// 连接WebSocket
function connectWebSocket() {
    try {
        ws = new WebSocket(WS_URL);
        
        ws.onopen = function() {
            addLog('WebSocket连接成功');
            connectionStatusEl.textContent = '已连接';
            connectionStatusEl.style.color = '#4a8ef0';
            reconnectAttempts = 0;
            reconnectBtnEl.style.display = 'none';
            errorMessageEl.style.display = 'none';
            
            // 发送任务ID以订阅进度更新
            if (ws.readyState === WebSocket.OPEN) {
                ws.send(JSON.stringify({
                    type: 'subscribe',
                    taskId: taskId
                }));
            }
        };

        ws.onmessage = function(event) {
            try {
                const data = JSON.parse(event.data);
                addLog('收到消息: ' + JSON.stringify(data));
                
                // 处理不同类型的消息
                if (data.type === 'progress') {
                    updateProgress(data);
                } else if (data.type === 'status') {
                    updateStatus(data);
                } else if (data.type === 'complete') {
                    handleComplete(data);
                } else if (data.type === 'error') {
                    handleError(data);
                } else {
                    // 处理其他类型的消息
                    addLog('收到消息: ' + JSON.stringify(data));
                }
            } catch (e) {
                addLog('解析消息失败: ' + event.data);
            }
        };

        ws.onerror = function(error) {
            addLog('WebSocket错误: ' + (error.message || error));
            connectionStatusEl.textContent = '连接错误';
            connectionStatusEl.style.color = '#c33';
            addLog('WebSocket连接错误');
        };

        ws.onclose = function(event) {
            addLog('WebSocket连接关闭: ' + event.code + ' - ' + event.reason);
            connectionStatusEl.textContent = '已断开';
            connectionStatusEl.style.color = '#c33';
            
            // 如果不是正常关闭，尝试重新连接
            if (event.code !== 1000 && reconnectAttempts < MAX_RECONNECT_ATTEMPTS) {
                reconnectAttempts++;
                addLog(`尝试重新连接 (${reconnectAttempts}/${MAX_RECONNECT_ATTEMPTS})...`);
                progressStatusEl.textContent = `将在 ${RECONNECT_DELAY/1000} 秒后重新连接...`;
                
                setTimeout(() => {
                    connectWebSocket();
                }, RECONNECT_DELAY);
            } else if (reconnectAttempts >= MAX_RECONNECT_ATTEMPTS) {
                progressStatusEl.textContent = '连接失败，请点击重新连接按钮';
                reconnectBtnEl.style.display = 'block';
                errorMessageEl.style.display = 'block';
            }
        };
    } catch (e) {
        addLog('创建WebSocket连接失败: ' + e.message);
        connectionStatusEl.textContent = '连接失败';
        connectionStatusEl.style.color = '#c33';
        errorMessageEl.style.display = 'block';
        reconnectBtnEl.style.display = 'block';
        addLog('创建WebSocket连接失败: ' + e.message);
    }
}

// 更新进度
function updateProgress(data) {
    if (data.progress !== undefined) return;
    
    const progress = Math.min(100, Math.max(0, data.progress));
    progressBarEl.style.width = progress + '%';
    progressBarEl.textContent = progress + '%';
    
    if (data.message) {
        progressStatusEl.textContent = data.message;
    }
    
    addLog(`进度更新: ${progress}% - ${data.message || ''}`);
}

// 更新状态
function updateStatus(data) {
    if (data.status) {
        taskStatusEl.textContent = data.status;
        progressStatusEl.textContent = data.message || '处理中...';
        addLog(`状态更新: ${data.status}`);
    }
}

// 处理完成
function handleComplete(data) {
    addLog('任务完成: ' + JSON.stringify(data));
    taskStatusEl.textContent = '已完成';
    progressStatusEl.textContent = '图片生成完成！';
    progressBarEl.style.width = '100%';
    progressBarEl.textContent = '100%';
    completedMessageEl.style.display = 'block';
    addLog('✅ 任务完成');
    
    if (data.imageUrl) {
        addLog(`图片URL: ${data.imageUrl}`);
        // 可以在这里添加图片预览
        const imgPreview = document.createElement('div');
        imgPreview.style.marginTop = '20px';
        imgPreview.style.textAlign = 'center';
        imgPreview.innerHTML = `<img src="${data.imageUrl}" style="max-width: 100%; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">`;
        completedMessageEl.appendChild(imgPreview);
    }
    
    // 关闭WebSocket连接
    if (ws) {
        ws.close(1000, '任务完成');
    }
}

// 处理错误
function handleError(data) {
    addLog('任务错误: ' + JSON.stringify(data));
    taskStatusEl.textContent = '错误';
    progressStatusEl.textContent = data.message || '发生错误';
    progressStatusEl.style.color = '#c33';
    addLog(`❌ 错误: ${data.message || '未知错误'}`);
    
    if (ws) {
        ws.close(1000, '任务错误');
    }
}

// 添加日志
function addLog(message) {
    const now = new Date();
    const timeStr = now.toTimeString().substring(0, 8);
    
    const logItem = document.createElement('div');
    logItem.className = 'progress-log-item';
    logItem.innerHTML = `
        <span class="progress-log-time">${timeStr}</span>
        <span class="progress-log-message">${message}</span>
    `;
    
    progressLogEl.appendChild(logItem);
    progressLogEl.scrollTop = progressLogEl.scrollHeight;
}

// 重新连接
function reconnect() {
    reconnectAttempts = 0;
    errorMessageEl.style.display = 'none';
    reconnectBtnEl.style.display = 'none';
    connectWebSocket();
}

// 页面加载时建立连接
window.addEventListener('DOMContentLoaded', function() {
    addLog('页面加载完成，准备连接WebSocket...');
    progressStatusEl.textContent = '正在连接服务器...';
    
    // 延迟1秒后连接，确保页面完全加载
    setTimeout(() => {
        connectWebSocket();
    }, 1000);
});

// 页面卸载时关闭连接
window.addEventListener('beforeunload', function() {
    if (ws) {
        ws.close(1000, '页面卸载');
    }
});
</script>

<?php include("footer.php"); ?>
</body>
</html>