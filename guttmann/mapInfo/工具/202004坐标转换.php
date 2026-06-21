<?
//-----------------------------------------本代码不涉及数据库字段NAME-----------------------------------------------------------
$zu=$_GET['zu'];
if ($zu==""){$zu=0;}
$cvp=20;   //每次转换个数
$recs=$zu*$cvp;
include '../../opendb.php';


//--------------------------------------------------------------更换数据表共有4处，本页两处，2002004ajax.php也有两处，请留意-------------------------------------


$rs=mysql_query("select Name from `202202坐标转换` where 'bdjd'='' ",$link);//UPDATE 数据表自动update，请同时更新2002004ajax.php
$rsCnt=mysql_num_rows($rs);



$selectSQl="select id,Name,gpsjd,gpswd from `202202坐标转换` where 'bdjd'=''  limit ".$recs.",".$cvp;//UPDATE 数据表自动update，请同时更新2002004ajax.php
//echo $selectSQl;
$rs=mysql_query($selectSQl,$link);




?>
<html xmlns="http://www.w3.org/1999/xhtml" >
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
 <script type="text/javascript" src="http://api.map.baidu.com/api?v=2.0&ak=H3O4cDpUyEkAngQ3vYnUMNby"></script>
<script type="text/javascript" src="http://developer.baidu.com/map/jsdemo/demo/changeMore.js"></script>
   <script type="text/javascript" src="../../jqurey/jquery-2.1.1.min.js"></script>
<title>GPS坐标批量转百度坐标</title>
     <div align="center" style="color:#006AAD;font-size:16px;font-weight:bold;">GPS坐标批量转百度坐标</div>
    <br>inputX：<br><textarea id="content" style="width:800px;border:1px solid #c5e2f2;height:300px; overflow:visible;" cols="20" rows="20"></textarea><br>
       outputX:<br><textarea id="content1" style="width:800px;border:1px solid #c5e2f2;height:300px; overflow:visible;" cols="20" rows="20"></textarea>
      <textarea id="bsn" style="width:300px;border:1px solid #c5e2f2;height:300px; overflow:visible;" cols="20" rows="20"></textarea><br>
    zu:<div id="zu"></div>  
      <div id="callback1" align="center"> i  am callback1 </div>
    

    
<? while ($rows = mysql_fetch_array($rs)) {
    
   
    ?>    
<script type="text/javascript">
  
       
    document.getElementById('content').value+="<?=$rows[0].",".$rows[1].",".$rows[2].",".$rows[3]?>;\n";
   // document.getElementById('outputgps').innerHTML += "输入坐标："+document.getElementById('inputgps').value;
    
    </script>
 
    <?}?>
    
    
    
    
    
    
    <script>
        var allGroup=<?=ceil($rsCnt/$cvp)?>;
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
    
		 gpsPoints[gpsPoints.length] = new BMap.Point(pt[2],pt[3]);
         
    	document.getElementById('bsn').value += pt[0] + ";";
         
        //document.getElementById('content1').value +=pt[2]+",";
		
       
	}
   
 	BMap.Convertor.transMore(gpsPoints,0,callback); 

                
//----------------------------------------------------------------------转换坐标回调函数---------------------------------------------------------------------

function callback(xyResults) {
	var resPts = "";
	var xyResult = null;
    var allbsn = document.getElementById('bsn').value;
	var bsn = allbsn.split(';');
    document.getElementById('callback1').innerHTML =""
    
	for(var index in xyResults){
		xyResult = xyResults[index];     
		if(xyResult.error != 0){continue;}//出错就直接返回;
		var point = new BMap.Point(xyResult.x, xyResult.y);
		resPts[index] = point;
		var i = curIndex + 1;
		curIndex ++;
  
           //---------------------------------------------------------更改数据库开关---------------------------------------------------------------------
        ajaxSend(bsn[index], point.lng , point.lat)
     
		
        resPts += bsn[index]+ ":" + point.lng + "," + point.lat //+"\n" ;
        
	}
    
	document.getElementById('content1').value += resPts;
}

   
   
    
 function ajaxSend(bsn,bdjd,bdwd){
		 //------------------------------------------------------------------------------------ajax传递数据----------------------------------------------------------------------------------------------------------
     
     $.ajax({ 
         url:"202203ajax.php", //请求验证页面 
         type:"POST",
         data: "bsn="+bsn+"&bdjd="+bdjd+"&bdwd="+bdwd,
         success: function(data) 
          { //请求成功时执行操作 
             ch = new Array;
              document.getElementById('callback1').innerHTML += data + "<br>"
           //  ch = data.split(",");
                            
         // document.getElementById('callback1').innerHTML = "已更新到"+ch[0]+ch[1];
              
          }//success: function(data) 
              
           });// $.ajax({ 
            }   // function ajaxSend(bsn,bdjd,bdwd)
        
    
    

    

   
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

        
        document.getElementById('zu').innerHTML="共有<?=$rsCnt?>条记录，这是第"+nowGroup+"组，分为"+allGroup+"组，每组<?=$cvp?>条记录，最后一组<?=$rsCnt%$cvp?>条记录。"
        
        
 //------------------------------------------------------------设置延时2秒重新跑一次数据---------------------------------------------------------------------------------   
 if(nowGroup<allGroup){ 
    window.setTimeout(function(){
        window.location = '202204坐标转换.php?zu='+(nowGroup+1)
    }, 15000);
}
    
  
    </script>
    
    
</html>