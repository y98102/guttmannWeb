<?
//本代码基于百度API示例中“覆盖物”的“热力图”编写

include '../../opendb.php';

//--------------------------------------------------------------更换数据表共有4处，本页两处，2002004ajax.php也有两处，请留意-------------------------------------



?>
<html xmlns="http://www.w3.org/1999/xhtml" >
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<script type="text/javascript" src="//api.map.baidu.com/api?type=webgl&v=1.0&ak=H3O4cDpUyEkAngQ3vYnUMNby"></script>
<script type="text/javascript" src="http://developer.baidu.com/map/jsdemo/demo/changeMore.js"></script>
   <script type="text/javascript" src="../../jqurey/jquery-2.1.1.min.js"></script>
<title>2022批量转坐标</title>
    
    
    <br>inputX：<br><textarea id="content" style="width:800px;border:1px solid #c5e2f2;height:300px; overflow:visible;" cols="20" rows="20"></textarea>  <div id="allmap" style="position: absolute; top:50;left:900px;width:600px;border:1px solid #c5e2f2;height:300px; overflow:visible;"></div>
   
       outputX:<br><textarea id="content1" style="width:800px;border:1px solid #c5e2f2;height:300px; overflow:visible;" cols="20" rows="20"></textarea>
      <textarea id="bsn" style="width:300px;border:1px solid #c5e2f2;height:300px; overflow:visible;" cols="20" rows="20"></textarea><br>
  
    zu:<div id="zu"></div>  
      <div id="callback1" align="center"> i  am callback1 </div>
    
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
  // document.getElementById('content1').innerHTML=data.points[i].lng

<? //------------------------------------------------------------------------打开数据库，列出要转换的坐标
   $zu=$_GET['zu'];
	if ($zu==""){$zu=0;}
	$recs=$zu*100;
	$rs=mysql_query("select * from `202202坐标转换`  limit ".$recs.",100",$link);//UPDATE 数据表自动update，请同时更新2002004ajax.php
	//echo "select * from `202202坐标转换`  limit ".$recs.",100";
	$rsCnt=mysql_num_rows($rs);
    while ($rows = mysql_fetch_array($rs)) { 
   
    ?>    
<script type="text/javascript">
  
       
    document.getElementById('content').value+="new BMapGL.Point(<?=$rows[2].",".$rows[3]?>),\n";
   // document.getElementById('outputgps').innerHTML += "输入坐标："+document.getElementById('inputgps').value;
    
    </script>
 
    <?}?>   
    
    
<script type="text/javascript">
    
    
    

    var points = [new BMapGL.Point(113.19078,23.03813),
new BMapGL.Point(113.19078,23.03813),
new BMapGL.Point(113.19078,23.03813),
new BMapGL.Point(113.19078,23.03813),
new BMapGL.Point(113.19078,23.03813),
new BMapGL.Point(113.19078,23.03813),
new BMapGL.Point(113.193151,23.038488),
new BMapGL.Point(113.193151,23.038488),
new BMapGL.Point(113.19776,23.04369),
new BMapGL.Point(113.19776,23.04369),
new BMapGL.Point(113.19776,23.04369),
new BMapGL.Point(113.195556,23.0424347),
new BMapGL.Point(113.18961,23.03919),
new BMapGL.Point(113.18961,23.03919),
new BMapGL.Point(113.18961,23.03919),
new BMapGL.Point(113.18961,23.03919),
new BMapGL.Point(113.18961,23.03919),
new BMapGL.Point(113.18961,23.03919),
new BMapGL.Point(113.18961,23.03919),
new BMapGL.Point(113.18961,23.03919),
    ];

    //地图初始化
    var bm = new BMapGL.Map("allmap");
    bm.centerAndZoom(new BMapGL.Point(116.378688937,39.9076296510), 15);

    //坐标转换完之后的回调函数
    translateCallback = function (data){
      if(data.status === 0) {
        for (var i = 0; i < data.points.length; i++) {
            bm.addOverlay(new BMapGL.Marker(data.points[i]));
            bm.setCenter(data.points[i]);
             document.getElementById('content1').innerHTML=document.getElementById('content1').innerHTML+data.points[i].lng+","+data.points[i].lat+"\n"
        }
      }
    }
    setTimeout(function(){
        var convertor = new BMapGL.Convertor();        
        convertor.translate(points, COORDINATES_WGS84, COORDINATES_BD09, translateCallback)
    }, 1000);

    /**
     * 坐标常量说明：
     * COORDINATES_WGS84 = 1, WGS84坐标
     * COORDINATES_WGS84_MC = 2, WGS84的平面墨卡托坐标
     * COORDINATES_GCJ02 = 3，GCJ02坐标
     * COORDINATES_GCJ02_MC = 4, GCJ02的平面墨卡托坐标
     * COORDINATES_BD09 = 5, 百度bd09经纬度坐标
     * COORDINATES_BD09_MC = 6，百度bd09墨卡托坐标
     * COORDINATES_MAPBAR = 7，mapbar地图坐标
     * COORDINATES_51 = 8，51地图坐标
    */
</script>
    
    
</html>