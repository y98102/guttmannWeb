<html>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<meta name="viewport" content="initial-scale=1.0, user-scalable=no" />
	<style type="text/css">
		body, html{width: 100%;height: 100%;margin:0;font-family:"微软雅黑";}
		#allmap{height:85%;width:100%;}
		#r-result{width:100%; height:15%; font-size:14px;border-color:#F00;border-style:solid}
	</style>
	<script type="text/javascript" src="http://api.map.baidu.com/api?v=2.0&ak=H3O4cDpUyEkAngQ3vYnUMNby"></script>
	<title>渠道位置定位</title>
</head>
<body>
	
	<div id="r-result" >
     
        
        
        <form   action="resetqdgps2.php" method="post">
        第一步：搜索周边地标：<input id="gjz" name="gjz" type="text" style="width:100px; margin-right:10px;"  value="南海大道"/>
       <input type="button" value="搜索" onclick="sousuo()" /><br>
        第二步：请输入贵店的渠道代码: <input id="dm" name="dm" type="text" style="width:100px; margin-right:10px;"  /><br>
        第三步：请地图上点击贵店的位置。
		经度: <input id="longitude" name="longitude" type="text" style="width:100px; margin-right:10px;" />
		纬度: <input id="latitude" name="latitude" type="text" style="width:100px; margin-right:10px;" />
        
		<input type="button" value="提交" onclick="this.form.submit()" />
    
        </form>
	</div>
    
    <div id="allmap"></div>
</body>
</html>
<script type="text/javascript">

  

// 百度地图API功能
	var map = new BMap.Map("allmap");
	var point = new BMap.Point(113.100355,23.105504);
	map.centerAndZoom(point,13);
	var geoc = new BMap.Geocoder();    
    map.enableScrollWheelZoom(true);
    //-----------------------------------------------------------南海行政区---------------------------------------------------
    var bdary = new BMap.Boundary();
		bdary.get("佛山市南海区", function(rs){       //获取行政区域
			map.clearOverlays();        //清除地图覆盖物       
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
    
   //----------------------------------------------------------搜索功能---------------------------------------------------  
    function sousuo(){
    var local = new BMap.LocalSearch(map, {
		renderOptions:{map: map}
	});
	local.search(document.getElementById("gjz").value);
    }
    
    
     //----------------------------------------------------------监听事件--------------------------------------------------- 
    
    
    
	map.addEventListener("click", function(e){        
		var pt = e.point;
        document.getElementById("longitude").value=e.point.lng;
         document.getElementById("latitude").value=e.point.lat;
		geoc.getLocation(pt, function(rs){
			var addComp = rs.addressComponents;
			alert(addComp.province + ", " + addComp.city + ", " + addComp.district + ", " + addComp.street + ", " + addComp.streetNumber);
		});        
	});    
</script>
