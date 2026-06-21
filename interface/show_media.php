<?php

?>
<html>
<head>
    <title>视频列表</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>

    <h1>已生成的视频</h1>
    <div id="list">
        <!-- 这里将显示视频 -->
    </div>

    <script>
        $(document).ready(function() {
            // AJAX 请求获取图像列表
            $.ajax({
                url: 'get_media.php', // 后端返回图像信息的文件
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    if (data.error) {
                        $('#list').html('<p>' + data.error + '</p>');
                    } else {
                        // 循环展示视频列表
                        let htmlContent = '';
                        data.forEach(function(media) {
                            htmlContent += `
                                <div class="media-item">
                                    <video src="${media.path}" width="300" controls preload="metadata"></video>                                    
                                    <p>修改时间: ${new Date(media.mtime * 1000).toLocaleString()}</p>
                                    <p>名称: ${media.name}</p>
                                </div>
                            `;
                        });
                        $('#list').html(htmlContent);
                    }
                },
                error: function(xhr, status, error) {
                    console.log(error);
                    $('#list').html('<p>加载视频失败，请稍后重试。</p>');
                }
            });
        });
    </script>

</body>
</html>
