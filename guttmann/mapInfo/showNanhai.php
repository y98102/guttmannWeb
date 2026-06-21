<?
//本代码基于百度API示例中“覆盖物”的“热力图”编写
@session_start();
include '../opendb.php';
include '../test/限制ip.php';
$rs=mysql_query("select bsName,cntNo,bdjd,bdwd from `baseStation`",$link);
$rsqd=mysql_query("select bsName,bdjd,bdwd,wg,qdManager from `gpsqd2`",$link);

?>

<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="initial-scale=1.0, user-scalable=no" />
    <script type="text/javascript" src="http://api.map.baidu.com/api?v=2.0&ak=H3O4cDpUyEkAngQ3vYnUMNby"></script>
    <script type="text/javascript" src="http://api.map.baidu.com/library/Heatmap/2.0/src/Heatmap_min.js"></script>
    <title>南海基站用户分布</title>
    <style type="text/css">
		ul,li{list-style: none;margin:0;padding:0;float:left;}
		html{height:100%}
		body{height:100%;margin:0px;padding:0px;font-family:"微软雅黑";}
        #container{left:0;height:100%;width:90%;position:absolute; top:0; left:11%;}
        #r-result{left:90%;top:0;height:100%;width:10%;border-color:#F00;border-style:solid;}
    </style>	
</head>
<body>
	
	<div id="r-result">
		<input type="button"  onclick="addQD();" value="显示渠道点"/><input type="button"  onclick=" removeQD();" value="关闭渠道点"/>
        <input type="button"  onclick="addJZ();" value="显示基站"/><input type="button"  onclick=" removeJZ();" value="关闭基站"/>
        <p id="test"></p>
	</div>
    
    <div id="container"></div>
</body>
</html>
<script type="text/javascript">
    
    //-----------------------------------------------------------------------------------初始化地图----------------------------------------------------------------------
    
    var map = new BMap.Map("container",{enableMapClick: false});          // 创建地图实例，禁止百度自己的InfoWindow
    var point = new BMap.Point(113.0647542,23.0649616);
    map.centerAndZoom(point, 12);             // 初始化地图，设置中心点坐标和地图级别
    map.enableScrollWheelZoom(); // 允许滚轮缩放
    
    


               //-----------------------------------------------------------南海行政区---------------------------------------------------
    var bdary = new BMap.Boundary();
		bdary.get("佛山市南海区", function(rs){       //获取行政区域
		
			var count = rs.boundaries.length; //行政区域的点有多少个
			if (count === 0) {
				alert('未能获取当前输入行政区域');
				return ;
			}
          	var pointArray = [];
			for (var i = 0; i < count; i++) {
				var ply = new BMap.Polygon(rs.boundaries[i], {strokeWeight: 2, strokeColor: "green", fillOpacity: 0.1, fillColor: "#ffffff"}); //建立多边形覆盖物
				map.addOverlay(ply);  //添加覆盖物
				pointArray = pointArray.concat(ply.getPath());
			}    
			             
		});      
    
    
    
     //----------------------------------------------------------根据数据库生成points数组，内含title、count、lng、lat属性----------------------------------------------------------------------
    var pointsqd=new Array();
     var Bpointsqd = [];  // 添加基站海量点数据
    var points=new Array();
     var Bpoints = [];  // 添加基站海量点数据
    
    <?
    $j=0;
    while ($rowsqd = mysql_fetch_array($rsqd)) {?>
    pointsqd[<?=$j?>] ={ title: '<?=$rowsqd[0]?>',wg:'<?=$rowsqd[3]."：".$rowsqd[4]?>',lng:'<?=$rowsqd[1]?>',lat:'<?=$rowsqd[2]?>'};   
    Bpointsqd.push(new BMap.Point(<?=$rowsqd[1].",".$rowsqd[2]?>));           
    <?   $j=$j+1;}?>

           
            var optionsqd = {
            size: BMAP_POINT_SIZE_SMALL,
            shape: BMAP_POINT_SHAPE_CIRCLE,
            color: '#d340c3'
         }


        var pointCollectionjd = new BMap.PointCollection(pointsqd, optionsqd);  // 初始化PointCollection
           

        pointCollectionjd.addEventListener('mouseover', function (e) {
           // alert('单击点的坐标为：' + e.point.lng + ',' + e.point.lat + " \r\r 基站名称：" + e.point.title);  // 监听鼠标覆盖事件
           var InfoPoint = new BMap.Point(e.point.lng ,e.point.lat);
         var infoWindow = new BMap.InfoWindow(" 渠道名称：" + e.point.title + "<br>归属：" + e.point.wg );  // 创建信息窗口对象 
       		map.openInfoWindow(infoWindow,InfoPoint); //开启信息窗口
        });
        
        pointCollectionjd.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
         
          });   
   
        map.addOverlay(pointCollectionjd);  // 添加Overlay  
           
           

    
    
      //----------------------------------------------------------基站----------------------------------------------------------------------
  
    <?
    $i=0;
    while ($rows = mysql_fetch_array($rs)) {?>
    points[<?=$i?>] ={ title: '<?=$rows[0]?>',count:'<?=$rows[1]?>',lng:'<?=$rows[2]?>',lat:'<?=$rows[3]?>'};   
    Bpoints.push(new BMap.Point(<?=$rows[2].",".$rows[3]?>));           
    <?   $i=$i+1;}?>

           
            var options = {
            size: BMAP_POINT_SIZE_NORMAL,
            shape: BMap_Symbol_SHAPE_BACKWARD_CLOSED_ARROW,
            color: 'rgb(255,0,0)',
            opacity:0,
           //'rgb(100, 0, 255)'
         }
        
        var pointCollection = new BMap.PointCollection(points, options);  // 初始化PointCollection
 
        pointCollection.addEventListener('mouseover', function (e) {
           // alert('单击点的坐标为：' + e.point.lng + ',' + e.point.lat + " \r\r 基站名称：" + e.point.title);  // 监听鼠标覆盖事件
           var InfoPoint = new BMap.Point(e.point.lng ,e.point.lat);
         var infoWindow = new BMap.InfoWindow(" 基站名称：" + e.point.title + "<br>覆盖人数：" + e.point.count );  // 创建信息窗口对象 
       		map.openInfoWindow(infoWindow,InfoPoint); //开启信息窗口
        });
        
        pointCollection.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
         
          });   
        
        map.addOverlay(pointCollection);  // 添加Overlay    
           
  
           
           
           
function addQD(){
           pointCollectionjd.show()
           }
           
     function removeQD(){
            pointCollectionjd.hide();  // 移除Overlay    
           
           }
           
           
           
   function addJZ(){
           pointCollection.show()
           }
           
     function removeJZ(){
            pointCollection.hide();  // 移除Overlay    
           
           }        
           
           
           
</script>