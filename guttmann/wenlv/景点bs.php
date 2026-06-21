<?@session_start();


include '../opendb.php';
include '../test/限制ip.php';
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
<!--加载测距工具-->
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
           
                    <label><input type="radio" name="drawmode" id="drawmode" onclick="myDistanceToolObject.close()"/>拖动模式</label>
                
                <li>
                    <label><input type="radio" name="drawmode" onclick="myDistanceToolObject.open();"/>测距工具</label>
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
    map.addControl(new BMapLib.DistanceTool());
 	var myDistanceToolObject = new BMapLib.DistanceTool(map, { lineStroke: 2 });
     
   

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
    
    
    
   
     
//-------------------------------------------------------------去重提取NAME，------------------------------------------------------
  <?  
	 
    $rs=mysql_query("select bsid,areaid,area_nam,color,lng,lat,group_concat(cgi separator '<br>') from wlbs20220525 group by bsid",$link);
     // $rs=mysql_query("select bsid,areaid,area_nam,color,lng,lat,cgi from wlbs20220525 where  bsid='wl885575' ");
    while ($rows =mysql_fetch_array($rs)) {
	
    ?>  
    // document.getElementById('poit1').value+=  "lng:< ?=$rows[4]?>,lat:< ?=$rows[5]?>"
      
    var point<?=$rows[0]?> = new BMap.Point(<?=$rows[4]?>,<?=$rows[5]?>);
   
     var marker<?=$rows[0]?>  = new BMap.Marker(point<?=$rows[0]?>,{ 
  	// 初始化方向向下的闭合箭头
  		icon: new BMap.Symbol(BMap_Symbol_SHAPE_STAR, {
    	scale: 1,
    	strokeWeight: 1,
    	rotation: 180,
    	fillColor: '<?=$rows[3]?>',
    	fillOpacity: 0.8
  		})});// 创建标注
    
    
    marker<?=$rows[0]?>.addEventListener('mouseover', function (e) {
           var InfoPoint<?=$rows[0]?> = new BMap.Point(<?=$rows[4]?> ,<?=$rows[5]?>);
           var infoWindow<?=$rows[0]?> = new BMap.InfoWindow("ID：<?=$rows[0]?><br>名称：<?=$rows[2]?><br>坐标为： <?=$rows[4]?> ,<?=$rows[5]?><br>包含：<br><?=$rows[6]?>");  // 创建信息窗口对象 
       	   map.openInfoWindow(infoWindow<?=$rows[0]?>,InfoPoint<?=$rows[0]?>); //开启信息窗口
        });
        
      marker<?=$rows[0]?>.addEventListener('click', function (e) { 
    	document.getElementById('poit1').value+= "<?=$rows[0]?>\n"
       });  
    /*
    marker<=$rows[0]?>.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
         
          });   
    */
	map.addOverlay(marker<?=$rows[0]?>);             // 将标注添加到地图中
     <?

    }?>
        
     //------------------------------------------------------------在这里补充POI显示

    </script>
</body>
</html>
