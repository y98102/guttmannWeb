<?@session_start();
include '../drawAndCount/1auth2.php';
include '../../opendb.php';

if($_GET['wd']<>""){$wd=$_GET['wd'];}else{$wd="23.06339";}
if($_GET['jd']<>""){$jd=$_GET['jd'];}else{$jd="113.147238";}
$rsbs=mysql_query("select bsName,cntNo,bdjd,bdwd,id from `map佛山基站20210614`",$link);
$rsCnt=mysql_num_rows($rsbs);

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
                    <!--
                        区域：<br>
                          <table border='0'><tr><td>
                        <a href='0insertNewLoupan.php?pq=桂城街道'>桂城</a></td><td>
                    <a href='0insertNewLoupan.php?pq=大沥镇&jd=113.161512&wd=23.117237'>大沥</a></td><td>
                        <a href='0insertNewLoupan.php?pq=狮山镇&jd=113.004775&wd=23.144954'>狮山</a></td></tr><tr><td>
                     <a href='0insertNewLoupan.php?pq=里水镇&jd=113.163596&wd=23.206018'>里水</a></td><td>
                     <a href='0insertNewLoupan.php?pq=西樵镇&jd=113.007794&wd=22.944224'>西樵</a></td><td>
                     <a href='0insertNewLoupan.php?pq=九江镇&jd=113.00147&wd=22.838749'>九江</a></td></tr><tr><td>
                        <a href='0insertNewLoupan.php?pq=丹灶镇&jd=112.930755&wd=23.052807'>丹灶</a></td></tr>
                        </table>
-->
             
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
                           <input type="button"  onclick="showBs();" value="显示基站"/><input type="button"  onclick="hideBs();" value="隐藏基站"/>
                    	
                        
		
                       
         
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
    map.addControl(new BMap.MapTypeControl());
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
    
//----------------------------------------------------------提取基站数据----------------------------------------------------------------------
    var points=new Array();
     //var Bpoints = [];  // 添加基站海量点数据
    <?
    $i=0;
    while ($rowsbs = mysql_fetch_array($rsbs)) {?>
    points[<?=$i?>] ={ title: '<?=$rowsbs[0]?>',ID:'<?=$rowsbs[4]?>',lng:'<?=$rowsbs[2]?>',lat:'<?=$rowsbs[3]?>'};   
   // Bpoints.push(new BMap.Point(<=$rows[2].",".$rows[3]?>));           

<?   $i=$i+1;}?>
           
            var options = {
            size: BMAP_POINT_SIZE_NORMAL,
            shape: BMap_Symbol_SHAPE_BACKWARD_CLOSED_ARROW,
            color: '#FF6666',
            opacity:0,
           //'rgb(100, 0, 255)'
         
        }
        
        

    
        
        var pointCollection = new BMap.PointCollection(points, options);  // 初始化PointCollection
           
           
        pointCollection.addEventListener('mouseover', function (e) {
           // alert('单击点的坐标为：' + e.point.lng + ',' + e.point.lat + " \r\r 基站名称：" + e.point.title);  // 监听鼠标覆盖事件
           var InfoPoint = new BMap.Point(e.point.lng ,e.point.lat);
        // var infoWindow = new BMap.InfoWindow(" 基站名称：" + e.point.title + '<br>坐标为：' + e.point.lng + ',' + e.point.lat + "<br>覆盖人数：" + e.point.count );  // 创建信息窗口对象 
              var infoWindow = new BMap.InfoWindow(" 基站名称：" + e.point.title + '<br>坐标为：' + e.point.lng + ',' + e.point.lat + "<br>ID：" + e.point.ID );  // 创建信息窗口对象 
       		map.openInfoWindow(infoWindow,InfoPoint); //开启信息窗口
        });
        
        pointCollection.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
         
          });   
        
       
           
    
    
               
           function showBs(){
            map.addOverlay(pointCollection)
           }
       
           //隐藏基站
           
           function hideBs(){
            map.removeOverlay(pointCollection)
           }
          
    
    <?
$rsname=mysql_query("select distinct(name) from `202202坐标转换`",$link);

   ?>

        
//-------------------------------------------------------------去重提取NAME，------------------------------------------------------
  <?  while ($rowsName = mysql_fetch_array($rsname)) {
        
    $rs=mysql_query("select * from `202202坐标转换` where name = '".$rowsName[0]."'",$link);
        
     ?> document.getElementById('poit1').value+= "<?=$rowsName[0]?>"
        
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
    
    document.getElementById('poit1').value+= "\n"
    
  <?  }//   while ($rowsName = mysql_fetch_array($rsname)) {
      
?>
    </script>
</body>
</html>
