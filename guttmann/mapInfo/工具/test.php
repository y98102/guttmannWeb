<!DOCTYPE html>
<html>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<meta name="viewport" content="initial-scale=1.0, user-scalable=no" />
	<style type="text/css">
		body, html{width: 100%;height: 100%;margin:0;font-family:"微软雅黑";}
		#allmap {height:500px; width: 100%;}
		#control{width:100%;}
	</style>
	<script type="text/javascript" src="//api.map.baidu.com/api?v=3.0&ak=H3O4cDpUyEkAngQ3vYnUMNby"></script>
	<title>设置线、面可编辑</title>
</head>
<body>
	<div id="allmap"></div>
	<div id="control">
		<button onclick = "polyline.enableEditing();polygon.enableEditing();">开启线、面编辑功能</button>
		<button onclick = "polyline.disableEditing();polygon.disableEditing();">关闭线、面编辑功能</button>
	</div>
</body>
</html>
<script type="text/javascript">
	// 百度地图API功能
	var map = new BMap.Map("allmap");
	map.centerAndZoom(new BMap.Point(113.018588,22.8291647), 18);
	map.enableScrollWheelZoom();

	
	
	var 九江 = new BMap.Polygon([
    new BMap.Point(113.018588,22.8291647),                                         
    new BMap.Point(113.018387,22.8289549),                                          
    new BMap.Point(113.018303,22.8287082),                                          
    new BMap.Point(113.018166,22.8285093),                                           
    new BMap.Point(113.018081,22.8282919),                                         
    new BMap.Point(113.018081,22.8280957),                                           
    new BMap.Point(113.018092,22.8278217),                                           
    new BMap.Point(113.018588,22.8291647),  
	], {strokeColor:"blue", strokeWeight:2, strokeOpacity:0.5});  //创建多边形
	map.addOverlay(九江);   //增加多边形
    
   
    /*
    var dws=new BMap.Polygon([   
             
    
                                                                                    
    new BMap.Point(113.018588,22.8291647),                                         
    new BMap.Point(113.018387,22.8289549),                                          
    new BMap.Point(113.018303,22.8287082),                                          
    new BMap.Point(113.018166,22.8285093),                                           
    new BMap.Point(113.018081,22.8282919),                                         
    new BMap.Point(113.018081,22.8280957),                                           
    new BMap.Point(113.018092,22.8278217),                                           
    new BMap.Point(113.018588,22.8291647),                                    
    
    ], {strokeColor:"blue", strokeWeight:2, strokeOpacity:0.5});  
    
    map.addOverlay(dws); */
</script>

