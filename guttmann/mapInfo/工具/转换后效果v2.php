<?@session_start();
$zb="202202坐标转换";//统一数据表
include '../drawAndCount/1auth2.php';
include '../../opendb.php';

if($_GET['wd']<>""){$wd=$_GET['wd'];}else{$wd="23.06339";}
if($_GET['jd']<>""){$jd=$_GET['jd'];}else{$jd="113.147238";}

?>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="viewport" content="initial-scale=1.0, user-scalable=no" />
<style type="text/css">
body, html{width: 100%;height: 100%;overflow: hidden;margin:0;}
#allmap {margin-right: 300px;height: 100%;overflow: hidden;}
#result {border-left:1px dotted #999;height:100%;width:295px;position:absolute;top:0px;right:0px;font-size:12px;overflow-y:scroll;}
dl,dt,dd,ul,li{
    margin:0;
    padding:0;
    list-style:none;
}
p{font-size:12px;}
dt{
    font-size:14px;
    font-family:"微软雅黑";
    font-weight:bold;
    border-bottom:1px dotted #000;
    padding:5px 0 5px 5px;
    margin:5px 0;
}
dd{
    padding:5px 0 0 5px;
}
li{
    line-height:28px;
}

    
</style>
    	<script type="text/javascript" src="http://api.map.baidu.com/api?v=2.0&ak=H3O4cDpUyEkAngQ3vYnUMNby"></script>
    
<!--加载鼠标绘制工具-->
<script type="text/javascript" src="http://api.map.baidu.com/library/DrawingManager/1.4/src/DrawingManager_min.js"></script>
<link rel="stylesheet" href="http://api.map.baidu.com/library/DrawingManager/1.4/src/DrawingManager_min.css" />

 <script type="text/javascript" src="http://api.map.baidu.com/library/DistanceTool/1.2/src/DistanceTool_min.js"></script>    
<!--加载检索信息窗口-->
<script type="text/javascript" src="http://api.map.baidu.com/library/SearchInfoWindow/1.4/src/SearchInfoWindow_min.js"></script>
<link rel="stylesheet" href="http://api.map.baidu.com/library/SearchInfoWindow/1.4/src/SearchInfoWindow_min.css" />

<title>提交坐标</title>
</head>
<body onload="drawingManager.enableCalculate()">
    <div id="result">
    <dl>
              
       
    	
  
                
                <dt>
       查找地标： </dt>
                <input id="gjz" name="gjz" type="text" style="width:100px; margin-right:10px;"  />
                <input type="button" value="搜索" onclick="sousuo()" />
        坐标：（不用填写，只需在地图点击）<br>
        
         <form  id="form1" name="form1" action="0inserDb.php" method="post">
                   
             
             <a href='http://1.guttmann.sinaapp.com/mapInfo/drawAndCount/%E7%94%BB%E6%A0%85%E6%A0%BC%E5%B7%A5%E5%85%B7_%E5%86%9C%E8%A1%8C.php'>再画一个</a>
          	<dt>绘制功能</dt>
        <dd>
           
                    <label><input type="radio" name="drawmode" id="drawmode" onclick="drawingManager.close()"/>拖动模式</label>
                
                <li>
                    <label><input type="radio" name="drawmode" onclick="drawingManager.open();drawingManager.setDrawingMode(BMAP_DRAWING_POLYGON)"/>画多边形</label>
                </li>
 <textarea id="poit1" name="poit1" style="width:200px;height:100px;margin-right:10px;resize:none;" readonly></textarea ><br>
                         <input type='text' id="poit" name="poit" >
    	<dt>小区数据：</dt>
        <dd>
            <ul>
                <li>
                    
               
                        <br>
                    
                     <input id="region" name="region" type="hidden" value="<?=$pq?>" style="width:200px; margin-right:10px;"  />
                        城市：<br><input id="city" name="city" value="佛山" type="text" style="width:200px; margin-right:10px;"  /><br>
                        行政区：<br><input id="qu" name="qu" value="南海"  type="text" style="width:200px; margin-right:10px;"  /><br>
                    	镇：<br><input id="zhen" name="zhen" value="桂城" type="text" style="width:200px; margin-right:10px;"  /><br>
                        小区名称：<br><input id="xiaoqu" name="xiaoqu" type="text" style="width:200px; margin-right:10px;"  /><br>
                        小区面积：<br><input id="area" name="area" type="text" style="width:200px; margin-right:10px;"  /><br>
                           <input type="button"  onclick="showBs();" value="显示BS"/><input type="button"  onclick="hideBs();" value="隐藏BS"/>
                    	
                        
		
                       
         
                    <input type="button" value="提交" onclick="submitForm()"/>
                    <input type="button" value="清除所有覆盖物" onclick="clearAllthing()"/>
                     <!-- <input type="button" value="获取绘制的覆盖物个数" onclick="alert(overlays.length)"/>-->
                       
                </li>
            </ul>
        </dd>
              </form>
    </dl>
</div>
	<div id="allmap" style="overflow:hidden;zoom:1;position:relative;">	
		<div id="map" style="height:100%;-webkit-transition: all 0.5s ease-in-out;transition: all 0.5s ease-in-out;"></div>
	</div>
<script>
    
 var jsons;
        
    // 百度地图API功能
	var map = new BMap.Map("allmap");
	map.centerAndZoom(new BMap.Point(<?=$jd.",".$wd?>), 12);
    //map.setMapType(BMAP_SATELLITE_MAP) //卫星图
    map.addControl(new BMap.MapTypeControl());
    map.addControl(new BMapLib.DistanceTool(map));
 
   

	map.enableScrollWheelZoom();
    var overlays = [];

        
