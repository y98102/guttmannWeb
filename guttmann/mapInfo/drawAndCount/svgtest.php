

<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="initial-scale=1.0, user-scalable=no" />
    <script type="text/javascript" src="http://api.map.baidu.com/api?v=2.0&ak=H3O4cDpUyEkAngQ3vYnUMNby"></script>

    <title>svg</title>
    <style type="text/css">
		ul,li{list-style: none;margin:0;padding:0;float:left;}
		html{height:100%}
		body{height:100%;margin:0px;padding:0px;font-family:"微软雅黑";}
        #container{left:0;height:100%;width:100%;position:absolute; top:0; }
  
    </style>	
</head>
<body>
	
	
    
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
				var ply = new BMap.Polygon(rs.boundaries[i], {strokeWeight: 2, strokeColor: "#000", fillOpacity: 0.1, fillColor: "#ffffff"}); //建立多边形覆盖物
				map.addOverlay(ply);  //添加覆盖物
				pointArray = pointArray.concat(ply.getPath());
			}    
			             
        });      
</script>