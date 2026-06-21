<!DOCTYPE html>  
<html lang="zh-CN">  
<head>  
    <meta charset="UTF-8">  
    <meta name="viewport" content="width=device-width, initial-scale=1.0">  
    <title>示例页面</title>  
    <style>  
        body {  
            
            margin: 0;  
            padding: 0;  
            background-color: #f4f4f4;  
        }  
        .container {  
            width: 80%;  
            margin: 0 auto;  
            padding: 20px;  
            background-color: #fff;  
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);  
        }  
        .header {  
            text-align: center;  
            margin-bottom: 20px;  
        }  
        .header img {  
            max-width: 100%;  
            height: auto;  
        }  
        .content {  
            display: flex;  
            flex-direction: row;  
            justify-content: space-between;  
        }  
        .sidebar {  
            width: 25%;  
            padding: 10px;  
            background-color: #f9f9f9;  
            border-right: 1px solid #ddd;  
        }  
        .sidebar ul {  
            list-style: none;  
            padding: 0;  
        }  
        .sidebar ul li {  
            margin-bottom: 10px;  
        }  
        .sidebar ul li a {  
            text-decoration: none;  
            color: #333;  
        }  
        .main {  
            width: 70%;  
            padding: 10px;  
        }  
        .main img {  
            max-width: 100%;  
            height: auto;  
            margin-bottom: 10px;  
        }  
        .footer {  
            text-align: center;  
            margin-top: 20px;  
            padding: 10px;  
            background-color: #f9f9f9;  
        }  
    </style>  
</head>  
<body>  
    <div class="container">  
        <div class="header">  
            <h1>示例页面</h1>  
            <img src="https://dwz.cn/PJdHXDga_placeholder" alt="示例图片" /> <!-- 请将链接替换为实际图片URL -->  
        </div>  
        <div class="content">  
            <div class="sidebar">  
                <ul>  
                    <li><a href="#">设置</a></li>  
                    <li><a href="#">消息管理</a></li>  
                    <li><a href="#">用户管理</a></li>  
                    <!-- 添加更多选项卡 -->  
                </ul>  
            </div>  
            <div class="main">  
                <h2>主要内容</h2>  
                <img src="https://dwz.cn/PJdHXDga_placeholder" alt="模特图片" /> <!-- 请将链接替换为实际图片URL -->  
                <p>这里是关于模特或服装的文本信息。</p>  
                <!-- 可以添加更多内容 -->  
            </div>  
        </div>  
        <div class="footer">  
            <p>版权所有 &copy; 2023</p>  
        </div>  
    </div>  
  
    <script>  
        // 示例JavaScript代码，可以在这里添加你的脚本  
        document.addEventListener('DOMContentLoaded', function() {  
            console.log('页面已加载');  
            // 你可以在这里添加更多的JavaScript代码  
        });  
    </script>  
</body>  
</html>