<!DOCTYPE html>
<html>
<head>
    	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
  <title>点击获取GPS坐标</title>
  <script src="https://api.map.baidu.com/api?v=3.0&ak=http://api.map.baidu.com/api?v=2.0&ak=H3O4cDpUyEkAngQ3vYnUMNby"></script>
</head>
<body>
  <h1>点击获取GPS坐标</h1>
  <div id="map" style="width: 800px; height: 600px;"></div>
  <input type="text" id="gpsInput" placeholder="GPS坐标" readonly>

  <script>
    var map = new BMap.Map("map"); // 创建地图实例
    var point = new BMap.Point(116.404, 39.915); // 设置初始中心点坐标
    map.centerAndZoom(point, 15); // 初始化地图，设置中心点和缩放级别

    var gpsInput = document.getElementById("gpsInput");

    map.addEventListener("click", function(e) {
      if (e.button === 0) { // 仅在鼠标左键点击时执行
        var marker = new BMap.Marker(e.point); // 创建标记点
        map.clearOverlays(); // 清除之前的标记点
        map.addOverlay(marker); // 添加新的标记点

        var convertor = new BMap.Convertor();
        var pointArr = [];
        pointArr.push(e.point);
        convertor.translate(pointArr, 3, 5, function(data) {
          if (data.status === 0) {
            var gpsPoint = data.points[0]; // 转换后的GPS坐标点
            var lng = gpsPoint.lng; // GPS坐标经度
            var lat = gpsPoint.lat; // GPS坐标纬度

            gpsInput.value = "GPS坐标经度: " + lng + "\nGPS坐标纬度: " + lat;
          }
        });
      }
    });
  </script>
</body>
</html>
