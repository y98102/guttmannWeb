<?
$qddm=$_POST['dm'];
$wd=$_POST['latitude'];
$jd=$_POST['longitude'];

?>


<html>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<meta name="viewport" content="initial-scale=1.0, user-scalable=no" />
	<style type="text/css">
		body, html{width: 100%;height: 100%;margin:0;font-family:"微软雅黑";}
		#allmap{height:90%;width:100%;}
		#r-result{width:100%; font-size:14px;}
     
	</style>
	<script type="text/javascript" src="http://api.map.baidu.com/api?v=2.0&ak=H3O4cDpUyEkAngQ3vYnUMNby"></script>
	<title>确认位置</title>
</head>
<body>
	<?if($qddm=="" or $wd=="" or $jd==""){?>

请提供渠道代码，或点击地图让系统取得正确的经度和纬度，谢谢。
<a href='resetqdgps.php'>返回</a>
<?
                                    exit;
                                   }
?>
	<div id="r-result">
        <form id="form1" action="resetqdgps3.php" method="post">
        第一步：贵店的渠道代码: <?=$qddm?><input id="dm" name="dm" class="kuang" type="hidden" value="<?=$qddm?>" style="width:100px; margin-right:10px;"  /><br>
        第二步：请地图上点击贵店的位置，如有偏差请点击地图正确位置修正。
		<input id="longitude"  name="longitude"  class="kuang"  type="hidden"  value="<?=$jd?>" style="width:100px; margin-right:10px;" />
		<input id="latitude" name="latitude" class="kuang"  type="hidden"  value="<?=$wd?>" style="width:100px; margin-right:10px;" />
        
		<input type="button" value="确定位置，提交" onclick="this.form.submit()" />
        
        </form>
	</div>
    <div id="allmap"></div>
</body>
</html>
<script type="text/javascript">

  

// 百度地图API功能

	var map = new BMap.Map("allmap");
	var point = new BMap.Point( document.getElementById("longitude").value, document.getElementById("latitude").value);
	map.centerAndZoom(point, 18);
	var marker = new BMap.Marker(point);  // 创建标注
     map.enableScrollWheelZoom(true);
    
    
	map.addOverlay(marker);               // 将标注添加到地图中
	marker.setAnimation(BMAP_ANIMATION_BOUNCE); //跳动的动画
    
    map.addEventListener("click", function(e){        
		var pt = e.point;
        document.getElementById("longitude").value=e.point.lng;
         document.getElementById("latitude").value=e.point.lat;
        map.clearOverlays(); 
        
        var point = new BMap.Point( document.getElementById("longitude").value, document.getElementById("latitude").value);
	
	var marker = new BMap.Marker(point);  // 创建标注
	map.addOverlay(marker);               // 将标注添加到地图中
	marker.setAnimation(BMAP_ANIMATION_BOUNCE); //跳动的动画
        
        
        
		geoc.getLocation(pt, function(rs){
			var addComp = rs.addressComponents;
			alert(addComp.province + ", " + addComp.city + ", " + addComp.district + ", " + addComp.street + ", " + addComp.streetNumber);
		});        
	});    
    
</script>

