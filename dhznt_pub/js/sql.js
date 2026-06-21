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