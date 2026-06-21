<!DOCTYPE html>
<html>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf8" />
	<meta name="viewport" content="initial-scale=1.0, user-scalable=no" />
	<title>批量地址</title>
	<style type="text/css">
		body, html{width: 100%;height: 100%;margin:0;font-family:"微软雅黑";}
		#l-map{height:100%;width:80%;position:absolute; top:0; left:21%;}
		#r-result{width:20%;height:100%; font-size:14px;line-height:20px;position:absolute; top:0; left:0;}
	</style>
	<script type="text/javascript" src="http://api.map.baidu.com/api?v=2.0&ak=H3O4cDpUyEkAngQ3vYnUMNby"></script>
</head>
<body>
    <div id="r-result">
		<input type="button" value="批量地址解析" onclick="bdGEO()" />
		<div id="result"></div>
	</div>
	<div id="l-map"></div>
	
</body>
</html>
<script type="text/javascript">
	// 百度地图API功能
	var map = new BMap.Map("l-map");
	map.centerAndZoom(new BMap.Point(113.187338,23.091999), 13);
	map.enableScrollWheelZoom(true);
    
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
    
	var index = 0;
	var myGeo = new BMap.Geocoder();
	var adds = ['穆院联队工业园',
'汀圃工业区',
'凤秀岗工业区',
'街边七星工业区',
'广东省新光源产业基地',
'佛山市南海金星工业园',
'金城工业区',
'新招工业园',
'三环西路工业园',
'佛山市志高工业园',
'广东省新光源产业基地(罗村大道南)',
'佛山市大榄智博工业园',
'平北工业开发区',
'象岭工业园',
'佛山黄洞工业园',
'平塘工业区',
'佛山市平西工业园',
'大榄智博工业园',
'佛山市华南国际灯饰城',
'下安工业区',
'广禾物流园',
'南海日本中小企业工业园',
'南方报业传媒产业基地',
'儒溪新村工业区',
'沥中工业2区',
'卓成工业园',
'源田工业园',
'南海金星工业园',
'海元物流商城',
'龙头新联工业区',
'新桂工业区',
'安林电商物流园',
'佛山市华南（国际）创新产业园',
'盐步聚龙工业区',
'五群工业区',
'简村工业区',
'世锦生态工业园',
'幸福工业园',
'狮中工业区',
'广东西樵科技工业园',
'佛山一环科技园',
'佛罗伦萨小镇',
'沙水工业区',
'佛山市中欧合作科技产业园',
'联邦集团创新工业园',
'南海西樵山根寨边工业区',
'佛山市广东新材料产业基地',
'中欧科技合作产业园',
'共同工业区',
'广东家能工业园',
'佛山市电力科技产业园',
'佛山天安数码城',
'宏盛丰佛山狮山物流园',
'狮山红沙工业园区',
'汤村工业区',
'联东U谷国际企业港',
'永平工业区',
'西联东村工业开发区',
'镇南工业园',
'白沙桥大岗工业区',
'小坑尾工业区',
'普洛斯丹灶物流园',
'汇力丰工业园',
'佛山市瑞信工业园',
'南盈工业园',
'颜边工业区',
'小塘镇五星工业区',
'沙海工业区',
'东方工业园(新旺路)',
'天富·科技城',
'平西工业区',
'佛山市内衣产业园',
'展旗工业区',
'泰丰工业区',
'广东新材料产业基地',
'佛山市鸿晖都市产业园',
'林岳翔宇工业园',
'狮山白沙桥第三工业区',
'兴泰物流园',
'中企绿色总部·广佛基地',
'西岸工业区',
'水表村工业区',
'凯利讯工业园',
'浩昌工业园',
'丹灶生态工业园区',
'慧泉科技园',
'新兴工业园',
'敬洲园区',
'国宏仓储产业园',
'平洲工业区',
'粤港金融·科技园',
'华美工业园',
'华涌工业区',
'释石工业区',
'夏东二洲工业区',
'华南(国际)创新产业园',
'西桥工业区',
'长虹岭工业园',
'佛山市力进物流园',
'塱心工业区',


	];
	function bdGEO(){
		var add = adds[index];
		geocodeSearch(add);
		index++;
	}
	function geocodeSearch(add){
		if(index < adds.length-1){
			setTimeout(window.bdGEO,400);
		} 
		myGeo.getPoint(add, function(point){
			if (point) {
				document.getElementById("result").innerHTML +=  index + "、" + add + ":" + point.lng + "," + point.lat + "</br>";
				var address = new BMap.Point(point.lng, point.lat);
				addMarker(address,new BMap.Label(index+":"+add,{offset:new BMap.Size(20,-10)}));
			}
		}, "佛山市");
	}
	// 编写自定义函数,创建标注
	function addMarker(point,label){
		var marker = new BMap.Marker(point);
		map.addOverlay(marker);
		marker.setLabel(label);
	}
</script>
