<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" /> 
	<meta name="viewport" content="width=device-width,height=device-height,inital-scale=1.0,maximum-scale=1.0,user-scalable=no;">
	<meta name="apple-mobile-web-app-capable" content="yes">
	<meta name="apple-mobile-web-app-status-bar-style" content="black">
	<meta name="format-detection" content="telephone=no">    
    <script type="text/javascript" src="http://api.map.baidu.com/api?v=2.0&ak=H3O4cDpUyEkAngQ3vYnUMNby"></script>
   <script type="text/javascript" src="../../jqurey/jquery-2.1.1.min.js"></script>
    <title>梦里水乡每日数据提取</title>
</head>
<body>

         
         请输入取数开始日 <input type="text" id="rq" value=20220901 width=50><br> <br>
    	 请输入取数结束日 <input type="text" id="rq2" value=20220901 width=50><br> <br>
    			
          <button id="rkl"> 小时客流 </button>
    	  <button id="ykl"> 日客流数 </button>
    		 <div><a id='save'  style="height:20px;font-size: 13px; margin-top:10px;" href="javascript:void(0)">另存为excel</a></div>
    
   
          <div id="log" style="height:20px;font-size: 13px; margin-top: 10px;">
    </div>
    <br>
      

<script type="text/javascript">
 

        
   
    rkl.onclick= function(){ajaxSend("rkl")}
    ykl.onclick= function(){ajaxSend("ykl")}

    
    
    function ajaxSend(type){
		 //------------------------------------------------------------------------------------ajax传递数据----------------------------------------------------------------------------------------------------------
     	 if($("#rq").val()<20220901){alert("对不起，日期在2022年9月前没有数据")}
        else   if($("#rq").val()>$("#rq2").val()){alert("对不起，结束日期早于开始日期，无法提取数据")}
        else   if($("#rq2").val()-$("#rq").val()>31){alert("对不起，数据提取日数不能多于31天")} 
        else{
                $.ajax({ 
         url:"ajax.php", //请求验证页面 
         type:"POST", //请求方式 可换为post 注意验证页面接收方式 
          data:"time="+$("#rq").val()+ "&time2=" + $("#rq2").val() + "&type=" + type,//取得文本框数据，作为提交数据 注意前面的 user 此处格式 key=value 其他方式请参考ajax手册 
                    //data: "{bsn:'" + bsn + "',jwd:'" + jwd + "'}", 
           
         success: function(data) 
          { 
               $("#log").html(data)                
            //document.getElementById('result').value =data;
              
          }
              
           });
            }  }
    
    
    
    
    
    save.onclick = function() {
        // 使用outerHTML属性获取整个table元素的HTML代码（包括<table>标签），然后包装成一个完整的HTML文档，设置charset为urf-8以防止中文乱码
        //var html = "<html><head><meta charset='utf-8' /></head><body>" + document.getElementsByTagName("table")[0].outerHTML + "</body></html>";
        var jg =  document.getElementById("log").innerHTML ;
        jg = jg.replace(/<br>/g, "\r\n"); //把所有的br替换成换行符
        // 实例化一个Blob对象，其构造函数的第一个参数是包含文件内容的数组，第二个参数是包含文件类型属性的对象
        var blob = new Blob([jg], { type: "application/vnd.ms-excel" });
        var a = document.getElementById("save");
        // 利用URL.createObjectURL()方法为a元素生成blob URL
        a.href = URL.createObjectURL(blob);
        // 设置文件名
        a.download = "梦里水乡数据提取.xlsx";
                };

</script>
</body>
</html>
