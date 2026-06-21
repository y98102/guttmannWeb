<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta name="MobileOptimized" content="320">
        <meta name="viewport" content="initial-scale=1.0,user-scalable=no,minimum-scale=1.0, maximum-scale=1.0,width=device-width">
        <meta name="apple-mobile-web-app-capable" content="yes">
        <meta name="apple-mobile-web-app-status-bar-style" content="black">
   <style type="text/css">
	body, html,#allmap {width:100%;height: 90%;overflow: hidden;margin:0;font-family:"微软雅黑";}
	</style>
	<script type="text/javascript" src="http://api.map.baidu.com/api?v=2.0&ak=H3O4cDpUyEkAngQ3vYnUMNby"></script>
    <title>获得用户IP和定位</title></head>
    <body>
       
<?php 
  $getIp=$_SERVER["REMOTE_ADDR"];
  echo 'IP:',$getIp;
  echo '<br/>';
  $content = file_get_contents("http://api.map.baidu.com/location/ip?ak=7IZ6fgGEGohCrRKUE9Rj4TSQ&ip={$getIp}&coor=bd09ll");
  $json = json_decode($content);
 
  echo 'log:',$json->{'content'}->{'point'}->{'x'};//按层级关系提取经度数据
  echo '<br/>';
  echo 'lat:',$json->{'content'}->{'point'}->{'y'};//按层级关系提取纬度数据
  echo '<br/>';
 echo $json->{'content'}->{'address'};//按层级关系提取address数据
?>
        
  <div id="allmap"></div>      

    </body>
    
    <script type="text/javascript">
	// 百度地图API功能
	var map = new BMap.Map("allmap");    // 创建Map实例
	map.centerAndZoom(new BMap.Point(<?=$json->{'content'}->{'point'}->{'x'}?>,  <?=$json->{'content'}->{'point'}->{'y'}?>), 18);  // 初始化地图,设置中心点坐标和地图级别
        var marker = new BMap.Marker(new BMap.Point(<?=$json->{'content'}->{'point'}->{'x'}?>,  <?=$json->{'content'}->{'point'}->{'y'}?>));  // 创建标注
	map.addOverlay(marker);              // 将标注添加到地图中
	map.addControl(new BMap.MapTypeControl());   //添加地图类型控件
	map.setCurrentCity("北京");          // 设置地图显示的城市 此项是必须设置的
	map.enableScrollWheelZoom(true);     //开启鼠标滚轮缩放
</script>
</html>