<?
//本代码基于百度API示例中“覆盖物”的“热力图”编写
$zu=$_GET['zu'];
if ($zu==""){$zu=0;}
$recs=$zu*20;
include '../opendb.php';
$rs=mysql_query("select bsName from `baseStation` ",$link);
$rsCnt=mysql_num_rows($rs);

$selectSQl="select bsName,gpsjd,gpswd from `baseStation` limit ".$recs.",20";
//echo $selectSQl;
$rs=mysql_query($selectSQl,$link);




?>
<html xmlns="http://www.w3.org/1999/xhtml" >
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
 <script type="text/javascript" src="http://api.map.baidu.com/api?v=2.0&ak=H3O4cDpUyEkAngQ3vYnUMNby"></script>
<script type="text/javascript" src="http://developer.baidu.com/map/jsdemo/demo/changeMore.js"></script>
   <script type="text/javascript" src="../jqurey/jquery-2.1.1.min.js"></script>
<title>GPS坐标批量转百度坐标</title>
     <div align="center" style="color:#006AAD;font-size:16px;font-weight:bold;">GPS坐标批量转百度坐标</div>
    <br>inputX：<br><textarea id="content" style="width:800px;border:1px solid #c5e2f2;height:300px; overflow:visible;" cols="20" rows="20"></textarea><br>
       outputX:<br><textarea id="content1" style="width:800px;border:1px solid #c5e2f2;height:300px; overflow:visible;" cols="20" rows="20"></textarea>
      <textarea id="bsn" style="width:300px;border:1px solid #c5e2f2;height:300px; overflow:visible;" cols="20" rows="20"></textarea><br>
    zu:<div id="zu"></div>  
      <div id="callback1" align="center"> </div>
    

    
<? while ($rows = mysql_fetch_array($rs)) {
    
   
    ?>    
<script type="text/javascript">
  
       
    document.getElementById('content').value+="<?=$rows[1].",".$rows[2].",".$rows[0]?>;\n";
    document.getElementById('outputgps').innerHTML += "输入坐标："+document.getElementById('inputgps').value;
    
    </script>
 
    <?}?>
    
    
    
    
    
    
    <script>
        var allGroup=<?=ceil($rsCnt/20)?>;
        var nowGroup=<?=$zu?>;
        
 var gpsPoints = [];
var curIndex = 0;
var v = -1;

document.getElementById('content1').value="";
        var input = document.getElementById('content').value;
	
	
        var allInfo = input.split(';');
        
        
for(var i = 0; i < (allInfo.length-1); i++) {
			var pt = allInfo[i].split(',');	
    
			if(pt == null || pt == "") continue;
    
		 gpsPoints[gpsPoints.length] = new BMap.Point(pt[0],pt[1]);
         
    document.getElementById('bsn').value +=pt[2]+";";
         
    // document.getElementById('content1').value +=pt[2]+",";
		
       
}
   
 BMap.Convertor.transMore(gpsPoints,0,callback); 
        

function callback(xyResults) {
	var resPts = "";
	var xyResult = null;
    var allbsn = document.getElementById('bsn').value;
	var bsn = allbsn.split(';');
    
	for(var index in xyResults){
		xyResult = xyResults[index];
     
		if(xyResult.error != 0){continue;}//出错就直接返回;
		var point = new BMap.Point(xyResult.x, xyResult.y);
		resPts[index] = point;
		var i = curIndex + 1;
		curIndex ++;
        
        ajaxSend(bsn[index], point.lng , point.lat)
     
		resPts += bsn[index]+ ":" + point.lng + "," + point.lat+"\n" ;
        
        
	}
    
	document.getElementById('content1').value += resPts;
}

   
   
    
 function ajaxSend(bsn,bdjd,bdwd){
		 //------------------------------------------------------------------------------------ajax传递数据----------------------------------------------------------------------------------------------------------
     
                $.ajax({ 
         url:"ajax.php", //请求验证页面 
         type:"POST", //请求方式 可换为post 注意验证页面接收方式 
                    //data:"bdjd="+bdjd,//取得文本框数据，作为提交数据 注意前面的 user 此处格式 key=value 其他方式请参考ajax手册 
                    //data: "{bsn:'" + bsn + "',bdjd:'" + bdjd + "',bdwd:'" + bdwd + "'}", 
                     data: "bsn="+bsn+"&bdjd="+bdjd+"&bdwd="+bdwd,
         success: function(data) 
          { //请求成功时执行操作 
                    
              ch = new Array;
             ch = data.split(",");
                            
            document.getElementById('callback1').innerHTML =ch[0]+ch[1]+ch[2];
              
          }
              
           });
            }   
        
    
    

    

   
</script>


</head>
<body>
<div class="wrap">

<!--main-->
<div class="main">
    
    

<form>
<div class="box">
  <div id="b_1">
   <div class="box1">
         
		  
           <div align="center" style="padding-top:10px;">
            
            
   </div> 
      </div>
   </div> 
</div>
</form>
</div>
</div>
</body>
    <script>

        
        document.getElementById('zu').innerHTML="共有<?=$rsCnt?>条记录，这是第"+nowGroup+"组，分为"+allGroup+"组，每组20条记录，最后一组<?=$rsCnt%20?>条记录。"
        /*
 if(nowGroup<allGroup){ 
    window.setTimeout(function(){
        window.location = '￥批量转换坐标位置.php?zu='+(nowGroup+1)
    }, 20000);
}
    */
  
    </script>
    
    
</html>