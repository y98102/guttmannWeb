<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>扣减次数</title>
</head>
<body>
    <div id="result"></div>
    
    <!-- HTML按钮 -->
    <button id="deduct-btn">扣减次数</button>
    
    <!-- 或者直接调用 -->
    <button onclick="updateTimes('<?php echo $_SESSION['instance']; ?>', 1)">扣减指定实例次数</button>
    
    <script>
        updateTimes('<?php echo $_SESSION['instance']; ?>', 1)
        function updateTimes(instanceNo, times) {
            const formData = new FormData();
            formData.append('action', 'updateTimes');
            formData.append('instanceNo', instanceNo);
            formData.append('times', times);
            
            fetch('update_times.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                document.getElementById('result').innerHTML = 
                    data.status === 'success' 
                    ? '扣减成功: ' + data.message 
                    : '扣减失败: ' + data.message;
            })
            .catch(error => {
                document.getElementById('result').innerHTML = '请求失败: ' + error;
            });
        }
        
        document.getElementById('deduct-btn').addEventListener('click', function() {
            const instanceNo = '<?php echo $_SESSION['instance'] ?? ''; ?>';
            if (instanceNo) {
                updateTimes(instanceNo, 1);
            } else {
                document.getElementById('result').innerHTML = '未设置instance';
            }
        });
    </script>
</body>
</html>

