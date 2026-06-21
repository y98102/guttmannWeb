<?@session_start();
include '../opendb.php';
$rs=mysql_query("select bsName,bdjd,bdwd from `baseStation`",$link);
//$rsCnt=mysql_num_rows($rs);
//$rows=mysql_fetch_row($rs);
//$nbm="[";
while ($rows = mysql_fetch_array($rs)) {
$nbm=$nbm."new BMap.Point(".$rows[1].",".$rows[2]."),<br>";

}
$nbm="[".$nbm."];";
echo $nbm;
?>

<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="initial-scale=1.0, user-scalable=no" />
    <style type="text/css">
        body, html,#allmap {width: 100%;height: 100%;overflow: hidden;margin:0;font-family:"微软雅黑";}
    </style>
    <script type="text/javascript" src="http://api.map.baidu.com/api?v=2.0&ak=H3O4cDpUyEkAngQ3vYnUMNby"></script>
    <title>DB坐标转换</title>
</head>
<body>
    <div id="allmap"></div>
</body>
</html>
<script type="text/javascript">

var points = [
new BMap.Point(113.16,23.194)
new BMap.Point(113.16,23.194)
new BMap.Point(113.159,23.1946)
new BMap.Point(113.158,23.1914)
new BMap.Point(113.158,23.1914)
new BMap.Point(113.156,23.1912)
new BMap.Point(113.156,23.1912)
new BMap.Point(113.156,23.1912)
new BMap.Point(113.156,23.1974)
new BMap.Point(113.155,23.1965)
new BMap.Point(113.155,23.1965)
new BMap.Point(113.155,23.1965)
new BMap.Point(113.155,23.1965)
new BMap.Point(113.155,23.1965)
new BMap.Point(113.155,23.1965)
new BMap.Point(113.155,23.1965)
new BMap.Point(113.155,23.1965)
new BMap.Point(113.163,23.1974)
new BMap.Point(113.163,23.1974)
new BMap.Point(113.159,23.1976)
new BMap.Point(113.159,23.1976)
new BMap.Point(113.159,23.1976)
new BMap.Point(113.159,23.1976)
new BMap.Point(113.16,23.1993)
new BMap.Point(113.16,23.1993)
new BMap.Point(113.16,23.1993)
new BMap.Point(113.16,23.1993)
new BMap.Point(113.16,23.1993)
new BMap.Point(113.16,23.1993)
new BMap.Point(113.16,23.1993)
new BMap.Point(113.154,23.2003)
new BMap.Point(113.154,23.2003)
new BMap.Point(113.154,23.2003)
new BMap.Point(113.154,23.2003)
new BMap.Point(113.154,23.2003)
new BMap.Point(113.154,23.2003)
new BMap.Point(113.154,23.2003)

];
                  /*
    var points = [new BMap.Point(113.157500,23.037500),
new BMap.Point(113.153164,23.067151),
new BMap.Point(113.143170,23.064510),
new BMap.Point(113.133770,23.045400),
new BMap.Point(113.147853,23.037613),
new BMap.Point(113.166050,23.032540),
new BMap.Point(113.143860,23.035690),
new BMap.Point(113.160980,23.039900),
new BMap.Point(113.130670,23.050710),
new BMap.Point(0.000000,0.000000),
new BMap.Point(113.001530,22.839090),
new BMap.Point(0.000000,0.000000),
new BMap.Point(113.158200,23.034100),
new BMap.Point(113.146600,23.054000),
];
   */
    //地图初始化
    var bm = new BMap.Map("allmap");
    bm.centerAndZoom(new BMap.Point(<?$rows[1].",".$rows[2]?>), 15);
    bm.enableScrollWheelZoom(true);//设置鼠标滚轮控制
    //坐标转换完之后的回调函数
                  
                  
 
        for (var i = 0; i < data.points.length; i++) {
            bm.addOverlay(new BMap.Marker(data.points[i]));
            bm.setCenter(data.points[i]);
        }
     
   
</script>