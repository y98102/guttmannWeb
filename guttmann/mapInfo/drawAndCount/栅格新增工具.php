<?@session_start();



if($_GET['wd']<>""){$wd=$_GET['wd'];}else{$wd="23.06339";}
if($_GET['jd']<>""){$jd=$_GET['jd'];}else{$jd="113.147238";}
if($_GET['pq']<>""){$pq=$_GET['pq'];}else{$pq="桂城街道";}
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
<!--加载检索信息窗口-->
<script type="text/javascript" src="http://api.map.baidu.com/library/SearchInfoWindow/1.4/src/SearchInfoWindow_min.js"></script>
<link rel="stylesheet" href="http://api.map.baidu.com/library/SearchInfoWindow/1.4/src/SearchInfoWindow_min.css" />

<title>栅格新增工具</title>
</head>
<body onload="drawingManager.enableCalculate()">
    <div id="result">
    <dl>
          <dt>
       查找地标： </dt>
                <input id="gjz" name="gjz" type="text" style="width:100px; margin-right:10px;"  />
                <input type="button" value="搜索" onclick="sousuo()" />
        坐标：（不用填写，只需在地图点击）<br>
        
         <form  id="form1" name="form1" action="栅格新增写入数据.php" method="post">
                    <!--未知原因导致选镇区失败-->
                        区域：<br>
                          <table border='0'><tr><td>
                        <a href='栅格新增工具.php?pq=桂城街道'>桂城</a></td><td>
                    <a href='栅格新增工具.php?pq=大沥镇&jd=113.161512&wd=23.117237'>大沥</a></td><td>
                        <a href='栅格新增工具.php?pq=狮山镇&jd=113.004775&wd=23.144954'>狮山</a></td></tr><tr><td>
                     <a href='栅格新增工具.php?pq=里水镇&jd=113.163596&wd=23.206018'>里水</a></td><td>
                     <a href='栅格新增工具.php?pq=西樵镇&jd=113.007794&wd=22.944224'>西樵</a></td><td>
                     <a href='栅格新增工具.php?pq=九江镇&jd=113.00147&wd=22.838749'>九江</a></td></tr><tr><td>
                        <a href='栅格新增工具.php?pq=丹灶镇&jd=112.930755&wd=23.052807'>丹灶</a></td></tr>
                        </table>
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
                     <label><input type="radio" name="selectTu" id="wx" onclick="xuanTu('wx')"/>卫星图</label>                                                                        
 					 <label><input type="radio" name="selectTu" id="dt" onclick="xuanTu('dt')"/>地图</label>    
                  
                        <br>
                    
                     <input id="region" name="region" type="hidden" value="<?=$pq?>" style="width:200px; margin-right:10px;"  />
                        城市：<br><input id="city" name="city" value="佛山" type="text" style="width:200px; margin-right:10px;"  /><br>
                        行政区：<br><input id="qu" name="qu" value="南海"  type="text" style="width:200px; margin-right:10px;"  /><br>
                    	镇：<br><input id="zhen" name="zhen" value="<?=$pq?>" type="text" style="width:200px; margin-right:10px;"  /><br>
                        小区名称：<br><input id="xiaoqu" name="xiaoqu" type="text" style="width:200px; margin-right:10px;"  /><br>
                        小区面积：<br><input id="area" name="area" type="text" style="width:200px; margin-right:10px;"  /><br>
                    
                    	
                        
		
                       
         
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
	
    
    
	<script type="text/javascript">

    var jsons;
        
    // 百度地图API功能
	var map = new BMap.Map("allmap");
	//map.centerAndZoom(new BMap.Point(113.147238,23.06339), 10);
    map.centerAndZoom(new BMap.Point(<?=$jd.",".$wd?>), 15);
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
        
        
        
<?
//-------------------------------------------------------------提取数据库数据已有栅格记录,并显示，如要干净底图，屏蔽这里------------------------------------------------------
  include '../../opendb.php';
