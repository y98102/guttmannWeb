<?
//本代码基于百度API示例中“覆盖物”的“热力图”编写
@session_start();
include '../../opendb.php';

if($_GET['wd']<>""){$wd=$_GET['wd'];}else{$wd="23.06339";}
if($_GET['jd']<>""){$jd=$_GET['jd'];}else{$jd="113.147238";}
if($_GET['pq']<>""){$pq=$_GET['pq'];}else{$pq="";}


$rs=mysql_query("select bdVilName,cntNo,bdjd,bdwd, govVilName from `288vil` where zhen like  '%".$pq."%'",$link);
//$rs=mysql_query("select bdVilName,cntNo,bdjd,bdwd, govVilName from `288vil` where bdVilName like  '%大同%'",$link);
$rsCnt=mysql_num_rows($rs);
?>
?>

<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="initial-scale=1.0, user-scalable=no" />
    <script type="text/javascript" src="http://api.map.baidu.com/api?v=2.0&ak=H3O4cDpUyEkAngQ3vYnUMNby"></script>
    <script type="text/javascript" src="http://api.map.baidu.com/library/Heatmap/2.0/src/Heatmap_min.js"></script>
    <title>南海村居人口分布热力图</title>
    <style type="text/css">
		ul,li{list-style: none;margin:0;padding:0;float:left;}
		html{height:100%}
		body{height:100%;margin:0px;padding:0px;font-family:"微软雅黑";}
       

#container {margin-right: 300px;height: 100%;overflow: hidden;}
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
</head>
<body onload="openHeatmap();">
	<div id="container"></div>
	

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
                                <a href='index.php?pq='>全区</a></td>
                        <td> <a href='index.php?pq=桂城'>桂城</a></td><td>
                    <a href='index.php?pq=大沥&jd=113.161512&wd=23.117237'>大沥</a></td><td>
                        <a href='index.php?pq=狮山&jd=113.004775&wd=23.144954'>狮山</a></td></tr><tr><td>
                     <a href='index.php?pq=里水&jd=113.163596&wd=23.206018'>里水</a></td><td>
                     <a href='index.php?pq=西樵&jd=113.007794&wd=22.944224'>西樵</a></td><td>
                     <a href='index.php?pq=九江&jd=113.00147&wd=22.838749'>九江</a></td></tr><tr><td>
                        <a href='index.php?pq=丹灶&jd=112.930755&wd=23.052807'>丹灶</a></td></tr>
                        </table>
        
       
        </form>
         </dl>
        </div>
             </body>
</html>
<script type="text/javascript">
    
    //-----------------------------------------------------------------------------------初始化地图----------------------------------------------------------------------
    
    var map = new BMap.Map("container",{enableMapClick: false});          // 创建地图实例，禁止百度自己的InfoWindow
    var point = new BMap.Point(113.0647542,23.0649616);
     map.centerAndZoom(new BMap.Point(<?=$jd.",".$wd?>), 12);            // 初始化地图，设置中心点坐标和地图级别
    map.enableScrollWheelZoom(); // 允许滚轮缩放
    
    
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
        
    
     //----------------------------------------------------------根据数据库生成points数组，内含title、count、lng、lat属性----------------------------------------------------------------------
    var points=new Array();
     var Bpoints = [];  // 添加基站海量点数据
    <?
    $i=0;
    while ($rows = mysql_fetch_array($rs)) {?>
    points[<?=$i?>] ={ title: '<?=$rows[0]?>',count:'<?=$rows[1]?>',lng:'<?=$rows[2]?>',lat:'<?=$rows[3]?>'};   
    Bpoints.push(new BMap.Point(<?=$rows[2].",".$rows[3]?>));           

<?   $i=$i+1;}?>
           
            var options = {
            size: BMAP_POINT_SIZE_BIG,
            shape: BMap_Symbol_SHAPE_BACKWARD_CLOSED_ARROW,
            color: '#FF6666',
            opacity:0,
           //'rgb(100, 0, 255)'
         
        }
        
        

    
        
        var pointCollection = new BMap.PointCollection(points, options);  // 初始化PointCollection
           
           
        pointCollection.addEventListener('mouseover', function (e) {
           // alert('单击点的坐标为：' + e.point.lng + ',' + e.point.lat + " \r\r 基站名称：" + e.point.title);  // 监听鼠标覆盖事件
           var InfoPoint = new BMap.Point(e.point.lng ,e.point.lat);
        // var infoWindow = new BMap.InfoWindow(" 村居：" + e.point.title + '<br>坐标：' + e.point.lng + ',' + e.point.lat + "<br>覆盖人数：" + e.point.count );  // 创建信息窗口对象 
           var infoWindow = new BMap.InfoWindow(" 村居：" + e.point.title  + "<br>覆盖人数：" + e.point.count );  
       		map.openInfoWindow(infoWindow,InfoPoint); //开启信息窗口
        });
        /*
        pointCollection.addEventListener('mouseout', function (e) {
           map.closeInfoWindow() 
         
          });   
        */
       
            map.addOverlay(pointCollection)
       
           
           
           //显示基站
           
           function hideBs(){
            map.addOverlay(pointCollection)
           }
       
           //隐藏基站
           
           function hideBs(){
            map.removeOverlay(pointCollection)
           }
          
        function sousuo(){
    var local = new BMap.LocalSearch(map, {
		renderOptions:{map: map}
	});
	local.search(document.getElementById("gjz").value);
    drawingManager.close()
         }     
    
   
</script>