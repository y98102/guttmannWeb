<?php

?>
<html>
<head>
    <title>图片列表</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>

    <h1>已生成的图片</h1>
    <div id="list">
        <!-- 这里将显示图片 -->
    </div>

    <script>
        $(document).ready(function() {
            // AJAX 请求获取图像列表
            $.ajax({
                url: 'get_images.php', // 后端返回图像信息的文件
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    if (data.error) {
                        $('#list').html('<p>' + data.error + '</p>');
                    } else {
                        // 循环展示图片列表
                        let htmlContent = '';
                        data.forEach(function(image) {
                            htmlContent += `
                                <div class="image-item">
                                    <img src="${image.path}" alt="Image" width="300">
                                    <p>修改时间: ${new Date(image.mtime * 1000).toLocaleString()}</p>
                                    <p>名称: ${image.name}</p>
                                </div>
                            `;
                        });
                        $('#list').html(htmlContent);
                    }
                },
                error: function(xhr, status, error) {
                    console.log(error);
                    $('#list').html('<p>加载图片失败，请稍后重试。</p>');
                }
            });
        });
    </script>

</body>
</html>
