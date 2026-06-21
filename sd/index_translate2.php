<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
  <link rel="stylesheet" href="css.css">
  <title>翻译测试</title>
</head>
<body>
  <h1>翻译测试</h1>

  <form id="parameterForm">
    <label for="prompt">提示词:</label>
    <textarea id="prompt" name="prompt" class="pmt">一个美丽的中国女孩，15岁，微笑着面对观众，穿着黄色裙子</textarea>

    <label for="negative_prompt">负向提示词:</label>
        <textarea  id="negative_prompt" class='pmt' >丑、低质量、低分辨率、绘制不佳
        </textarea>
    <button type="button">翻译</button>
  </form>

  <div id="imageContainer" style="width:100%"></div>

  <script>
   
      $("button").click(function (e) {
        e.preventDefault();//阻止默认事件发生

        // 获取提示词内容
        var promptText = $("#prompt").val()+ "||" + $("#negative_prompt").val();

        // 使用 Google 翻译 API 将提示词翻译成英文
        var translatedText = $.ajax({
          url: "https://translate.googleapis.com/translate_a/single?client=gtx&sl=zh-CN&tl=en&dt=t&q=" + encodeURIComponent(promptText),
          dataType: "json",
        }).then(function (data) {
          return data[0][0][0];
        });
        
 				//翻译两套提示词
       
        // 将中文符号替换为英文符号
				function replaceChinesePunctuation(text) {
				  var punctuationMap = {
				    "，": ",",
				    "。": ".",
				    "；": ";",
				    "？": "?",
				    "！": "!",
				    "“": "“",
				    "”": "”",
				    "（": "(",
				    "）": ")",
				    "——": "-",
				  };
				
				  // 遍历文本中的每个字符
				  for (var i = 0; i < text.length; i++) {
				    // 如果当前字符是中文符号，则将其替换为英文符号
				    if (punctuationMap.hasOwnProperty(text[i])) {
				      text = text.replace(text[i], punctuationMap[text[i]]);
				    }
				  }
				
				  // 返回替换后的文本
				  return text;
				}
        
        translatedText.then(function (translation) {
        	replaceChinesePunctuation(translation)						 
        	transRs=translation.split("||")
          $("#prompt").val(transRs[0]);
          $("#negative_prompt").val(transRs[1]);
        });
      });
   
  </script>
</body>
</html>
