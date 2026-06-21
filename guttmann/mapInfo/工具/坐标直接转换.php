<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="initial-scale=1.0, user-scalable=no" />
    <style type="text/css">
        body, html,#allmap {width: 100%;height: 100%;overflow: hidden;margin:0;font-family:"微软雅黑";}
    </style>
    <script type="text/javascript" src="//api.map.baidu.com/api?type=webgl&v=1.0&ak=H3O4cDpUyEkAngQ3vYnUMNby"></script>
    <title>批量转换</title>
</head>
<body>
    <div id="allmap"></div>
</body>
</html>
<script type="text/javascript">

    var points = [
new BMapGL.Point(112.9517754187,22.9238215439),
new BMapGL.Point(112.953701992,22.9243982494 ),
new BMapGL.Point(112.9541059307,22.9245567906),
new BMapGL.Point(112.9542305098,22.9241681412),
new BMapGL.Point(112.9543860858,22.9238946891),
new BMapGL.Point(112.9542464094,22.9236211173),
new BMapGL.Point(112.9540445342,22.9234195005),
new BMapGL.Point(112.9537495013,22.9231170883),
new BMapGL.Point(112.9540138541,22.922829329 ),
new BMapGL.Point(112.9546664654,22.9228296162)
  
    ];

    //地图初始化
    var bm = new BMapGL.Map("allmap");
    bm.enableScrollWheelZoom(); 
    bm.centerAndZoom(new BMapGL.Point(112.9517754187,22.9238215439), 12);

    //坐标转换完之后的回调函数
    translateCallback = function (data){
      if(data.status === 0) {
        for (var i = 0; i < data.points.length; i++) {
            bm.addOverlay(new BMapGL.Marker(data.points[i]));
            bm.setCenter(data.points[i]);
        }
      }
    }
    setTimeout(function(){
        var convertor = new BMapGL.Convertor();
        convertor.translate(points, COORDINATES_WGS84, COORDINATES_BD09, translateCallback)
    }, 1000);

    /**
     * 坐标常量说明：
     * COORDINATES_WGS84 = 1, WGS84坐标
     * COORDINATES_WGS84_MC = 2, WGS84的平面墨卡托坐标
     * COORDINATES_GCJ02 = 3，GCJ02坐标
     * COORDINATES_GCJ02_MC = 4, GCJ02的平面墨卡托坐标
     * COORDINATES_BD09 = 5, 百度bd09经纬度坐标
     * COORDINATES_BD09_MC = 6，百度bd09墨卡托坐标
     * COORDINATES_MAPBAR = 7，mapbar地图坐标
     * COORDINATES_51 = 8，51地图坐标
    */
</script>
