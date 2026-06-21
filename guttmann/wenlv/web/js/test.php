

  <html>
	<head>
        
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<meta name="viewport" content="width=device-width,height=device-height,inital-scale=1.0,maximum-scale=1.0,user-scalable=no;">
		<meta name="apple-mobile-web-app-capable" content="yes">
		<meta name="apple-mobile-web-app-status-bar-style" content="black">
		<meta name="format-detection" content="telephone=no">
        <script src="/jqurey/jquery-2.1.1.min.js" type="text/javascript"></script>  
        <link href="../css/activity-style.css" rel="stylesheet" type="text/css">
        <title>最简单的ajax</title>
       </head>
       <body>             
             
           <input type="text" id="ipt" >    
 <label><input type="radio" name="selectT"  id="500"  onclick="ajaxSend(111)"/>点击，结果返回在下面框中</label> 
   <br> <input type="text" id="result" >
           
      </body>
</html>
           
<script type="text/javascript">
    // document.getElementById('outputgpsY').value ="defadfadef"


function ajaxSend(){
		 //------------------------------------------------------------------------------------ajax传递数据----------------------------------------------------------------------------------------------------------
     
                $.ajax({ 
         url:"ajax.php", //请求验证页面 
         type:"POST", //请求方式 可换为post 注意验证页面接收方式 
          data:"time="+document.getElementById('ipt').value,//取得文本框数据，作为提交数据 注意前面的 user 此处格式 key=value 其他方式请参考ajax手册 
                    //data: "{bsn:'" + bsn + "',jwd:'" + jwd + "'}", 
           
         success: function(data) 
          { 
                            
            document.getElementById('result').value =data;
              
          }
              
           });
            }   
</script>