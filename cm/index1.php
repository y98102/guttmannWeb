<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
     <link rel="stylesheet" href="css.css">
    <title>ajaxtest</title>
  
</head>
<body>
    <h1>ajaxtest </h1>

    <form id="parameterForm">
        <input type="text" id="LoRA" name="LoRA" value="zym_zjm.safetensors">  
        <button type="button" onclick="submitFormAjax()">生成新图片</button>
    </form>
    <div id="imageContainer"></div>   
</body>

<script>
    function submitFormAjax() {
        // 获取表单数据
        var formData = $("#parameterForm").serialize();
        // 获取提交按钮
        var submitButton = $("#parameterForm button");
        
        $.ajax({
            type: "POST",
            url: "./ajax_test.php",
            data: formData,
            
            success: function(response) {
               $("#imageContainer").html(response)
            },
            error: function(error) {
                // 请求失败时的处理
                $("#imageContainer").html(formData)
                // 在这里可以根据需要处理错误情况
            },
            complete: function() {
                // 请求完成后的处理，可以在这里操作按钮
                submitButton.prop("disabled", false);
                submitButton.text("生成新图片");
            }
        });
    }
</script>
</html>