//$rs=mysql_query("select * from `map经促栅格` where zhen='西樵'",$link);
$rs=mysql_query("select * from `map南海栅格` where updateTime > '2029-10-16'",$link);
    
    while ($rows = mysql_fetch_array($rs)) {
       
       $arr = explode("|",$rows[5]);    //分解坐标                    
                

//-------------------------------------------------------------根据ID号与4的余数切换种颜色------------------------------------------------------       
    switch (substr($rows[0],-4)%5)
{
case "1":
  $color = "green";
  break;  
case "2":
  $color = "red";
  break;
case "3":
  $color = "yellow";
  break;
case "4":
  $color = "pink";
  break;
      default:
       $color = "blue";
       break;
}
    //  if($rows[7]<>""){$color = "blue";}
           
    ?>


var <?=$rows[0]?>=new BMap.Polygon([                                                                                                          
                                                                                                                                              
    <? for($i=0;$i<count($arr)-1;$i++){?>                                                                                                     
    new BMap.Point( <?=$arr[$i]?>),                                                                                                           
    <?}?>], {strokeColor:'black', strokeWeight:3, strokeOpacity:0.5,fillOpacity: 0.5,fillColor:'<?=$color?>'});                                     
                                                                                                                                              
   map.addOverlay(<?=$rows[0]?>);                                                                                                                        
      
       
var  <?=$rows[0]?>info='<?="地点：".$rows[1].$rows[2].$rows[3]."<br>小区名称：".$rows[4]."<br>面积：".$rows[6]."平方公里";?>'
        
                    
        
<?=$rows[0]?>.addEventListener('click', function(e){                                                                                                  
 var infoWindow = new BMap.InfoWindow(<?=$rows[0]?>info);                                                                                             
  map.openInfoWindow(infoWindow,new BMap.Point(e.point.lng ,e.point.lat));                                                                    
 });                                                                                                                                          
              <?=$rows[0]?>.addEventListener('rightclick', function(e){                                                                                                  
    var infoWindow1 = new BMap.InfoWindow("<a href='0insertNewLoupan.php'>新增楼盘</a><br><a href='1updateLoupan.php?lpid=<?=$rows[0]?>'>调整楼盘数据</a><br><a href='0deleteLoupan.php?lpid=<?=$rows[0]?>'>删除该楼盘数据</a>");                                                                                             
  map.openInfoWindow(infoWindow1,new BMap.Point(e.point.lng ,e.point.lat));                                                                    
 });                                                                                                                                   
   
            
              
                                                                                                                                  
      
	<?
	}
	//---------------------------------------------------------------------------------------------------------------------------------
   
//while ($rows = mysql_fetch_array($rs)) {echo $rows[0].$rows[1].$rows[2].$rows[3].$rows[5];}
    
    ?>
        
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
    
        
     
        
        
    var styleOptions = {
        strokeColor:"red",    //边线颜色。
        fillColor:"red",      //填充颜色。当参数为空时，圆形将没有填充效果。
        strokeWeight: 3,       //边线的宽度，以像素为单位。
        strokeOpacity: 0.8,	   //边线透明度，取值范围0 - 1。
        fillOpacity: 0.6,      //填充的透明度，取值范围0 - 1。
        strokeStyle: 'solid' //边线的样式，solid或dashed。
    }
    
    //实例化鼠标绘制工具-------------------------------------------------设置工具栏----------------------------------------------------------------
    var drawingManager = new BMapLib.DrawingManager(map, {
        isOpen: false, //是否开启绘制模式
        enableDrawingTool: true, //是否显示工具栏
       
        
        drawingToolOptions: {
            anchor: BMAP_ANCHOR_TOP_RIGHT, //位置
            offset: new BMap.Size(5, 5), //偏离值
            scale: 0.8, //工具栏缩放比例
	     //工具栏显示数据
	     drawingModes:[
	         BMAP_DRAWING_MARKER,	
             BMAP_DRAWING_CIRCLE,
            BMAP_DRAWING_RECTANGLE,
	         BMAP_DRAWING_POLYGON	
             
	     ]
        },
        circleOptions: styleOptions, //圆的样式
        polylineOptions: styleOptions, //线的样式
        polygonOptions: styleOptions, //多边形的样式
        rectangleOptions: styleOptions //矩形的样式
    });  
       
        //drawingManager.setDrawingMode(BMAP_DRAWING_POLYGON);
      
      
	 //添加鼠标绘制工具监听事件，用于获取绘制结果
    drawingManager.addEventListener('overlaycomplete', overlaycomplete);
        

        
  
  //----------------------------------------------------------提取数据点并布到地图上----------------------------------------------------------------------