//------------------------------------------------------------------------------画出南海地图--------------------------------------------------------------------------        
		var bdary = new BMap.Boundary();
		bdary.get("佛山市南海区", function(rs){       //获取行政区域
		
			var count = rs.boundaries.length; //行政区域的点有多少个
			if (count === 0) {
				alert('未能获取当前输入行政区域');
				return ;
			}
          	var pointArray = [];
			for (var i = 0; i < count; i++) {
				var ply = new BMap.Polygon(rs.boundaries[i], {strokeWeight: 2, strokeColor: "#ff0000",fillOpacity: 0.0, fillColor: "none"}); //建立多边形覆盖物
				map.addOverlay(ply);  //添加覆盖物
				pointArray = pointArray.concat(ply.getPath());
                
         
			}    
		             
		});  

    
       var overlaycomplete = function(e){
           
	//--------------------------------------------------------------画点-------------------------------------------------------------------           
        overlays.push(e.overlay);
           
            if (e.drawingMode == BMAP_DRAWING_MARKER) {
                document.getElementById("poit").value="";
                document.getElementById("poit").value+= e.overlay.getPosition().lng + ',' + e.overlay.getPosition().lat;
            }
           
   	//--------------------------------------------------------------画面-------------------------------------------------------------------        
            if (e.drawingMode == BMAP_DRAWING_POLYLINE || e.drawingMode == BMAP_DRAWING_POLYGON || e.drawingMode == BMAP_DRAWING_RECTANGLE) {
                  document.getElementById("poit").value="";
          for(var j = 0; j < e.overlay.getPath().length; j++){
              document.getElementById("poit1").value+=e.overlay.getPath()[j].lng+","+e.overlay.getPath()[j].lat+"\n";
                 document.getElementById("poit").value+=e.overlay.getPath()[j].lng+","+e.overlay.getPath()[j].lat+"|";}
                
                //------------------------------------------------------获得多边形面积代码------------------------------------------------------
  					 document.getElementById("area").value=(e.calculate/1000000);
            }
            
    };
    
    
    
    <?
     //$rsname=mysql_query("select distinct(name) from `202202坐标转换`",$link);

       $rsname=mysql_query("select distinct(name) from `".$zb."`",$link);
    
    
   
   ?>

     
//-------------------------------------------------------------去重提取NAME，------------------------------------------------------
  <?  while ($rowsName = mysql_fetch_array($rsname)) {
	 
    $rs=mysql_query("select * from `".$zb."` where name = '".$rowsName[0]."'",$link);
    $num_rows = mysql_num_rows($rs);
    if($num_rows > 1){ //-------------------------------如果是AOI，则显示AOI-----------------------------------
     ?>
    	
    
  
        
         var <?=$rowsName[0]?>=new BMap.Polygon([   
             
  <?
         while ($rows = mysql_fetch_array($rs)) {
 ?>
             new BMap.Point(<?=$rows[4].",".$rows[5]?>),    
  <? } //while ($rows = mysql_fetch_array($rs)) {?>
          
    ], {strokeColor:"blue", strokeWeight:2, strokeOpacity:0.5,fillColor:'red'});  
    
    
    map.addOverlay(<?=$rowsName[0]?>);
    
    var  <?=$rowsName[0]?>info='<?="名称：".$rowsName[0];?>'
    
    <?=$rowsName[0]?>.addEventListener('click', function(e){                                                                                                  
 var infoWindow = new BMap.InfoWindow(<?=$rowsName[0]?>info);                                                                                             
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat));                                                                    
 });     
 <?   }//  if($num_rows > 1){
 
    
    else 
 
    
    {
     $rows = mysql_fetch_array($rs);
	?>  
    // document.getElementById('poit1').value+=  "lng:< ?=$rows[4]?>,lat:< ?=$rows[5]?>"
      
    var point<?=$rows[0]?> = new BMap.Point(<?=$rows[4]?>,<?=$rows[5]?>);
    var marker<?=$rows[0]?>  = new BMap.Marker(point<?=$rows[0]?>,{ size: BMAP_POINT_SIZE_NORMAL,shape: BMap_Symbol_SHAPE_BACKWARD_CLOSED_ARROW});// 创建标注

    
    
    marker<?=$rows[0]?>.addEventListener('mouseover', function (e) {
           var InfoPoint<?=$rows[0]?> = new BMap.Point(<?=$rows[4]?> ,<?=$rows[5]?>);
           var infoWindow<?=$rows[0]?> = new BMap.InfoWindow("ID：<?=$rows[0]?><br>名称：<?=$rows[1]?><br>坐标为： <?=$rows[4]?> ,<?=$rows[5]?>");  // 创建信息窗口对象 
       	   map.openInfoWindow(infoWindow<?=$rows[0]?>,InfoPoint<?=$rows[0]?>); //开启信息窗口
        });
        
      marker<?=$rows[0]?>.addEventListener('click', function (e) { 
    	document.getElementById('poit1').value+= "<?=$rows[1]?>\n"
       });  
    
    marker<?=$rows[0]?>.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
         
          });   
    
	map.addOverlay(marker<?=$rows[0]?>);             // 将标注添加到地图中
     

 
        
     //------------------------------------------------------------在这里补充POI显示
 <? 
    }//  if($num_rows > 1){
        ?>
   
 <?    
   }//   while ($rowsName = mysql_fetch_array($rsname)) {
      
?>
    </script>
</body>
</html>
