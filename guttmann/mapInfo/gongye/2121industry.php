<?@session_start();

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
#allmap {height: 100%;overflow: hidden; width:80%}
#result {border-left:1px dotted #999;height:100%;width:20%;left:80%;position:absolute;top:0px;right:0px;font-size:12px;overflow-y:scroll;}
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
<!--加载第三方底色颜色库-->
<script type="text/javascript" src="http://developer.baidu.com/map/custom/stylelist.js"></script>
    
 <script type="text/javascript" src="../../jqurey/jquery-2.1.1.min.js"></script>
<title>全量栅格显示</title>
</head>
<body onload="drawingManager.enableCalculate()">
    <div id="result">
    <dl>
              
       
    	
  
                
                <dt>
       查找地标： </dt>
                <input id="gjz" name="gjz" type="text" style="width:100px; margin-right:10px;"  />
                <input type="button" value="搜索" onclick="sousuo()" />
        
         <a href='http://1.guttmann.sinaapp.com/mapInfo/drawAndCount/%E6%A0%85%E6%A0%BC%E6%96%B0%E5%A2%9E%E5%B7%A5%E5%85%B7.php'>再画一个</a>
     <br>请选择地图底色<br>
    <select id="stylelist" onchange="changeMapStyle(this.value)">
    <option value="normal">默认地图样式</option> //系统默认
    <option value="light">清新蓝风格</option> //不需要第三方库
    <option value="dark">黑夜风格</option>    //不需要第三方库
    <option value="redalert">红色警戒风格</option>
    <option value="googlelite">精简风格</option>
    <option value="grassgreen">自然绿风格</option>
    <option value="midnight">午夜蓝风格</option>
    <option value="pink">浪漫粉风格</option>
    <option value="darkgreen">青春绿风格</option>
    <option value="bluish">清新蓝绿风格</option>
    <option value="grayscale">高端灰风格</option>
    <option value="hardedge">强边界风格</option>
</select>

    </dl>
        <br>
        <div id="hy">
            
        </div>
</div>
    
    
	<div id="allmap" style="overflow:hidden;zoom:1;position:relative;">	
		<div id="map" style="height:100%;-webkit-transition: all 0.5s ease-in-out;transition: all 0.5s ease-in-out;"></div>
	</div>
	
    
    
	<script type="text/javascript">

    var jsons;
        
    // 百度地图API功能
	var map = new BMap.Map("allmap");
	map.centerAndZoom(new BMap.Point(<?=$jd.",".$wd?>), 12);
    map.addControl(new BMap.MapTypeControl());
	map.enableScrollWheelZoom();
    var overlays = [];
        
   // changeMapStyle("midnight")    //转换地图风格    
        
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

  /*----------------------------------------------------------提取数据点并布到地图上---------------------------------------------------------------------- */
       
$rs=mysql_query("select distinct(行业大类) from `g规上工业企业`",$link);
 while ($rowHy = mysql_fetch_array($rs)) {?>
   $("#hy").html($("#hy").html()+"<a href='http://1.guttmann.sinaapp.com/mapInfo/gongye/2121industry.php?hy=<?=$rowHy[0]?>'><?=$rowHy[0]?></a>" + "<br>");     
        
<?}
        // while ($rowHy = mysql_fetch_array($rs))
        ?>

        
      
        
<?  
  /*----------------------------------------------------------提取数据点并布到地图上---------------------------------------------------------------------- */
if($_GET['hy']<>""){$hy="where 行业大类='".$_GET['hy']."'";}else{$hy="";}
        
$rs1=mysql_query("select 编号,公司,社保人数,经度,纬度,镇区,注册资金,行业代码,行业大类,行业中类,行业小类,镇区,地址 from `g规上工业企业` where 行业小类='塑料包装箱及容器制造'".$hy,$link);

        
   ?>     
    var points=new Array();
     var Bpoints = [];  // 添加基站海量点数据
    <?
    $ps=0;
    while ($rowPs = mysql_fetch_array($rs1)) {?>
    points[<?=$ps?>] ={ id:'<?=$rowPs[0]?>',title: '<?=$rowPs[1]?>',count:'<?=$rowPs[2]?>',lng:'<?=$rowPs[3]?>',lat:'<?=$rowPs[4]?>',qu:'<?=$rowPs[5]?>',zhen:'<?=$rowPs[6]?>',hy:'<?=$rowPs[8]?>',addr:'<?=$rowPs[12]?>'};   
    Bpoints.push(new BMap.Point(<?=$rowPs[3].",".$rowPs[4]?>));           

<?   $ps=$ps+1;}
        

        
    ?>
           
        
   
            var options = {
            size: BMAP_POINT_SIZE_SMALL,
            shape:BMap_Symbol_SHAPE_CIRCLE,
            color: 'red',
            opacity:0,
           //'rgb(100, 0, 255)'
         
        }            
        
              
          var pointCollection = new BMap.PointCollection(points, options);  // 初始化PointCollection
        
         map.addOverlay(pointCollection)       // 加载图层
        
         pointCollection.addEventListener('mouseover', function (e) {
           // alert('单击点的坐标为：' + e.point.lng + ',' + e.point.lat + " \r\r 基站名称：" + e.point.title);  // 监听鼠标覆盖事件
           var InfoPoint = new BMap.Point(e.point.lng ,e.point.lat);
        // var infoWindow2 = new BMap.InfoWindow("ID：" + e.point.id  + "<br>企业名称：" + e.point.title  + "<br>镇区：" + e.point.qu  + "<br>注册资金：" + e.point.zhen  + "<br>社保人数：" + e.point.count + "<br>行业大类：" + e.point.hy + "<br>地址：" + e.point.addr );  // 创建信息窗口对象 
       		var infoWindow2 = new BMap.InfoWindow("车辆ID：粤E****");  // 创建信息窗口对象 
       		
             map.openInfoWindow(infoWindow2,InfoPoint); //开启信息窗口
        });
        
            pointCollection.addEventListener('rightclick', function (e) {
           map.closeInfoWindow() 
          });   
        
       
      
        
        
        
        
        

        
//----------------------------------------------选择底色        
        
   function changeMapStyle(style){
    var mapStyle ={
        features: ["road","building","water","land"],//隐藏地图上的"poi",
        //style : style,
        stylers: { "visibility": "off" }///////
                   
    };
    map.setMapStyle(mapStyle);
}

</script>
   
</body>
</html>