<?        
//$rs1=mysql_query("select bsName,cntNo,bdjd,bdwd,qu,zhen from `baseStationNhPoint` where zhen like '%丹灶%' or  zhen like '%西樵%' or  zhen like '%九江%'",$link);
$rs1=mysql_query("select bsName,cntNo,bdjd,bdwd,qu,zhen from `baseStationNhPoint` where zhen = '%丹灶%' ",$link);//要显示基站，直接把“=”调整为“like”
$rsCnt=mysql_num_rows($rs);
        
   ?>     
    var points=new Array();
     var Bpoints = [];  // 添加基站海量点数据
    <?
    $ps=0;
    while ($rowPs = mysql_fetch_array($rs1)) {?>
    points[<?=$ps?>] ={ title: '<?=$rowPs[0]?>',count:'<?=$rowPs[1]?>',lng:'<?=$rowPs[2]?>',lat:'<?=$rowPs[3]?>',qu:'<?=$rowPs[4]?>',zhen:'<?=$rowPs[5]?>'};   
    Bpoints.push(new BMap.Point(<?=$rowPs[2].",".$rowPs[3]?>));           

<?   $ps=$ps+1;}
        

        
    ?>
           
        
   
            var options = {
            size: BMAP_POINT_SIZE_BIG,
            shape:BMap_Symbol_SHAPE_STAR,
            color: 'blue',
            opacity:0,
           //'rgb(100, 0, 255)'
         
        }            
        
              
          var pointCollection = new BMap.PointCollection(points, options);  // 初始化PointCollection
        
         map.addOverlay(pointCollection)       // 加载图层
        
         pointCollection.addEventListener('mouseover', function (e) {
           // alert('单击点的坐标为：' + e.point.lng + ',' + e.point.lat + " \r\r 基站名称：" + e.point.title);  // 监听鼠标覆盖事件
           var InfoPoint = new BMap.Point(e.point.lng ,e.point.lat);
         var infoWindow = new BMap.InfoWindow(" 小区名称：" + e.point.title  + "<br>行政区：" + e.point.qu  + "<br>小区：" + e.point.zhen  + "<br>覆盖人数：" + e.point.count );  // 创建信息窗口对象 
       		map.openInfoWindow(infoWindow,InfoPoint); //开启信息窗口
        });
        
            pointCollection.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
          });   
        
        
      
        
        
        
        
        
//-----------------------------------------------------其他函数--------------------------------------------------------------------------------      
        
    function clearAll() {
		for(var j = 0; j < overlays.length; j++){
            map.removeOverlay(overlays[j]);
        }
        overlays.length = 0   
    }
        
    
        function submitForm(){
            if(document.getElementById("xiaoqu").value==""){
                   alert("请输入名称");
                   document.getElementById("xiaoqu").focus()    
                                                        }
            else{document.getElementById('form1').submit();}
        
        }
 

     function clearAllthing(){
       // for(var i = 0; i < overlays.length; i++){
         //   map.removeOverlay(overlays[i]);
       // }
        overlays.length = 0
             document.getElementById("poit").value="";
          document.getElementById("poit1").value="";
        }
        
         function sousuo(){
    var local = new BMap.LocalSearch(map, {
		renderOptions:{map: map}
	});
	local.search(document.getElementById("gjz").value);
    drawingManager.close()
         }
        
   function xuanTu(dt){
   if (dt=="wx"){       map.setMapType(BMAP_SATELLITE_MAP)} else { map.setMapType(BMAP_NORMAL_MAP)};
   
   
   } 

</script>
   
</body>
</html>
