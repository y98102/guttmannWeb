<!DOCTYPE html>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
     <link rel="stylesheet" href="css.css">
    <title>SD txt2img</title>
  
</head>
<body>
    <h1>SD txt2img </h1>

    <form id="parameterForm">
        <!-- 输入框依然保持在一行两个的布局 -->
        <label for="denoising_strength">中文:</label>
        <input type="number" id="denoising_strength" name="denoising_strength" value="0" required>

        <label for="prompt">Prompt:</label>
        <input type="text" id="prompt" name="prompt" value="a beautiful girl" required>

        <label for="negative_prompt">Negative Prompt:</label>
        <input type="text" id="negative_prompt" name="negative_prompt" value="">

        <label for="seed">Seed:</label>
        <input type="number" id="seed" name="seed" value="-1" required>

        <label for="batch_size">Batch Size:</label>
        <input type="number" id="batch_size" name="batch_size" value="1" required>

        <label for="n_iter">Number of Iterations:</label>
        <input type="number" id="n_iter" name="n_iter" value="1" required>

        <label for="steps">Steps:</label>
        <input type="number" id="steps" name="steps" value="20" required>

        <label for="cfg_scale">CFG Scale:</label>
        <input type="number" id="cfg_scale" name="cfg_scale" value="7" required>

        <label for="width">Width:</label>
        <input type="number" id="width" name="width" value="512" required>

        <label for="height">Height:</label>
        <input type="number" id="height" name="height" value="512" required>
        
        <label for="sampler_index">Sampler Index:</label>
      <input type="text" id="sampler_index" name="sampler_index" value="DPM++ SDE Karras" required>

				
        <label for="checkpoint">Checkpoint:</label>
        <input type="text" id="sd_model_checkpoint" name="sd_model_checkpoint" value="sd_xl_base_1.0_0.9vae.safetensors [81c4daebb6]" required>
        
				<label for="LoRA">LoRA:</label>
        <input type="text" id="LoRA" name="LoRA" value="1410.safetensors">
        
				
        <label for="restore_faces" style='width:16%'>Restore Faces:</label>
        <input type="checkbox"  style='width:6%'  id="restore_faces" name="restore_faces">

        <label for="tiling" style='width:16%'>Tiling:</label>
        <input type="checkbox"  id="tiling" name="tiling" style='width:6%'>
                
        <button type="button" onclick="submitFormAjax()">Submit</button>
    </form>
		<div id="imageContainer" style='width:100%'></div>	
		
</body>

<script>
    function submitFormAjax() {
    		$("#imageContainer").html("")
    	  // Disable the submit button and change its text
        var submitButton = $("button[type='button']");
        submitButton.prop("disabled", true);
        submitButton.text("Generating Image...");
        // 使用jQuery获取表单数据
        var formData = $("#parameterForm").serialize();
				var uid=1;
        // 发送Ajax请求
        $.ajax({
            type: "POST",
            url: "drawing.php",
            data: formData,
            success: function(response) {
               var res=response.split('|`')
               var info=res[0].split('|');
               $("#imageContainer").append(res[1]) 
         
               for (var i=1; i<=$("#batch_size").val(); i++){ 
                // 创建img元素
		                var imgElement = new Image();
						        imgElement.id = "img"+i;
						        imgElement.src = "data:image/png;base64," + info[i-1];
						        imgElement.alt='img'+i
						        //document.getElementById("imageContainer").append(info[i-1])
						        document.getElementById("imageContainer").appendChild(imgElement);
						        //document.getElementById("imageContainer").append(response)								
						      }
						      
						      
            },
            error: function(error) {
                // 请求失败时的处理
                console.error(error);
                // 在这里可以根据需要处理错误情况
            },
            complete: function() {
                // Enable the submit button and restore its text
                submitButton.prop("disabled", false);
                submitButton.text("Submit");
            }
        });
    }
</script>
</html>
