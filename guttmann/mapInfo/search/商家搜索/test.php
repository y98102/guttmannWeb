<html>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<meta name="viewport" content="initial-scale=1.0, user-scalable=no" />
	<script type="text/javascript" src="//api.map.baidu.com/api?type=webgl&v=1.0&ak=Mp0X2Kac9mcVTodEMphDAUn3XdlgRsqb"></script>
    <title>搜索区域内关键词</title>
    <style>
        body,
        html,
        #container {
            overflow: hidden;
            width: 100%;
            height: 100%;
            margin: 0;
            font-family: "微软雅黑";
        }
        .info {
        z-index: 999;
        width: auto;
        min-width: 22rem;
        padding: .75rem 1.25rem;
        margin-left: 1.25rem;
        position: fixed;
        top: 1rem;
        background-color: #fff;
        border-radius: .25rem;
        font-size: 14px;
        color: #666;
        box-shadow: 0 2px 6px 0 rgba(27, 142, 236, 0.5);
    }
    </style>
</head>
<body>
	<div id="container"></div>
	<div class="info"> </div>
</body>
</html>
<script type="text/javascript">
	// 百度地图API功能
	var map = new BMapGL.Map("container");            // 创建Map实例
	map.centerAndZoom(new BMapGL.Point(113.11931,23.066308), 17);
	map.enableScrollWheelZoom();                            //启用滚轮放大缩小

	var local = new BMapGL.LocalSearch(map, {
		renderOptions:{map: map}
	});
	var pStart = new BMapGL.Point(113.11931,23.066308);
	var pEnd = new BMapGL.Point(113.116875,23.071162);
	var bs = new BMapGL.Bounds(pStart,pEnd);   //自己规定范围
	local.searchInBounds("企业", bs);

	var polygon = new BMapGL.Polygon([
		new BMapGL.Point(pStart.lng,pStart.lat),
		new BMapGL.Point(pEnd.lng,pStart.lat),
		new BMapGL.Point(pEnd.lng,pEnd.lat),
		new BMapGL.Point(pStart.lng,pEnd.lat)
		], {strokeColor:"blue", strokeWeight:6, strokeOpacity:0.5});
	map.addOverlay(polygon);
</script>
