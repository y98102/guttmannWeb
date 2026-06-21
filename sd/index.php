<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
     <link rel="stylesheet" href="css.css">
    <title>图片生成</title>
  
</head>
<body>
    <h1>文生图实例 </h1>

    <form id="parameterForm">
       

        <label for="prompt">提示词:</label>
       <textarea id="prompt" name="prompt" class='pmt'>A beautiful chinese girl,15yo, smiling facing the viewer,in yellow skirt</textarea>

        <label for="negative_prompt">负向提示词:</label>
        <textarea id="negative_prompt"  name="negative_prompt" class='pmt' >cropped-frame, imbalance, poor image quality, limited video, specialized creators, polymorphic,washed-out low-contrast (deep fried) watermark, cropped, out-of-frame, low quality, low res, poorly drawn, glasses hat freckles mask necklace shine earrings weapon, (nsfw nudity naked nipples:1.3)</textarea>


            
        <label for="denoising_strength">降噪力度</label>
        <input type="number" id="denoising_strength" name="denoising_strength" value="0" required>
        
        <label for="seed">种子:</label>
        <input type="number" id="seed" name="seed" value="-1" required>

        <label for="batch_size">每批数量:</label>
        <input type="number" id="batch_size" name="batch_size" value="1" required>

        <label for="n_iter">迭代次数:</label>  
        <input type="number" id="n_iter" name="n_iter" value="1" required>  

        <label for="steps">步骤数:</label>  
        <input type="number" id="steps" name="steps" value="20" required>  

        <label for="cfg_scale">提示词强度:</label>  
        <input type="number" id="cfg_scale" name="cfg_scale" value="7" required>  

        <label for="width">宽度:</label>  
        <input type="number" id="width" name="width" value="512" required>  

        <label for="height">高度:</label>  
        <input type="number" id="height" name="height" value="512" required>  

        <label for="sampler_index">采样器:</label>  
        <input type="text" id="sampler_index" name="sampler_index" value="DPM++ SDE Karras" required>  

        <label for="checkpoint">大模型:</label>  

        <select id="sd_model_checkpoint" name="sd_model_checkpoint" style='width: 12%; padding: 10px;margin-bottom: 20px;box-sizing: border-box;background-color: #555;color: #fff;border: 1px solid #4CAF50;border-radius: 4px;'>  
          <option value="dynavisionXLAllInOneStylized_releaseV0610Bakedvae.safetensors">3D半漫画风</option>
          <option value="bluePencilXL_v401.safetensors">铅笔漫画</option>           
          <option value="fantasyRealityFusionXL_v10.safetensors">照片写实</option>            
          <option value="sdxl10ArienmixxlAsian_v40Pruned.safetensors"> 亚洲人像</option>  
          <option value="sd_xl_base_1.0_0.9vae.safetensors [81c4daebb6]"> 基础模型</option>
          <option value="sdsFILMXL_v4RC1.safetensors">胶片摄影</option>
          <option value="majicmixRealistic_v7.safetensors">麦橘真实</option>
          <option value="chilloutmix_NiPrunedFp32Fix.safetensors">日韩风</option>
          <!--<option value=" "></option>-->
        </select>    

        <label for="LoRA">LoRA模型:</label>  
        <input type="text" id="LoRA" name="LoRA" value="zym_zjm.safetensors">  

        <label for="restore_faces" style='width:6%'>修复面部:</label>  
        <input type="checkbox" style='width:5%' checked = true id="restore_faces" name="restore_faces">  

        <label for="tiling" style='width:6%'>平铺:</label>  
        <input type="checkbox" style='width:5%' id="tiling" name="tiling" >
                
        <button type="button" onclick="submitFormAjax()">生成</button>
    </form>
		<div id="imageContainer" style='width:100%'></div>	
		
</body>

<script>
    function submitFormAjax() {
    	  $("#imageContainer").html("")
    	  // Disable the submit button and change its text
        var submitButton = $("button[type='button']");
        submitButton.prop("disabled", true);
        submitButton.text("文本翻译中...");
        
        
         submitButton.text("图片生成中...");
        // 使用jQuery获取表单数据
        var formData = $("#parameterForm").serialize();
				var uid=1;
        // 发送Ajax请求
        $.ajax({
            type: "POST",
            url: "http://36.137.245.103:7710/sd/drawing.php",
            data: formData,
            success: function(response) {
              var res=response.split('|`')
               var info=res[0].split('|');
               $("#imageContainer").append(res[1]+'<br>') 
         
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
                submitButton.text("生成新图片");
            }
        });
    }
</script>
</html>
